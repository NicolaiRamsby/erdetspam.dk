<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One answered mail, kept as anonymous statistics: the outcome, which signals fired and
 * what the language model said if it was asked. Never the mail itself and never who sent it.
 */
final class Check extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['outcome', 'score', 'signals', 'ai_asked', 'ai_outcome', 'ai_signals'];

    protected function casts(): array
    {
        return ['signals' => 'array', 'ai_asked' => 'boolean', 'ai_signals' => 'array'];
    }
}
