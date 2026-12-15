<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Referrals now belong to the encounter (the visit), while the legacy morph
 * columns are kept during the transition because the OP module will reuse the
 * same rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('referrals', function (Blueprint $table): void {
            $table->foreignId('encounter_id')->nullable()->after('id')
                ->constrained('patient_encounters')->cascadeOnDelete();
        });

        DB::statement(
            'UPDATE referrals SET encounter_id = (
                SELECT admissions.encounter_id FROM admissions
                WHERE admissions.id = referrals.referrable_id
            ) WHERE referrable_type = ?',
            ['App\\Models\\Admission'],
        );
    }

    public function down(): void
    {
        Schema::table('referrals', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('encounter_id');
        });
    }
};
