<?php

namespace Database\Seeders;

use App\Enums\AdmissionStatus;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Consultant;
use App\Models\Patient;
use App\Models\PaymentMode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

/**
 * Imports the rows of the legacy Master Sheet that survived clean-up.
 *
 * Duplicate active IP numbers were dropped by tools/import_xlsx.py; the
 * survivors keep their original status, timestamps and remarks so nothing is
 * silently rewritten.
 */
class AdmissionSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/hospital.json');

        if (! is_file($path)) {
            throw new RuntimeException(
                'Missing database/seeders/data/hospital.json — run: python tools/import_xlsx.py'
            );
        }

        /** @var array<string, mixed> $data */
        $data = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);

        $beds = Bed::query()->pluck('id', 'code');
        $consultants = Consultant::query()->pluck('id', 'name');
        $payments = PaymentMode::query()->pluck('id', 'code');

        foreach ($data['admissions'] as $row) {
            $status = AdmissionStatus::from($row['status']);

            // One patient record per person; readmissions reuse it.
            $patient = Patient::query()->firstOrCreate(
                [
                    'name' => $row['patient_name'],
                    'age' => $row['age'],
                    'gender' => $row['gender'],
                ],
                ['country' => 'India'],
            );

            Admission::query()->create([
                'patient_id' => $patient->id,
                'ip_no' => $row['ip_no'],
                'consultant_id' => $row['consultant'] ? ($consultants[$row['consultant']] ?? null) : null,
                'payment_mode_id' => $row['payment_code'] ? ($payments[$row['payment_code']] ?? null) : null,
                'diagnosis' => $row['diagnosis'],
                'referral1' => $row['referral1'],
                'referral2' => $row['referral2'],
                'bed_id' => $row['bed_code'] ? ($beds[$row['bed_code']] ?? null) : null,
                'admitted_at' => Carbon::parse($row['admitted_at']),
                'status' => $status,
                'initiated_at' => $row['initiated_at'] ? Carbon::parse($row['initiated_at']) : null,
                'summary_committed_at' => $row['summary_committed_at'] ? Carbon::parse($row['summary_committed_at']) : null,
                'summary_completed_at' => $row['summary_completed_at'] ? Carbon::parse($row['summary_completed_at']) : null,
                'accounts_cleared_at' => $row['accounts_cleared_at'] ? Carbon::parse($row['accounts_cleared_at']) : null,
                'pharmacy_cleared_at' => $row['pharmacy_cleared_at'] ? Carbon::parse($row['pharmacy_cleared_at']) : null,
                'discharged_at' => $row['discharged_at'] ? Carbon::parse($row['discharged_at']) : null,
                'remarks' => $row['remarks'],
            ]);
        }
    }
}
