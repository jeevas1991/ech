<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Referrals belong to the encounter now; the polymorphic columns are retired.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Any referral that still lacks an encounter is tied to its admission's
        // encounter before the polymorphic link is removed.
        DB::statement(
            'UPDATE referrals SET encounter_id = (
                SELECT admissions.encounter_id FROM admissions
                WHERE admissions.id = referrals.referrable_id
            ) WHERE encounter_id IS NULL AND referrable_type = ?',
            ['App\\Models\\Admission'],
        );

        Schema::table('referrals', function (Blueprint $table): void {
            $table->dropColumn(['referrable_type', 'referrable_id']);
        });
    }

    public function down(): void
    {
        Schema::table('referrals', function (Blueprint $table): void {
            $table->morphs('referrable');
        });

        DB::statement('UPDATE referrals SET referrable_type = ?, referrable_id = (
            SELECT admissions.id FROM admissions WHERE admissions.encounter_id = referrals.encounter_id LIMIT 1
        )', ['App\\Models\\Admission']);
    }
};
