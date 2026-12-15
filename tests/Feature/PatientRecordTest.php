<?php

namespace Tests\Feature;

use App\Enums\AdmissionStatus;
use App\Models\Admission;
use App\Models\Patient;
use App\Models\PaymentMode;
use App\Models\Speciality;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PatientRecordTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function payload(Admission $admission, array $overrides = []): array
    {
        return array_merge([
            'admitted_at' => $admission->admitted_at->format('Y-m-d\TH:i'),
            'ip_no' => $admission->ip_no,
            'huid' => $admission->huid ?? 'HUID-TEST-'.$admission->id,
            'salutation' => 'Mr.',
            'patient_name' => $admission->patient_name,
            'gender' => $admission->gender,
            'age' => $admission->age,
            'mobile' => $admission->mobile ?? '9876543210',
            'speciality_id' => $admission->speciality_id
                ?? Speciality::query()->value('id')
                ?? Speciality::factory()->create()->id,
            'payment_mode_id' => $admission->payment_mode_id
                ?? PaymentMode::query()->value('id')
                ?? PaymentMode::factory()->create()->id,
            'address' => $admission->address ?? '12 Test Street',
            'country' => $admission->country ?? 'India',
            'bed_id' => $admission->bed_id,
        ], $overrides);
    }

    public function test_demographics_live_on_the_patient_not_the_admission(): void
    {
        $admission = Admission::factory()->create([
            'patient_name' => 'Shared Patient',
            'huid' => 'HUID-SHARED-1',
            'mobile' => '9876543210',
        ]);

        $this->assertDatabaseHas('patients', ['id' => $admission->patient_id, 'name' => 'Shared Patient']);
        $this->assertFalse(Schema::hasColumn('admissions', 'patient_name'));

        $this->assertSame('SHARED PATIENT', $admission->patient_name);
    }

    public function test_two_admissions_can_share_one_patient_record(): void
    {
        $patient = Patient::factory()->create(['huid' => 'HUID-READMIT', 'name' => 'Readmitted Patient']);

        Admission::factory()->forPatient($patient)->create(['ip_no' => 'IP90000001']);
        Admission::factory()->forPatient($patient)->create(['ip_no' => 'IP90000002']);

        $this->assertSame(1, Patient::query()->where('mrn', 'HUID-READMIT')->count());
        $this->assertSame(2, $patient->admissions()->count());
    }

    public function test_an_existing_patient_can_be_picked_for_a_new_admission(): void
    {
        $patient = Patient::factory()->create(['huid' => 'HUID-PICK', 'name' => 'Picked Patient']);
        $existing = Admission::factory()->forPatient($patient)->create();

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload($existing, [
                'ip_no' => 'IP91000001',
                'patient_id' => $patient->id,
                'patient_name' => 'Picked Patient',
                'huid' => 'HUID-PICK',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Patient::query()->where('mrn', 'HUID-PICK')->count());
        $this->assertSame(2, $patient->admissions()->count());
    }

    public function test_editing_demographics_updates_the_shared_patient(): void
    {
        $patient = Patient::factory()->create(['name' => 'Before Edit', 'huid' => 'HUID-EDIT']);
        $first = Admission::factory()->forPatient($patient)->create();
        $second = Admission::factory()->forPatient($patient)->create();

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$first->id}", $this->payload($first, [
                'patient_name' => 'After Edit',
                'huid' => 'HUID-EDIT',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame('AFTER EDIT', $patient->fresh()->name);
        $this->assertSame('AFTER EDIT', $second->fresh()->patient_name);
    }

    public function test_new_patient_fields_are_saved(): void
    {
        $admission = Admission::factory()->create(['huid' => 'HUID-EXTRA']);

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $this->payload($admission, [
                'huid' => 'HUID-EXTRA',
                'blood_group' => 'O+',
                'religion' => 'Hindu',
                'occupation' => 'Engineer',
                'abha_number' => '12-3456-7890',
                'national_id' => 'ABCD1234',
                'relation' => 'Spouse',
                'relation_name' => 'Jane Doe',
                'relation_mobile' => '9000000000',
                'is_vip' => true,
            ]))
            ->assertSessionHasNoErrors();

        $patient = $admission->fresh()->patient;

        $this->assertSame('O+', $patient->blood_group);
        $this->assertSame('Engineer', $patient->occupation);
        $this->assertSame('Jane Doe', $patient->relation_name);
        $this->assertTrue($patient->is_vip);
    }

    public function test_the_patient_directory_search_covers_name_mobile_huid_and_ip(): void
    {
        $patient = Patient::factory()->create([
            'name' => 'DIRECTORY SEARCH',
            'huid' => 'HUID-DIR',
            'mobile' => '9111111111',
        ]);
        Admission::factory()->forPatient($patient)->create(['ip_no' => 'IP77000001']);

        foreach (['Directory', '9111111111', 'HUID-DIR', 'IP77000001'] as $term) {
            $this->actingAs($this->frontDesk())
                ->get('/patients?q='.urlencode($term))
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Patients/Index')
                    ->has('patients.data', 1)
                    ->where('patients.data.0.name', 'DIRECTORY SEARCH'));
        }
    }

    public function test_patients_can_be_found_by_op_number(): void
    {
        $patient = Patient::factory()->create(['name' => 'OP PATIENT', 'op_no' => 'OP202600123']);

        $this->actingAs($this->frontDesk())
            ->get('/patients?q=OP202600123')
            ->assertInertia(fn (Assert $page) => $page
                ->has('patients.data', 1)
                ->where('patients.data.0.name', 'OP PATIENT'));
    }

    public function test_the_patient_lookup_endpoint_returns_matches_for_the_admission_form(): void
    {
        $patient = Patient::factory()->create(['name' => 'LOOKUP PATIENT', 'huid' => 'HUID-LOOKUP']);
        Admission::factory()->forPatient($patient)->create(['ip_no' => 'IP66000001']);

        $this->actingAs($this->frontDesk())
            ->getJson('/patients/search?q=IP66000001')
            ->assertOk()
            ->assertJsonPath('patients.0.name', 'LOOKUP PATIENT')
            ->assertJsonPath('patients.0.huid', 'HUID-LOOKUP');
    }

    public function test_the_directory_defaults_to_newest_added_first(): void
    {
        $older = Patient::factory()->create(['name' => 'OLDER RECORD']);
        $newer = Patient::factory()->create(['name' => 'NEWER RECORD']);

        DB::table('patients')->where('id', $older->id)->update(['created_at' => now()->subDays(3)]);
        DB::table('patients')->where('id', $newer->id)->update(['created_at' => now()]);

        $this->actingAs($this->frontDesk())
            ->get('/patients')
            ->assertInertia(fn (Assert $page) => $page
                ->where('patients.data.0.name', 'NEWER RECORD')
                ->where('sort', 'added')
                ->where('direction', 'desc'));
    }

    public function test_patient_columns_can_be_sorted(): void
    {
        Patient::factory()->create(['name' => 'ZULU RECORD']);
        Patient::factory()->create(['name' => 'ALPHA RECORD']);

        $this->actingAs($this->frontDesk())
            ->get('/patients?sort=name&direction=asc')
            ->assertInertia(fn (Assert $page) => $page
                ->where('sort', 'name')
                ->where('patients.data.0.name', 'ALPHA RECORD'));

        $this->actingAs($this->frontDesk())
            ->get('/patients?sort=drop&direction=asc')
            ->assertInertia(fn (Assert $page) => $page->where('sort', 'added'));
    }

    public function test_an_admission_without_a_patient_is_impossible_after_creation(): void
    {
        $admission = Admission::factory()->create();

        $this->assertNotNull($admission->patient_id);
        $this->assertInstanceOf(Patient::class, $admission->patient);
        $this->assertSame(AdmissionStatus::InAdmission, $admission->fresh()->status);
    }
}
