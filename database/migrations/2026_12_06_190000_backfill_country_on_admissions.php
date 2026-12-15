<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Edit validation now requires country (like create). Every legacy admission
 * came from the Indian patient base, so the blank column is filled with the
 * configured default rather than forcing staff to retype it on each old record.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('admissions')
            ->whereNull('country')
            ->update(['country' => 'India']);
    }

    public function down(): void
    {
        // Not reversible: the previous state was simply "empty".
    }
};
