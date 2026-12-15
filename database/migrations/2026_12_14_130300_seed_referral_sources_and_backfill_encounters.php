<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Seed the referral-source lookup with the referral-row types so the encounter
 * summary (derived from the Referrals tab) can point at a source, and backfill
 * the summary for encounters that already have referral rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        foreach ([
            'SELF' => 'Self',
            'DOCTOR' => 'Doctor',
            'MARKETING' => 'Marketing',
            'STAFF' => 'Staff',
            'AMBULANCE' => 'Ambulance',
            'OUTSIDE_DOCTOR' => 'Outside doctor',
        ] as $code => $name) {
            DB::table('referral_sources')->updateOrInsert(
                ['code' => $code],
                ['name' => $name, 'sort_order' => 0, 'is_active' => true, 'updated_at' => $now, 'created_at' => $now],
            );
        }

        $sources = DB::table('referral_sources')->pluck('id', 'code');

        $encounterIds = DB::table('referrals')->whereNotNull('encounter_id')->distinct()->pluck('encounter_id');

        foreach ($encounterIds as $encounterId) {
            $referrals = DB::table('referrals')->where('encounter_id', $encounterId)->orderBy('id')->get();
            $first = $referrals->first();
            $doctor = $referrals->firstWhere('type', 'doctor');

            $code = match ($first->type) {
                'self' => 'SELF',
                'doctor' => 'DOCTOR',
                'marketing' => 'MARKETING',
                'staff' => 'STAFF',
                'ambulance' => 'AMBULANCE',
                'outside_doctor' => 'OUTSIDE_DOCTOR',
                default => null,
            };

            $name = match ($first->type) {
                'outside_doctor' => $first->outside_doctor_name,
                'staff' => trim(($first->staff_employee_code ?? '').' '.($first->staff_name ?? '')),
                'ambulance' => $first->ambulance_name,
                default => null,
            };

            DB::table('patient_encounters')->where('id', $encounterId)->update([
                'referral_source_id' => $code ? ($sources[$code] ?? null) : null,
                'referral_source_name' => $name !== '' ? $name : null,
                'referral_doctor_id' => $doctor?->consultant_id,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Seeded and derived values are kept; they are ordinary master data.
    }
};
