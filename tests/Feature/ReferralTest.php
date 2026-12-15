<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Consultant;
use App\Models\MarketingPerson;
use App\Models\PatientEncounter;
use App\Models\PaymentMode;
use App\Models\Speciality;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ReferralTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(Admission $admission, array $overrides = []): array
    {
        return array_merge([
            'admitted_at' => $admission->admitted_at->format('Y-m-d\TH:i'),
            'ip_no' => $admission->ip_no,
            'huid' => $admission->huid ?? 'HUID-REF-'.$admission->id,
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

    public function test_an_admission_can_carry_several_referrals_of_different_types(): void
    {
        $admission = Admission::factory()->create(['huid' => 'HUID-REF-1']);
        $consultant = Consultant::factory()->create(['name' => 'Dr. Ref']);
        $marketing = MarketingPerson::factory()->create(['name' => 'Ravi Marketing']);

        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload($admission, [
                'ip_no' => 'IPREF00001',
                'huid' => 'HUID-REF-1',
                'patient_id' => $admission->patient_id,
                'referrals' => [
                    ['type' => 'doctor', 'consultant_id' => $consultant->id],
                    ['type' => 'marketing', 'marketing_person_id' => $marketing->id],
                    ['type' => 'staff', 'staff_employee_code' => 'EMP12', 'staff_name' => 'Nurse Anu'],
                    ['type' => 'ambulance', 'ambulance_name' => 'City Ambulance', 'ambulance_mobile' => '9000000009'],
                    ['type' => 'outside_doctor', 'outside_doctor_name' => 'Dr. Outside'],
                    ['type' => 'self'],
                ],
            ]))
            ->assertSessionHasNoErrors();

        $created = Admission::query()->where('ip_no', 'IPREF00001')->firstOrFail();
        $this->assertSame(6, $created->referrals()->count());

        $this->assertDatabaseHas('referrals', [
            'encounter_id' => $created->encounter_id,
            'type' => 'doctor',
            'consultant_id' => $consultant->id,
        ]);
        $this->assertDatabaseHas('referrals', [
            'encounter_id' => $created->encounter_id,
            'type' => 'marketing',
            'marketing_person_id' => $marketing->id,
        ]);
        $this->assertDatabaseHas('referrals', [
            'encounter_id' => $created->encounter_id,
            'type' => 'staff',
            'staff_employee_code' => 'EMP12',
        ]);
        $this->assertDatabaseHas('referrals', [
            'encounter_id' => $created->encounter_id,
            'type' => 'ambulance',
            'ambulance_name' => 'City Ambulance',
        ]);
        $this->assertDatabaseHas('referrals', [
            'encounter_id' => $created->encounter_id,
            'type' => 'outside_doctor',
            'outside_doctor_name' => 'Dr. Outside',
        ]);
    }

    public function test_each_referral_type_requires_its_details(): void
    {
        $admission = Admission::factory()->create(['huid' => 'HUID-REF-2']);

        $cases = [
            ['type' => 'doctor'],
            ['type' => 'marketing'],
            ['type' => 'staff'],
            ['type' => 'ambulance'],
            ['type' => 'outside_doctor'],
        ];

        foreach ($cases as $index => $referral) {
            $this->actingAs($this->frontDesk())
                ->post('/admissions', $this->payload($admission, [
                    'ip_no' => 'IPREF1000'.$index,
                    'huid' => 'HUID-REF-2',
                    'referrals' => [$referral],
                ]))
                ->assertSessionHasErrors();
        }
    }

    public function test_editing_replaces_the_referral_set(): void
    {
        $admission = Admission::factory()->create(['huid' => 'HUID-REF-3']);
        $admission->referrals()->create(['type' => 'self']);
        $consultant = Consultant::factory()->create();

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $this->payload($admission, [
                'referrals' => [
                    ['type' => 'doctor', 'consultant_id' => $consultant->id],
                ],
            ]))
            ->assertSessionHasNoErrors();

        $referrals = $admission->fresh()->referrals;

        $this->assertCount(1, $referrals);
        $this->assertSame('doctor', $referrals->first()->type);
    }

    public function test_the_edit_screen_prefills_the_referrals(): void
    {
        $admission = Admission::factory()->create(['huid' => 'HUID-REF-4']);
        $admission->referrals()->create(['type' => 'self']);
        $admission->referrals()->create(['type' => 'outside_doctor', 'outside_doctor_name' => 'Dr. Prior']);

        $this->actingAs($this->frontDesk())
            ->get("/admissions/{$admission->id}/edit")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('referrals', 2)
                ->where('referrals.0.type', 'self')
                ->where('referrals.1.type', 'outside_doctor')
                ->where('referrals.1.outside_doctor_name', 'Dr. Prior')
                ->has('marketingPersons'));
    }

    public function test_the_admission_file_lists_the_referrals(): void
    {
        $admission = Admission::factory()->create();
        $admission->referrals()->create(['type' => 'self']);
        $admission->referrals()->create(['type' => 'outside_doctor', 'outside_doctor_name' => 'Dr. File']);

        $this->actingAs($this->frontDesk())
            ->get("/admissions/{$admission->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admissions/Show')
                ->has('referrals', 2)
                ->where('referrals.0.type', 'self')
                ->where('referrals.1.label', 'Dr. File'));
    }

    public function test_referrals_belong_to_the_encounter(): void
    {
        $admission = Admission::factory()->create();
        $referral = $admission->referrals()->create(['type' => 'self']);

        $this->assertSame($admission->encounter_id, $referral->fresh()->encounter_id);
        $this->assertInstanceOf(PatientEncounter::class, $referral->fresh()->encounter);
    }
}
