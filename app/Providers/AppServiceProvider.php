<?php

namespace App\Providers;

use App\Alerts\MissedReplies;
use App\Inbound\FloodGuard;
use App\Inbound\ForwardedMailParser;
use App\Inbound\MailgunSignature;
use App\Inbound\SenderGate;
use App\Reply\Assessor;
use App\Scoring\Ai\AiAssessor;
use App\Scoring\Ai\AiBudget;
use App\Scoring\Ai\AiMode;
use App\Scoring\Ai\NullAiAssessor;
use App\Scoring\Ai\OpenAiAssessor;
use App\Scoring\Ai\SecondOpinion;
use App\Scoring\DomainAge\DomainAgeLookup;
use App\Scoring\DomainAge\RdapDomainAgeLookup;
use App\Scoring\Scorer;
use App\Scoring\Signals\BrandMismatch;
use App\Scoring\Signals\ListedSite;
use App\Scoring\Signals\LookalikeLetters;
use App\Scoring\Signals\NewDomain;
use App\Scoring\Signals\PressureWithDemand;
use App\Scoring\Signals\SloppySender;
use App\Scoring\Signals\UnrelatedLinks;
use App\Scoring\UnsafeSites\LookupBudget;
use App\Scoring\UnsafeSites\LookupTrace;
use App\Scoring\UnsafeSites\UnsafeSiteLookup;
use App\Scoring\UnsafeSites\WebRiskLookup;
use Illuminate\Cache\RateLimiter;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Client\Factory as Http;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DomainAgeLookup::class, RdapDomainAgeLookup::class);

        $this->app->bind(UnsafeSiteLookup::class, fn (Application $app): UnsafeSiteLookup => new WebRiskLookup(
            $app->make(Http::class),
            (string) config('erdetspam.unsafe_sites.key'),
            (int) config('erdetspam.unsafe_sites.timeout'),
        ));

        // One per request or job, so the test page can show what the list answered for this mail.
        $this->app->scoped(LookupTrace::class);

        $this->app->bind(Scorer::class, fn (Application $app): Scorer => new Scorer([
            // First, so the strongest reason is the first one the citizen reads.
            ...$this->listedSite($app),
            new PressureWithDemand,
            new BrandMismatch,
            new LookalikeLetters,
            new UnrelatedLinks,
            new SloppySender,
            new NewDomain($app->make(DomainAgeLookup::class)),
        ]));

        $this->app->bind(Assessor::class, fn (Application $app): Assessor => new Assessor(
            $app->make(ForwardedMailParser::class),
            $app->make(Scorer::class),
            $app->make(SecondOpinion::class),
            (string) config('erdetspam.inbox_address'),
        ));

        $this->app->bind(OpenAiAssessor::class, fn (Application $app): OpenAiAssessor => new OpenAiAssessor(
            $app->make(Http::class),
            (string) config('erdetspam.ai.base_url'),
            (string) config('erdetspam.ai.key'),
            (string) config('erdetspam.ai.model'),
            (string) config('erdetspam.ai.reasoning_effort'),
            (int) config('erdetspam.ai.timeout'),
        ));

        // Switched off, nothing that can reach the model is even built.
        $this->app->bind(AiAssessor::class, fn (Application $app): AiAssessor => AiMode::fromSetting(config('erdetspam.ai.mode')) === AiMode::Off
            ? new NullAiAssessor
            : $app->make(OpenAiAssessor::class));

        $this->app->bind(SecondOpinion::class, fn (Application $app): SecondOpinion => new SecondOpinion(
            AiMode::fromSetting(config('erdetspam.ai.mode')),
            $app->make(AiAssessor::class),
            new AiBudget(
                $app->make(RateLimiter::class),
                $app->make('cache.store'),
                (int) config('erdetspam.ai.daily_limit'),
            ),
        ));

        $this->app->bind(SenderGate::class, fn (): SenderGate => new SenderGate(
            (string) config('erdetspam.domain'),
            (bool) config('erdetspam.require_sender_authentication'),
        ));

        $this->app->bind(FloodGuard::class, fn (Application $app): FloodGuard => new FloodGuard(
            $app->make(RateLimiter::class),
            $app->make('cache.store'),
            (string) config('app.key'),
            (int) config('erdetspam.daily_limit_per_sender'),
            (int) config('erdetspam.daily_limit_per_domain'),
            (int) config('erdetspam.hourly_limit'),
            (int) config('erdetspam.daily_limit'),
            (array) config('erdetspam.shared_mail_domains'),
        ));

        $this->app->bind(MailgunSignature::class, fn (): MailgunSignature => new MailgunSignature(
            (string) config('services.mailgun.webhook_signing_key'),
        ));
    }

    /**
     * Switched off or without a key, nothing that can reach the list is even built.
     *
     * @return list<ListedSite>
     */
    private function listedSite(Application $app): array
    {
        if (config('erdetspam.unsafe_sites.enabled') !== true) {
            return [];
        }

        return [new ListedSite(
            $app->make(UnsafeSiteLookup::class),
            new LookupBudget(
                $app->make(RateLimiter::class),
                $app->make('cache.store'),
                (int) config('erdetspam.unsafe_sites.daily_limit'),
            ),
            $app->make(LookupTrace::class),
        )];
    }

    public function boot(): void
    {
        // Fires once a job has used up all its tries: the moment a citizen is left without an answer.
        Queue::failing(function (JobFailed $event): void {
            $this->app->make(MissedReplies::class)->failed($event->job->resolveName(), $event->exception);
        });
    }
}
