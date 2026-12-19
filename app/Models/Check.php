<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One answered mail, kept as anonymous statistics: the outcome and which signals
 * fired. Never the mail itself and never who sent it.
 */
final class Check extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['outcome', 'score', 'signals'];

    protected function casts(): array
    {
        return ['signals' => 'array'];
    }
}
