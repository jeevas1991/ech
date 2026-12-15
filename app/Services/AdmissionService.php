<?php

namespace App\Services;

use App\Enums\AdmissionStatus;
use App\Models\ActivityLog;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\IdentifierType;
use App\Models\Patient;
use App\Models\Referral;
use App\Models\ReferralSource;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdmissionService
{
    public function __construct(private readonly CensusService $census) {}

    /**
     * Register a new admission.
     *
     * Runs in a transaction: the duplicate-IP and duplicate-bed checks take
     * locking reads first, so two clerks submitting at the same moment cannot
     * both succeed. The database's generated-column unique indexes are the
     * final backstop.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, User $user): Admission
    {
        return DB::transaction(function () use ($data, $user): Admission {
            $ipNo = trim((string) $data['ip_no']);

            $duplicate = Admission::query()
                ->active()
                ->where('ip_no', $ipNo)
                ->lockForUpdate()
                ->first();

            if ($duplicate !== null) {
                throw ValidationException::withMessages([
                    'ip_no' => "IP {$ipNo} is already admitted in bed ".($duplicate->bed?->code ?? 'unassigned').'.',
                ]);
            }

            $bedId = $data['bed_id'] ?? null;

            if ($bedId !== null) {
                $this->assertBedAvailable((int) $bedId);
            }

            $patientId = filled($data['patient_id'] ?? null) ? (int) $data['patient_id'] : null;

            $admission = Admission::query()->create(array_merge([
                'patient_id' => $patientId,
                'ip_no' => $ipNo,
                'patient_name' => mb_strtoupper(trim((string) $data['patient_name'])),
                'gender' => $data['gender'],
                'age' => $this->ageValue($data),
                'consultant_id' => $data['consultant_id'] ?? null,
                'speciality_id' => $data['speciality_id'] ?? null,
                'payment_mode_id' => $data['payment_mode_id'] ?? null,
                'diagnosis' => $this->nullableTrim($data['diagnosis'] ?? null),
                'bed_id' => $bedId,
                'bed_type_id' => $data['bed_type_id'] ?? null,
                'billable_bed_type_id' => $data['billable_bed_type_id'] ?? null,
                'admitted_at' => Carbon::parse($data['admitted_at']),
                'admission_type' => $this->nullableTrim($data['admission_type'] ?? null),
                'day_care' => (bool) ($data['day_care'] ?? false),
                'expected_discharge_date' => $this->nullableTrim($data['expected_discharge_date'] ?? null),
                'estimated_remarks' => $this->nullableTrim($data['estimated_remarks'] ?? null),
                'pharmacy_pay_type_id' => $data['pharmacy_pay_type_id'] ?? null,
                'status' => AdmissionStatus::InAdmission,
                'created_by' => $user->id,
                'remarks' => $this->nullableTrim($data['remarks'] ?? null),
            ], $this->patientProfile($data)));

            $this->syncReferrals($admission, $data['referrals'] ?? []);
            $this->syncPatientMaster($admission, $data);
            $this->syncEncounter($admission, $data);

            ActivityLog::record('admission.created', $admission, [
                'ip_no' => $admission->ip_no,
                'bed' => $admission->bed?->code,
            ], $user);

            return $admission;
        });
    }

    /**
     * Edit an admission record.
     *
     * When the bed changes, the move is written to `room_changes` (and logged)
     * exactly like the dedicated room-change action, so an edit never rewrites
     * history silently.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Admission $admission, array $data, User $user): Admission
    {
        return DB::transaction(function () use ($admission, $data, $user): Admission {
            /** @var Admission $locked */
            $locked = Admission::query()->whereKey($admission->getKey())->lockForUpdate()->firstOrFail();

            $ipNo = trim((string) $data['ip_no']);
            $bedId = filled($data['bed_id'] ?? null) ? (int) $data['bed_id'] : null;
            $bedChanged = $bedId !== $locked->currentBedId();

            if ($ipNo !== $locked->ip_no) {
                $duplicate = Admission::query()
                    ->active()
                    ->where('ip_no', $ipNo)
                    ->whereKeyNot($locked->getKey())
                    ->lockForUpdate()
                    ->first();

                if ($duplicate !== null) {
                    throw ValidationException::withMessages([
                        'ip_no' => "IP {$ipNo} is already admitted in bed ".($duplicate->bed?->code ?? 'unassigned').'.',
                    ]);
                }
            }

            if ($bedChanged) {
                if (! $locked->isActive()) {
                    throw ValidationException::withMessages([
                        'bed_id' => 'A discharged patient cannot be moved to another bed.',
                    ]);
                }

                if ($locked->status !== AdmissionStatus::InAdmission) {
                    throw ValidationException::withMessages([
                        'bed_id' => 'The room cannot be changed after discharge intimation.',
                    ]);
                }

                if ($bedId !== null) {
                    $this->assertBedAvailable($bedId);
                }
            }

            $fromBedId = $locked->currentBedId();

            $locked->fill(array_merge([
                'ip_no' => $ipNo,
                'patient_name' => mb_strtoupper(trim((string) $data['patient_name'])),
                'gender' => $data['gender'],
                'age' => $this->ageValue($data),
                'consultant_id' => $data['consultant_id'] ?? null,
                'speciality_id' => $data['speciality_id'] ?? null,
                'payment_mode_id' => $data['payment_mode_id'] ?? null,
                'diagnosis' => $this->nullableTrim($data['diagnosis'] ?? null),
                'admitted_at' => Carbon::parse($data['admitted_at']),
                'bed_id' => $bedId,
                'bed_type_id' => $data['bed_type_id'] ?? null,
                'billable_bed_type_id' => $data['billable_bed_type_id'] ?? null,
                'admission_type' => $this->nullableTrim($data['admission_type'] ?? null),
                'day_care' => (bool) ($data['day_care'] ?? false),
                'expected_discharge_date' => $this->nullableTrim($data['expected_discharge_date'] ?? null),
                'estimated_remarks' => $this->nullableTrim($data['estimated_remarks'] ?? null),
                'pharmacy_pay_type_id' => $data['pharmacy_pay_type_id'] ?? null,
                'remarks' => $this->nullableTrim($data['remarks'] ?? null),
            ], $this->patientProfile($data, onlyProvided: true)));

            $changedFields = array_keys($locked->getDirty());
            $locked->save();

            $this->syncReferrals($locked, $data['referrals'] ?? []);
            $this->syncPatientMaster($locked, $data);
            $this->syncEncounter($locked, $data);

            if ($bedChanged) {
                $this->closeCurrentMovement($locked, Carbon::now());

                if ($bedId !== null) {
                    $this->openBedMovement($locked, $bedId, Carbon::now(), $user);
                }

                $locked->roomChanges()->create([
                    'from_bed_id' => $fromBedId,
                    'to_bed_id' => $bedId,
                    'changed_by' => $user->id,
                ]);

                ActivityLog::record('admission.room_changed', $locked, [
                    'from' => $fromBedId ? Bed::query()->whereKey($fromBedId)->value('code') : null,
                    'to' => $bedId ? Bed::query()->whereKey($bedId)->value('code') : null,
                    'source' => 'admission edit',
                ], $user);
            }

            ActivityLog::record('admission.updated', $locked, [
                'ip_no' => $locked->ip_no,
                'fields' => $changedFields,
            ], $user);

            return $locked;
        });
    }

    /**
     * Move an active patient to another bed and keep a transfer history.
     */
    public function changeBed(Admission $admission, Bed $bed, User $user): Admission
    {
        return DB::transaction(function () use ($admission, $bed, $user): Admission {
            /** @var Admission $locked */
            $locked = Admission::query()->whereKey($admission->getKey())->lockForUpdate()->firstOrFail();

            if (! $locked->isActive()) {
                throw ValidationException::withMessages([
                    'bed_id' => 'Discharged patients cannot be moved.',
                ]);
            }

            if ($locked->status !== AdmissionStatus::InAdmission) {
                throw ValidationException::withMessages([
                    'bed_id' => 'The room cannot be changed after discharge intimation.',
                ]);
            }

            if ($locked->currentBedId() === $bed->id) {
                throw ValidationException::withMessages([
                    'bed_id' => "Patient is already in {$bed->code}.",
                ]);
            }

            $this->assertBedAvailable($bed->id);

            $fromBedId = $locked->currentBedId();

            $this->closeCurrentMovement($locked, Carbon::now());
            $this->openBedMovement($locked, $bed->id, Carbon::now(), $user);

            $locked->roomChanges()->create([
                'from_bed_id' => $fromBedId,
                'to_bed_id' => $bed->id,
                'changed_by' => $user->id,
            ]);

            ActivityLog::record('admission.room_changed', $locked, [
                'from' => Bed::query()->whereKey($fromBedId)->value('code'),
                'to' => $bed->code,
            ], $user);

            return $locked;
        });
    }

    /**
     * @throws ValidationException
     */
    private function assertBedAvailable(int $bedId): void
    {
        $bed = Bed::query()->whereKey($bedId)->lockForUpdate()->first();

        if ($bed === null || ! $bed->is_active) {
            throw ValidationException::withMessages(['bed_id' => 'That bed is not available.']);
        }

        $taken = Admission::query()
            ->active()
            ->whereHas('currentBedMovement', fn ($query) => $query->where('bed_id', $bedId))
            ->lockForUpdate()
            ->first();

        if ($taken !== null) {
            throw ValidationException::withMessages([
                'bed_id' => "Bed {$bed->code} is already occupied by {$taken->patient_name}.",
            ]);
        }
    }

    /**
     * Identity numbers, the primary contact and SMS consent live in their own
     * patient tables; the form still posts the friendly patient fields.
     *
     * @param  array<string, mixed>  $data
     */
    private function syncPatientMaster(Admission $admission, array $data): void
    {
        $patient = $admission->patient;

        if (! $patient instanceof Patient) {
            return;
        }

        $types = IdentifierType::query()->pluck('id', 'code');

        foreach (['AADHAAR' => 'aadhar', 'ABHA' => 'abha_number', 'NATIONAL_ID' => 'national_id'] as $code => $field) {
            if (! isset($types[$code])) {
                continue;
            }

            $value = trim((string) ($data[$field] ?? ''));

            $patient->identifiers()->where('identifier_type_id', $types[$code])->delete();

            if ($value !== '') {
                $patient->identifiers()->create([
                    'hospital_id' => $patient->hospital_id ?? 1,
                    'identifier_type_id' => $types[$code],
                    'identifier_number' => $value,
                    'is_primary' => true,
                ]);
            }
        }

        $contactName = trim((string) ($data['relation_name'] ?? ''));
        $contactMobile = trim((string) ($data['relation_mobile'] ?? ''));

        if ($contactName !== '' || $contactMobile !== '') {
            $patient->contacts()->updateOrCreate(
                ['is_primary' => true],
                [
                    'contact_name' => $contactName,
                    'mobile_no' => $contactMobile,
                    'is_emergency_contact' => true,
                ],
            );
        } else {
            $patient->contacts()->where('is_primary', true)->delete();
        }

        $sms = (bool) ($data['receive_sms'] ?? false);

        $patient->consents()->updateOrCreate(
            ['consent_type' => 'sms'],
            ['granted' => $sms, 'granted_at' => $sms ? Carbon::now() : null],
        );
    }

    /**
     * Keep the IP encounter's visit-level facts in step with the admission.
     *
     * @param  array<string, mixed>|null  $data
     */
    private function syncEncounter(Admission $admission, ?array $data = null): void
    {
        $encounter = $admission->encounter;

        if ($encounter === null) {
            return;
        }

        $patient = $admission->patient;

        $attributes = array_merge([
            'hospital_id' => $admission->hospital_id ?? 1,
            'encounter_date' => $admission->admitted_at,
            'doctor_id' => $admission->consultant_id,
            'is_mlc' => (bool) $patient?->is_mlc,
            'is_expats' => (bool) $patient?->is_expats,
            'remarks' => $admission->remarks,
        ], $this->referralSummary($admission));

        if ($data !== null) {
            $attributes = array_merge($attributes, [
                'department_id' => $data['department_id'] ?? null,
                'patient_type_id' => $data['patient_type_id'] ?? null,
                'price_list_id' => $data['price_list_id'] ?? null,
                'case_type_id' => $data['case_type_id'] ?? null,
                'source_of_admission_id' => $data['source_of_admission_id'] ?? null,
                'patient_status_id' => $data['patient_status_id'] ?? null,
                'estimated_amount' => $data['estimated_amount'] ?? null,
            ]);
        }

        $encounter->update($attributes);
    }

    /**
     * The Referrals tab is the single place referral details are entered; the
     * encounter keeps a summary (source, source name, referring doctor) derived
     * from the rows.
     *
     * @return array{referral_source_id: int|null, referral_source_name: string|null, referral_doctor_id: int|null, secondary_doctor_id: int|null}
     */
    private function referralSummary(Admission $admission): array
    {
        $referrals = $admission->referrals()->with('consultant')->get();
        $first = $referrals->first();
        $doctor = $referrals->firstWhere('type', 'doctor');
        $secondary = $referrals->firstWhere('type', 'secondary_doctor');

        $code = match ($first?->type) {
            'self' => 'SELF',
            'doctor', 'secondary_doctor' => 'DOCTOR',
            'marketing' => 'MARKETING',
            'staff' => 'STAFF',
            'ambulance' => 'AMBULANCE',
            'outside_doctor' => 'OUTSIDE_DOCTOR',
            default => null,
        };

        $name = match ($first?->type) {
            'outside_doctor' => $first?->outside_doctor_name,
            'staff' => trim(($first?->staff_employee_code ?? '').' '.($first?->staff_name ?? '')),
            'ambulance' => $first?->ambulance_name,
            default => null,
        };

        return [
            'referral_source_id' => $code !== null
                ? ReferralSource::query()->where('code', $code)->value('id')
                : null,
            'referral_source_name' => $this->nullableTrim($name),
            'referral_doctor_id' => $doctor?->consultant_id,
            'secondary_doctor_id' => $secondary?->consultant_id,
        ];
    }

    private function closeCurrentMovement(Admission $admission, Carbon $at): void
    {
        $admission->bedMovements()
            ->where('is_current', true)
            ->update(['is_current' => false, 'to_datetime' => $at, 'updated_at' => now()]);
    }

    private function openBedMovement(Admission $admission, int $bedId, Carbon $from, ?User $user = null): void
    {
        $bed = Bed::query()->find($bedId);

        if ($bed === null) {
            return;
        }

        $admission->bedMovements()->create([
            'ward_id' => $bed->ward_id,
            'bed_id' => $bed->id,
            'from_datetime' => $from,
            'is_current' => true,
            'allocated_by' => $user?->id,
        ]);
    }

    /**
     * Derive age from DOB when it is given, otherwise use the recorded estimate.
     *
     * @param  array<string, mixed>  $data
     */
    private function ageValue(array $data): ?int
    {
        if (filled($data['dob'] ?? null)) {
            return max(0, (int) Carbon::parse($data['dob'])->diffInYears(Carbon::now()));
        }

        return filled($data['age'] ?? null) ? (int) $data['age'] : null;
    }

    private function nullableTrim(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /**
     * Identifiers (HUID, OP number) are stored upper case.
     */
    private function upperOrNull(?string $value): ?string
    {
        $value = $this->nullableTrim($value);

        return $value === null ? null : mb_strtoupper($value);
    }

    /**
     * Replace the admission's referral rows with the submitted set.
     *
     * @param  array<int, array<string, mixed>>  $referrals
     */
    private function syncReferrals(Admission $admission, array $referrals): void
    {
        $admission->referrals()->delete();

        foreach ($referrals as $index => $referral) {
            $type = (string) ($referral['type'] ?? '');

            if (! in_array($type, Referral::TYPES, true)) {
                throw ValidationException::withMessages([
                    "referrals.{$index}.type" => 'Choose a referral type.',
                ]);
            }

            $record = [
                'type' => $type,
                'consultant_id' => null,
                'marketing_person_id' => null,
                'staff_employee_code' => null,
                'staff_name' => null,
                'ambulance_name' => null,
                'ambulance_mobile' => null,
                'outside_doctor_name' => null,
            ];

            match ($type) {
                'doctor' => $record['consultant_id'] = $this->requireReferralField(
                    $referral['consultant_id'] ?? null,
                    "referrals.{$index}.consultant_id",
                    'Select the referring doctor.',
                ),
                'secondary_doctor' => $record['consultant_id'] = $this->requireReferralField(
                    $referral['consultant_id'] ?? null,
                    "referrals.{$index}.consultant_id",
                    'Select the secondary doctor.',
                ),
                'marketing' => $record['marketing_person_id'] = $this->requireReferralField(
                    $referral['marketing_person_id'] ?? null,
                    "referrals.{$index}.marketing_person_id",
                    'Select the marketing person.',
                ),
                'staff' => [
                    $record['staff_employee_code'] = $this->nullableTrim($referral['staff_employee_code'] ?? null),
                    $record['staff_name'] = $this->nullableTrim($referral['staff_name'] ?? null),
                ],
                'ambulance' => [
                    $record['ambulance_name'] = $this->nullableTrim($referral['ambulance_name'] ?? null),
                    $record['ambulance_mobile'] = $this->nullableTrim($referral['ambulance_mobile'] ?? null),
                ],
                'outside_doctor' => $record['outside_doctor_name'] = $this->nullableTrim(
                    $referral['outside_doctor_name'] ?? null,
                ),
                default => null,
            };

            if ($type === 'staff' && $record['staff_employee_code'] === null && $record['staff_name'] === null) {
                throw ValidationException::withMessages([
                    "referrals.{$index}.staff_name" => 'Enter the staff employee code or name.',
                ]);
            }

            if ($type === 'ambulance' && $record['ambulance_name'] === null) {
                throw ValidationException::withMessages([
                    "referrals.{$index}.ambulance_name" => 'Enter the ambulance name.',
                ]);
            }

            if ($type === 'outside_doctor' && $record['outside_doctor_name'] === null) {
                throw ValidationException::withMessages([
                    "referrals.{$index}.outside_doctor_name" => 'Enter the outside doctor name.',
                ]);
            }

            $admission->referrals()->create($record);
        }
    }

    private function requireReferralField(mixed $value, string $key, string $message): int
    {
        if (! is_numeric($value)) {
            throw ValidationException::withMessages([$key => $message]);
        }

        return (int) $value;
    }

    /**
     * Identity, contact and address block captured at admission.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function patientProfile(array $data, bool $onlyProvided = false): array
    {
        $profile = [
            'huid' => $this->upperOrNull($data['huid'] ?? null),
            'op_no' => $this->upperOrNull($data['op_no'] ?? null),
            'salutation' => $this->nullableTrim($data['salutation'] ?? null),
            'blood_group' => $this->nullableTrim($data['blood_group'] ?? null),
            'religion' => $this->nullableTrim($data['religion'] ?? null),
            'occupation' => $this->nullableTrim($data['occupation'] ?? null),
            'patient_tag' => $this->nullableTrim($data['patient_tag'] ?? null),
            'mobile' => $this->nullableTrim($data['mobile'] ?? null),
            'alternate_mobile' => $this->nullableTrim($data['alternate_mobile'] ?? null),
            'whatsapp' => $this->nullableTrim($data['whatsapp'] ?? null),
            'email' => $this->nullableTrim($data['email'] ?? null),
            'nationality' => $this->nullableTrim($data['nationality'] ?? null),
            'dob' => filled($data['dob'] ?? null) ? Carbon::parse($data['dob'])->toDateString() : null,
            'age_unit' => filled($data['dob'] ?? null) ? null : 'years',
            'age_recorded_on' => filled($data['dob'] ?? null) ? null : Carbon::now()->toDateString(),
            'dob_estimated' => false,
            'marital_status' => $this->nullableTrim($data['marital_status'] ?? null),
            'address' => $this->nullableTrim($data['address'] ?? null),
            'city' => $this->nullableTrim($data['city'] ?? null),
            'state' => $this->nullableTrim($data['state'] ?? null),
            'pincode' => $this->nullableTrim($data['pincode'] ?? null),
            'country' => $this->nullableTrim($data['country'] ?? null),
            'is_vip' => (bool) ($data['is_vip'] ?? false),
            'is_mlc' => (bool) ($data['is_mlc'] ?? false),
            'is_expats' => (bool) ($data['is_expats'] ?? false),
            'is_specially_abled' => (bool) ($data['is_specially_abled'] ?? false),
            'is_newborn' => (bool) ($data['is_newborn'] ?? false),
            'receive_sms' => (bool) ($data['receive_sms'] ?? false),
        ];

        return $onlyProvided ? array_intersect_key($profile, $data) : $profile;
    }
}
