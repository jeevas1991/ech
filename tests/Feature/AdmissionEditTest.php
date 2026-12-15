<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\Consultant;
use App\Models\PaymentMode;
use App\Models\Speciality;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdmissionEditTest extends TestCase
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

    private function payload(Admission $admission, array $overrides = []): array
    {
        return array_merge([
            'ip_no' => $admission->ip_no,
            'huid' => $admission->huid ?? 'HUID-EDIT-0001',
            'salutation' => $admission->salutation ?? 'Mr.',
            'patient_name' => $admission->patient_name,
            'gender' => $admission->gender,
            'age' => $admission->age,
            'mobile' => $admission->mobile ?? '9876543210',
            'address' => $admission->address ?? '1, Main Road',
            'country' => $admission->country ?? 'India',
            'consultant_id' => $admission->consultant_id,
            'speciality_id' => $admission->speciality_id ?? $this->speciality->id,
            'payment_mode_id' => $admission->payment_mode_id ?? $this->paymentMode->id,
            'diagnosis' => $admission->diagnosis,
            'referral1' => $admission->referral1,
            'referral2' => $admission->referral2,
            'bed_id' => $admission->bed_id,
            'admitted_at' => $admission->admitted_at->format('Y-m-d\TH:i'),
            'remarks' => $admission->remarks,
        ], $overrides);
    }

    public function test_required_fields_are_enforced_when_editing(): void
    {
        $admission = Admission::factory()->create();

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", [
                'ip_no' => $admission->ip_no,
                'patient_name' => $admission->patient_name,
                'gender' => $admission->gender,
                'age' => $admission->age,
                'admitted_at' => $admission->admitted_at->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasErrors([
                'huid', 'salutation', 'mobile', 'address', 'country',
                'speciality_id', 'payment_mode_id',
            ]);
    }

    public function test_an_existing_required_value_cannot_be_blanked(): void
    {
        $admission = Admission::factory()->create([
            'huid' => 'HUID-EXISTING',
            'salutation' => 'Mrs.',
            'mobile' => '9876543210',
            'address' => '5, Beach Road',
            'country' => 'India',
            'speciality_id' => $this->speciality->id,
            'payment_mode_id' => $this->paymentMode->id,
        ]);

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $this->payload($admission, [
                'mobile' => '',
                'address' => '',
            ]))
            ->assertSessionHasErrors(['mobile', 'address']);

        $this->assertSame('9876543210', $admission->fresh()->mobile);
        $this->assertSame('5, Beach Road', $admission->fresh()->address);
    }

    public function test_the_edit_screen_prefills_the_record_and_offers_searchable_options(): void
    {
        $bed = Bed::factory()->create(['code' => 'E4']);
        $consultant = Consultant::factory()->create(['name' => 'Dr. Rao']);
        $admission = Admission::factory()->forBed($bed)->create([
            'patient_name' => 'ORIGINAL NAME',
            'consultant_id' => $consultant->id,
        ]);

        $this->actingAs($this->frontDesk())
            ->get("/admissions/{$admission->id}/edit")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admissions/Edit')
                ->where('admission.name', 'ORIGINAL NAME')
                ->where('admission.bedId', $bed->id)
                ->where('admission.consultantId', $consultant->id)
                ->has('beds')
                ->has('consultants', 1)
                ->where('consultants.0.name', 'Dr. Rao'));
    }

    public function test_the_edit_form_lists_the_current_bed_plus_vacant_beds_only(): void
    {
        $current = Bed::factory()->create(['code' => 'E4']);
        $free = Bed::factory()->create(['code' => 'E7']);
        $takenByOther = Bed::factory()->create(['code' => 'E9']);

        $admission = Admission::factory()->forBed($current)->create();
        Admission::factory()->forBed($takenByOther)->create();

        $this->actingAs($this->frontDesk())
            ->get("/admissions/{$admission->id}/edit")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admissions/Edit')
                ->has('beds', 2)
                ->where('beds', function ($beds): bool {
                    $codes = collect($beds)->pluck('code')->sort()->values()->all();

                    return $codes === ['E4', 'E7']
                        && collect($beds)->firstWhere('code', 'E4')['isCurrent'] === true
                        && collect($beds)->firstWhere('code', 'E7')['isCurrent'] === false;
                }));
    }

    public function test_details_can_be_corrected_without_touching_the_bed(): void
    {
        $bed = Bed::factory()->create(['code' => 'E4']);
        $admission = Admission::factory()->forBed($bed)->create();

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $this->payload($admission, [
                'patient_name' => 'Corrected Name',
                'age' => 61,
                'diagnosis' => 'Dengue with warning signs',
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect("/admissions/{$admission->id}");

        $admission->refresh();
        $this->assertSame('CORRECTED NAME', $admission->patient_name);
        $this->assertSame(61, $admission->age);
        $this->assertSame($bed->id, $admission->bed_id);

        $this->assertSame(0, $admission->roomChanges()->count());
        $this->assertDatabaseHas('activity_logs', ['action' => 'admission.updated']);
    }

    public function test_changing_the_bed_writes_a_room_change_entry(): void
    {
        $from = Bed::factory()->create(['code' => 'E4']);
        $to = Bed::factory()->create(['code' => 'ICU 2 - 3']);
        $admission = Admission::factory()->forBed($from)->create();
        $user = $this->frontDesk();

        $this->actingAs($user)
            ->put("/admissions/{$admission->id}", $this->payload($admission, ['bed_id' => $to->id]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', fn (string $message) => str_contains($message, 'Bed change recorded'));

        $admission->refresh();
        $this->assertSame($to->id, $admission->bed_id);

        $this->assertDatabaseHas('room_changes', [
            'admission_id' => $admission->id,
            'from_bed_id' => $from->id,
            'to_bed_id' => $to->id,
            'changed_by' => $user->id,
        ]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'admission.room_changed']);
    }

    public function test_clearing_the_bed_records_an_unassigned_transfer(): void
    {
        $bed = Bed::factory()->create(['code' => 'E4']);
        $admission = Admission::factory()->forBed($bed)->create();

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $this->payload($admission, ['bed_id' => null]))
            ->assertSessionHasNoErrors();

        $admission->refresh();
        $this->assertNull($admission->bed_id);

        $this->assertDatabaseHas('room_changes', [
            'admission_id' => $admission->id,
            'from_bed_id' => $bed->id,
            'to_bed_id' => null,
        ]);
    }

    public function test_a_bed_taken_by_someone_else_is_refused(): void
    {
        $admission = Admission::factory()->forBed(Bed::factory()->create())->create();
        $occupied = Bed::factory()->create(['code' => 'E9']);
        Admission::factory()->forBed($occupied)->create(['patient_name' => 'Other Patient']);

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $this->payload($admission, ['bed_id' => $occupied->id]))
            ->assertSessionHasErrors('bed_id');
    }

    public function test_changing_onto_another_live_ip_is_refused(): void
    {
        $admission = Admission::factory()->create(['ip_no' => 'IP00000001']);
        Admission::factory()->create(['ip_no' => 'IP00000002']);

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $this->payload($admission, ['ip_no' => 'IP00000002']))
            ->assertSessionHasErrors('ip_no');
    }

    public function test_a_discharged_patient_cannot_be_moved(): void
    {
        $admission = Admission::factory()->discharged()->create();
        $bed = Bed::factory()->create();

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $this->payload($admission, ['bed_id' => $bed->id]))
            ->assertSessionHasErrors('bed_id');
    }

    public function test_a_patient_with_discharge_intimation_cannot_be_moved(): void
    {
        $admission = Admission::factory()->dischargeInitiated()->create([
            'bed_id' => Bed::factory()->create(['code' => 'E4'])->id,
        ]);
        $target = Bed::factory()->create(['code' => 'E8']);

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $this->payload($admission, ['bed_id' => $target->id]))
            ->assertSessionHasErrors('bed_id');

        $this->assertNotSame($target->id, $admission->fresh()->bed_id);
    }

    public function test_roles_without_update_permission_cannot_edit(): void
    {
        $admission = Admission::factory()->create();

        $this->actingAs($this->userWithRole(Roles::Ward))
            ->get("/admissions/{$admission->id}/edit")
            ->assertForbidden();

        $this->actingAs($this->userWithRole(Roles::Ward))
            ->put("/admissions/{$admission->id}", $this->payload($admission))
            ->assertForbidden();
    }

    public function test_validation_errors_are_reported_on_update(): void
    {
        $admission = Admission::factory()->create();

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", [])
            ->assertSessionHasErrors(['ip_no', 'patient_name', 'gender', 'age', 'admitted_at']);
    }
}
