<?php

namespace App\Providers;

use App\Inbound\FloodGuard;
use App\Inbound\ForwardedMailParser;
use App\Inbound\MailgunSignature;
use App\Inbound\SenderGate;
use App\Reply\Assessor;
use App\Scoring\DomainAge\DomainAgeLookup;
use App\Scoring\DomainAge\RdapDomainAgeLookup;
use App\Scoring\Scorer;
use App\Scoring\Signals\BrandMismatch;
use App\Scoring\Signals\NewDomain;
use App\Scoring\Signals\PressureWithDemand;
use App\Scoring\Signals\SloppySender;
use App\Scoring\Signals\UnrelatedLinks;
use Illuminate\Cache\RateLimiter;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DomainAgeLookup::class, RdapDomainAgeLookup::class);

        $this->app->bind(Scorer::class, fn (Application $app): Scorer => new Scorer([
            new PressureWithDemand,
            new BrandMismatch,
            new UnrelatedLinks,
            new SloppySender,
            new NewDomain($app->make(DomainAgeLookup::class)),
        ]));

        $this->app->bind(Assessor::class, fn (Application $app): Assessor => new Assessor(
            $app->make(ForwardedMailParser::class),
            $app->make(Scorer::class),
            (string) config('erdetspam.inbox_address'),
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

    public function boot(): void
    {
        //
    }
}
