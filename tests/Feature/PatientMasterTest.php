<?php

namespace Tests\Feature;

use App\Enums\ClearanceStep;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\BedType;
use App\Models\Consultant;
use App\Models\Department;
use App\Models\Hospital;
use App\Models\Patient;
use App\Models\PatientBedMovement;
use App\Models\PatientType;
use App\Models\PaymentMode;
use App\Models\ReferralSource;
use App\Models\Speciality;
use App\Services\DischargeService;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PatientMasterTest extends TestCase
{
    use RefreshDatabase;

    private PaymentMode $paymentMode;

    private Speciality $speciality;

    protected function setUp(): void
    {
        parent::setUp();

        $this->paymentMode = PaymentMode::factory()->create(['code' => 'CASH', 'name' => 'Cash', 'is_active' => true]);
        $this->speciality = Speciality::factory()->create(['name' => 'General Medicine', 'is_active' => true]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'ip_no' => 'IP02000001',
            'huid' => 'MRN-TEST-0001',
            'salutation' => 'Mr.',
            'patient_name' => 'Phase One Patient',
            'gender' => 'male',
            'age' => 44,
            'mobile' => '9876543210',
            'payment_mode_id' => $this->paymentMode->id,
            'speciality_id' => $this->speciality->id,
            'address' => '12, Beach Road',
            'country' => 'India',
            'admitted_at' => now()->format('Y-m-d\TH:i'),
        ], $overrides);
    }

    public function test_an_admission_creates_an_ip_encounter_and_initial_bed_movement(): void
    {
        $bed = Bed::factory()->create(['code' => 'E1']);

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['bed_id' => $bed->id]))
            ->assertSessionHasNoErrors();

        $admission = Admission::query()->firstOrFail();

        $this->assertNotNull($admission->encounter_id);
        $this->assertDatabaseHas('patient_encounters', [
            'id' => $admission->encounter_id,
            'patient_id' => $admission->patient_id,
            'encounter_type' => 'IP',
        ]);
        $this->assertDatabaseHas('patient_bed_movements', [
            'admission_id' => $admission->id,
            'bed_id' => $bed->id,
            'is_current' => true,
        ]);
    }

    public function test_a_bed_move_closes_the_previous_movement(): void
    {
        $from = Bed::factory()->create(['code' => 'E1']);
        $to = Bed::factory()->create(['code' => 'E5']);
        $admission = Admission::factory()->forBed($from)->create();

        $this->actingAs($this->frontDesk())
            ->post("/admissions/{$admission->id}/room", ['bed_id' => $to->id])
            ->assertSessionHasNoErrors();

        $movements = PatientBedMovement::query()
            ->where('admission_id', $admission->id)
            ->orderBy('id')
            ->get();

        $this->assertCount(2, $movements);
        $this->assertFalse($movements[0]->is_current);
        $this->assertNotNull($movements[0]->to_datetime);
        $this->assertTrue($movements[1]->is_current);
        $this->assertSame($to->id, $movements[1]->bed_id);
    }

    public function test_discharge_closes_the_current_bed_movement(): void
    {
        $admission = Admission::factory()->forBed(Bed::factory()->create(['code' => 'E2']))->create();
        $user = $this->frontDesk();
        $service = app(DischargeService::class);

        $service->initiate($admission, $user);

        foreach (ClearanceStep::cases() as $step) {
            $service->completeStep($admission->fresh(), $step, $user);
        }

        $movement = PatientBedMovement::query()
            ->where('admission_id', $admission->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertFalse($movement->is_current);
        $this->assertNotNull($movement->to_datetime);
    }

    public function test_identifiers_contacts_and_consent_are_stored_away_from_the_patient_row(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload([
                'aadhar' => '123456789012',
                'abha_number' => 'ABHA123456',
                'national_id' => 'NAT-0099',
                'relation' => 'Wife',
                'relation_name' => 'Meena',
                'relation_mobile' => '9876500000',
                'receive_sms' => true,
            ]))
            ->assertSessionHasNoErrors();

        $patient = Patient::query()->firstOrFail();

        $this->assertSame(3, $patient->identifiers()->count());
        $this->assertDatabaseHas('patient_contacts', [
            'patient_id' => $patient->id,
            'contact_name' => 'Meena',
            'mobile_no' => '9876500000',
            'is_primary' => true,
        ]);
        $this->assertDatabaseHas('patient_consents', [
            'patient_id' => $patient->id,
            'consent_type' => 'sms',
            'granted' => true,
        ]);

        $raw = DB::table('patient_identifiers')->where('patient_id', $patient->id)->pluck('identifier_number')->implode(' ');
        $this->assertStringNotContainsString('123456789012', $raw);

        $aadhaar = $patient->identifiers()
            ->whereHas('type', fn ($query) => $query->where('code', 'AADHAAR'))
            ->firstOrFail();

        $this->assertSame('XXXXXXXX9012', $aadhaar->masked);
    }

    public function test_a_missing_mrn_is_generated(): void
    {
        $patient = Patient::factory()->create(['mrn' => null]);

        $this->assertMatchesRegularExpression('/^MRN\d{6}$/', $patient->mrn);
    }

    public function test_encounter_and_ip_admission_fields_are_saved_from_the_form(): void
    {
        $department = Department::factory()->create(['code' => 'MED', 'name' => 'Medicine']);
        $patientType = PatientType::query()->create(['code' => 'CASH', 'name' => 'Cash']);
        $bedType = BedType::query()->firstOrFail();

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload([
                'department_id' => $department->id,
                'patient_type_id' => $patientType->id,
                'admission_type' => 'Emergency',
                'day_care' => true,
                'bed_type_id' => $bedType->id,
                'expected_discharge_date' => now()->addDays(3)->toDateString(),
                'referrals' => [
                    ['type' => 'outside_doctor', 'outside_doctor_name' => 'Local clinic'],
                ],
                'estimated_amount' => 12500.50,
                'estimated_remarks' => 'Likely five-day stay',
            ]))
            ->assertSessionHasNoErrors();

        $admission = Admission::query()->firstOrFail();

        $this->assertSame('Emergency', $admission->admission_type);
        $this->assertTrue($admission->day_care);
        $this->assertSame('12500.50', $admission->encounter->fresh()->estimated_amount);
        $this->assertSame($department->id, $admission->encounter->fresh()->department_id);
        $this->assertSame($patientType->id, $admission->encounter->fresh()->patient_type_id);
        $this->assertSame('Local clinic', $admission->encounter->fresh()->referral_source_name);
    }

    public function test_lookup_masters_can_be_managed(): void
    {
        $this->actingAs($this->frontDesk())
            ->get('/masters/lookups')
            ->assertForbidden();

        $this->actingAs($this->userWithRole(Roles::Admin))
            ->get('/masters/lookups')
            ->assertOk();

        $this->actingAs($this->userWithRole(Roles::Admin))
            ->post('/masters/lookups/admission-sources', ['code' => 'WARD', 'name' => 'Ward'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('admission_sources', ['code' => 'WARD', 'name' => 'Ward', 'is_active' => true]);
    }

    public function test_age_is_derived_from_dob(): void
    {
        $dob = now()->subYears(30)->subDays(5)->toDateString();

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['dob' => $dob, 'age' => null]))
            ->assertSessionHasNoErrors();

        $patient = Patient::query()->firstOrFail();

        $this->assertSame(30, $patient->age);
        $this->assertSame(30, (int) $patient->dob->diffInYears(now()));
    }

    public function test_either_age_or_dob_is_required(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['age' => null, 'dob' => null]))
            ->assertSessionHasErrors(['age', 'dob']);
    }

    public function test_the_referral_tab_supplies_the_encounter_referral_summary(): void
    {
        $referring = Consultant::factory()->create(['name' => 'Dr. Referrer']);
        $secondary = Consultant::factory()->create(['name' => 'Dr. Secondary']);

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload([
                'referrals' => [
                    ['type' => 'self'],
                    ['type' => 'doctor', 'consultant_id' => $referring->id],
                    ['type' => 'secondary_doctor', 'consultant_id' => $secondary->id],
                ],
            ]))
            ->assertSessionHasNoErrors();

        $encounter = Admission::query()->firstOrFail()->encounter;

        $this->assertDatabaseHas('patient_encounters', [
            'id' => $encounter->id,
            'referral_doctor_id' => $referring->id,
            'secondary_doctor_id' => $secondary->id,
            'referral_source_id' => ReferralSource::query()->where('code', 'SELF')->value('id'),
        ]);
    }

    public function test_the_secondary_doctor_referral_requires_a_consultant(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload([
                'referrals' => [
                    ['type' => 'secondary_doctor'],
                ],
            ]))
            ->assertSessionHasErrors('referrals.0.consultant_id');
    }

    public function test_an_outside_doctor_referral_supplies_the_source_name(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload([
                'referrals' => [
                    ['type' => 'outside_doctor', 'outside_doctor_name' => 'Dr. Outside'],
                ],
            ]))
            ->assertSessionHasNoErrors();

        $encounter = Admission::query()->firstOrFail()->encounter;

        $this->assertSame('Dr. Outside', $encounter->referral_source_name);
        $this->assertNull($encounter->referral_doctor_id);
        $this->assertSame('OUTSIDE_DOCTOR', ReferralSource::query()->whereKey($encounter->referral_source_id)->value('code'));
    }

    public function test_patient_records_are_scoped_to_the_users_hospital(): void
    {
        $other = Hospital::query()->create(['code' => 'BR2', 'name' => 'Branch Two']);
        $branchOne = Patient::factory()->create(['name' => 'Branch One Patient']);
        $branchTwo = Patient::factory()->create(['hospital_id' => $other->id, 'name' => 'Branch Two Patient']);

        $this->actingAs($this->frontDesk())
            ->get('/patients?q=Branch')
            ->assertInertia(fn ($page) => $page
                ->has('patients.data', 1)
                ->where('patients.data.0.id', $branchOne->id));

        $branchUser = $this->userWithRole(Roles::FrontDesk, ['hospital_id' => $other->id]);

        $this->actingAs($branchUser)
            ->get('/patients?q=Branch')
            ->assertInertia(fn ($page) => $page
                ->has('patients.data', 1)
                ->where('patients.data.0.id', $branchTwo->id));
    }

    public function test_the_legacy_columns_for_identity_contacts_beds_and_referrals_are_gone(): void
    {
        foreach (['aadhar', 'abha_number', 'national_id', 'relation', 'relation_name', 'relation_mobile'] as $column) {
            $this->assertFalse(Schema::hasColumn('patients', $column), "patients.{$column} should be gone");
        }

        foreach (['bed_id', 'live_bed'] as $column) {
            $this->assertFalse(Schema::hasColumn('admissions', $column), "admissions.{$column} should be gone");
        }

        foreach (['referrable_type', 'referrable_id'] as $column) {
            $this->assertFalse(Schema::hasColumn('referrals', $column), "referrals.{$column} should be gone");
        }
    }

    public function test_the_directory_shows_a_visit_count_and_admission_summaries(): void
    {
        $patient = Patient::factory()->create(['mrn' => 'MRN-VISITS-1', 'name' => 'Visit Patient']);
        $dischargedAt = now()->startOfMinute()->subHours(4);

        Admission::factory()->forPatient($patient)->create([
            'ip_no' => 'IPVISIT0001',
            'admitted_at' => now()->subDays(3),
        ]);
        Admission::factory()->forPatient($patient)->discharged()->create([
            'ip_no' => 'IPVISIT0002',
            'admitted_at' => now()->subDay(),
            'discharged_at' => $dischargedAt,
        ]);

        $this->actingAs($this->frontDesk())
            ->get('/patients?q=MRN-VISITS-1&sort=visits&direction=desc')
            ->assertInertia(fn ($page) => $page
                ->has('patients.data', 1)
                ->where('patients.data.0.visitCount', 2)
                ->has('patients.data.0.admissions', 2)
                ->where('patients.data.0.admissions.0.ipNo', 'IPVISIT0002')
                ->where('patients.data.0.admissions.0.dischargedAt', $dischargedAt->format('d/m/Y H:i')));
    }

    public function test_the_patient_directory_finds_a_patient_by_mrn(): void
    {
        $patient = Patient::factory()->create(['mrn' => 'MRN-SEARCH-1', 'name' => 'MRN Search Patient']);

        $this->actingAs($this->frontDesk())
            ->get('/patients?q=MRN-SEARCH-1')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->has('patients.data', 1)
                ->where('patients.data.0.id', $patient->id));
    }
}
