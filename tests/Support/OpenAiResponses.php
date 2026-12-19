<?php

declare(strict_types=1);

namespace Tests\Support;

/** Made-up answers in the shape the Responses API gives them. */
final class OpenAiResponses
{
    /**
     * @param  array<int|string, string>  $reasons  a reason, or a reason => its detail
     * @return array<string, mixed>
     */
    public static function opinion(string $verdict, array $reasons = []): array
    {
        return self::text((string) json_encode(['verdict' => $verdict, 'reasons' => self::reasons($reasons)]));
    }

    /**
     * @param  array<int|string, string>  $reasons
     * @return list<array{reason: string, detail: string}>
     */
    public static function reasons(array $reasons): array
    {
        $entries = [];

        foreach ($reasons as $key => $value) {
            $entries[] = is_int($key) ? ['reason' => $value, 'detail' => 'none'] : ['reason' => $key, 'detail' => $value];
        }

        return $entries;
    }

    /** @return array<string, mixed> */
    public static function text(string $text): array
    {
        return [
            'status' => 'completed',
            'output' => [
                ['type' => 'reasoning', 'summary' => []],
                ['type' => 'message', 'role' => 'assistant', 'content' => [['type' => 'output_text', 'text' => $text]]],
            ],
            'usage' => ['input_tokens' => 900, 'output_tokens' => 120],
        ];
    }

    /** @return array<string, mixed> */
    public static function refusal(): array
    {
        return [
            'status' => 'completed',
            'output' => [
                ['type' => 'message', 'role' => 'assistant', 'content' => [['type' => 'refusal', 'refusal' => 'I cannot help with that.']]],
            ],
        ];
    }

    /** @return array<string, mixed> */
    public static function cutOff(): array
    {
        return ['status' => 'incomplete', 'incomplete_details' => ['reason' => 'max_output_tokens'], 'output' => []];
    }
}
