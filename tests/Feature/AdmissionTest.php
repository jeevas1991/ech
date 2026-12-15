<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\PaymentMode;
use App\Models\Speciality;
use App\Models\Ward;
use App\Support\Roles;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdmissionTest extends TestCase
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

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'ip_no' => 'IP01009999',
            'huid' => 'HUID-TEST-0001',
            'salutation' => 'Mr.',
            'patient_name' => 'Test Patient',
            'gender' => 'male',
            'age' => 44,
            'mobile' => '9876543210',
            'payment_mode_id' => $this->paymentMode->id,
            'speciality_id' => $this->speciality->id,
            'address' => '12, Beach Road',
            'country' => 'India',
            'diagnosis' => 'Dengue fever',
            'referral1' => 'SELF',
            'admitted_at' => now()->format('Y-m-d\TH:i'),
        ], $overrides);
    }

    public function test_the_form_lists_beds_consultants_and_payment_modes(): void
    {
        $ward = Ward::factory()->create(['code' => 'ICU 1']);
        Bed::factory()->for($ward)->create(['code' => 'ICU 1 - 1']);

        $this->actingAs($this->frontDesk())
            ->get('/admissions/create')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admissions/Create')
                ->has('beds', 1)
                ->where('beds.0.code', 'ICU 1 - 1'));
    }

    public function test_only_vacant_beds_are_offered_on_the_create_form(): void
    {
        $free = Bed::factory()->create(['code' => 'E1']);
        $taken = Bed::factory()->create(['code' => 'E2']);
        Admission::factory()->forBed($taken)->create();

        $this->actingAs($this->frontDesk())
            ->get('/admissions/create')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('beds', 1)
                ->where('beds.0.code', $free->code)
                ->where('beds.0.isCurrent', false));
    }

    public function test_a_clerk_can_register_an_admission_in_a_bed(): void
    {
        $bed = Bed::factory()->create(['code' => 'E1']);

        $response = $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['bed_id' => $bed->id]));

        $response->assertRedirect('/')->assertSessionHasNoErrors();

        $admission = Admission::query()->firstOrFail();
        $this->assertSame('IP01009999', $admission->ip_no);
        $this->assertSame($bed->id, $admission->bed_id);
        $this->assertSame('in_admission', $admission->status->value);
        $this->assertDatabaseHas('activity_logs', ['action' => 'admission.created']);
    }

    public function test_an_admission_can_be_saved_without_a_bed(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload())
            ->assertSessionHasNoErrors();

        $this->assertNull(Admission::query()->firstOrFail()->bed_id);
    }

    public function test_a_duplicate_active_ip_number_is_rejected(): void
    {
        Admission::factory()->create(['ip_no' => 'IP01009999']);

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload())
            ->assertSessionHasErrors('ip_no');

        $this->assertSame(1, Admission::query()->count());
    }

    public function test_the_same_ip_can_be_readmitted_after_discharge(): void
    {
        Admission::factory()->discharged()->create(['ip_no' => 'IP01009999']);

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload())
            ->assertSessionHasNoErrors();

        $this->assertSame(2, Admission::query()->where('ip_no', 'IP01009999')->count());
    }

    public function test_an_occupied_bed_cannot_be_double_booked(): void
    {
        $bed = Bed::factory()->create(['code' => 'E2']);
        Admission::factory()->forBed($bed)->create();

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['bed_id' => $bed->id]))
            ->assertSessionHasErrors('bed_id');
    }

    public function test_the_database_itself_blocks_a_second_live_admission_for_one_ip(): void
    {
        Admission::factory()->create(['ip_no' => 'IP01007777']);

        $this->expectException(QueryException::class);

        Admission::factory()->create(['ip_no' => 'IP01007777']);
    }

    public function test_a_speciality_is_required_to_save_an_admission(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['speciality_id' => null]))
            ->assertSessionHasErrors('speciality_id');

        $this->assertSame(0, Admission::query()->count());
    }

    public function test_the_chosen_speciality_is_stored_on_the_admission(): void
    {
        $cardiology = Speciality::factory()->create(['name' => 'Cardiology']);

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['speciality_id' => $cardiology->id]))
            ->assertSessionHasNoErrors();

        $this->assertSame($cardiology->id, Admission::query()->firstOrFail()->speciality_id);
    }

    public function test_validation_errors_are_reported(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', [])
            ->assertSessionHasErrors([
                'ip_no', 'huid', 'salutation', 'patient_name', 'gender', 'age',
                'mobile', 'speciality_id', 'address', 'country', 'admitted_at',
            ]);
    }

    public function test_identity_and_contact_details_are_stored_normalised(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload([
                'huid' => '  huid-test-0001  ',
                'mobile' => '+91 98765-43210',
                'alternate_mobile' => '044 2345 6789',
                'whatsapp' => '9876543210',
                'email' => 'patient@example.com',
                'aadhar' => '1234 5678 9012',
                'nationality' => 'Indian',
                'dob' => '1981-04-17',
                'marital_status' => 'Married',
                'pincode' => '600 001',
                'city' => 'Chennai',
                'state' => 'Tamil Nadu',
                'country' => 'India',
            ]))
            ->assertSessionHasNoErrors();

        $admission = Admission::query()->firstOrFail();
        $this->assertSame('HUID-TEST-0001', $admission->huid);
        $this->assertSame('+919876543210', $admission->mobile);
        $this->assertSame('04423456789', $admission->alternate_mobile);
        $this->assertSame('123456789012', $admission->aadhar);
        $this->assertSame('600001', $admission->pincode);
        $this->assertSame('1981-04-17', $admission->dob->format('Y-m-d'));
        $this->assertSame('Chennai', $admission->city);
        $this->assertSame('Mr.', $admission->salutation);
        $this->assertSame($this->speciality->id, $admission->speciality_id);
    }

    public function test_optional_profile_fields_can_be_left_empty(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload())
            ->assertSessionHasNoErrors();

        $admission = Admission::query()->firstOrFail();
        $this->assertNull($admission->aadhar);
        $this->assertNull($admission->email);
        $this->assertNull($admission->dob);
        $this->assertNull($admission->city);
        $this->assertSame('India', $admission->country);
    }

    public function test_a_huid_cannot_be_used_twice(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['ip_no' => 'IP01000001', 'huid' => 'HUID-DUPLICATE']))
            ->assertSessionHasNoErrors();

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['ip_no' => 'IP01000002', 'huid' => 'HUID-DUPLICATE']))
            ->assertSessionHasErrors('huid');
    }

    public function test_aadhaar_must_be_twelve_digits(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['aadhar' => '12345']))
            ->assertSessionHasErrors('aadhar');
    }

    public function test_a_future_date_of_birth_is_rejected(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['dob' => now()->addDay()->toDateString()]))
            ->assertSessionHasErrors('dob');
    }

    public function test_an_unknown_mobile_format_is_rejected(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['mobile' => 'call-me']))
            ->assertSessionHasErrors('mobile');
    }

    public function test_the_form_offers_salutations_statuses_and_countries(): void
    {
        $this->actingAs($this->frontDesk())
            ->get('/admissions/create')
            ->assertInertia(fn (Assert $page) => $page
                ->has('profileOptions.salutations', count(config('hospital.salutations')))
                ->has('profileOptions.maritalStatuses', count(config('hospital.marital_statuses')))
                ->has('profileOptions.countries', count(config('hospital.countries')))
                ->where('profileOptions.defaultCountry', 'India')
                ->where('defaults.country', 'India'));
    }

    public function test_roles_without_the_create_permission_are_forbidden(): void
    {
        $this->actingAs($this->userWithRole(Roles::Accounts))
            ->post('/admissions', $this->payload())
            ->assertForbidden();

        $this->actingAs($this->userWithRole(Roles::Accounts))
            ->get('/admissions/create')
            ->assertForbidden();
    }
}
