<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The public pages used to start a session, which stored each visitor's IP address and
     * browser. They no longer do, so nothing would ever clean these rows up.
     */
    public function up(): void
    {
        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->delete();
        }
    }

    public function down(): void
    {
        //
    }
};
