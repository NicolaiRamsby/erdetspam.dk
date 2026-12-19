<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * What the language model said about a mail, kept next to the answer the citizen got.
     * Still no content and no addresses.
     */
    public function up(): void
    {
        Schema::table('checks', function (Blueprint $table) {
            $table->boolean('ai_asked')->default(false);
            $table->string('ai_outcome', 20)->nullable();
            $table->json('ai_signals')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('checks', function (Blueprint $table) {
            $table->dropColumn(['ai_asked', 'ai_outcome', 'ai_signals']);
        });
    }
};
