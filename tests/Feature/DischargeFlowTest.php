<?php

namespace Tests\Feature;

use App\Enums\AdmissionStatus;
use App\Models\Admission;
use App\Models\Bed;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DischargeFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_worklist_lists_admitted_and_initiated_patients(): void
    {
        Admission::factory()->create(['patient_name' => 'Waiting']);
        Admission::factory()->dischargeInitiated()->create(['patient_name' => 'In progress']);

        $this->actingAs($this->wardNurse())
            ->get('/discharges')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Discharges/Index')
                ->has('inAdmission', 1)
                ->has('initiated', 1));
    }

    public function test_intimation_stamps_the_time_and_status(): void
    {
        $admission = Admission::factory()->create(['bed_id' => Bed::factory()]);

        $this->actingAs($this->wardNurse())
            ->post("/admissions/{$admission->id}/discharge")
            ->assertSessionHasNoErrors();

        $admission->refresh();
        $this->assertSame(AdmissionStatus::DischargeInitiated, $admission->status);
        $this->assertNotNull($admission->initiated_at);
        $this->assertDatabaseHas('activity_logs', ['action' => 'discharge.initiated']);
    }

    public function test_discharge_cannot_be_initiated_without_a_room(): void
    {
        $admission = Admission::factory()->create(['bed_id' => null]);

        $this->actingAs($this->wardNurse())
            ->post("/admissions/{$admission->id}/discharge")
            ->assertSessionHasErrors('status');

        $this->assertSame(AdmissionStatus::InAdmission, $admission->fresh()->status);
    }

    public function test_a_patient_is_discharged_only_after_all_four_clearances(): void
    {
        $admission = Admission::factory()->dischargeInitiated()->create();
        $ward = $this->wardNurse();
        $accounts = $this->userWithRole(Roles::Accounts);
        $pharmacy = $this->userWithRole(Roles::Pharmacy);

        foreach (['summary_committed', 'summary_completed'] as $step) {
            $this->actingAs($ward)->post("/admissions/{$admission->id}/steps", ['step' => $step]);
        }

        $this->actingAs($accounts)->post("/admissions/{$admission->id}/steps", ['step' => 'accounts']);

        $admission->refresh();
        $this->assertSame(AdmissionStatus::DischargeInitiated, $admission->status);
        $this->assertNull($admission->discharged_at);

        $this->actingAs($pharmacy)->post("/admissions/{$admission->id}/steps", ['step' => 'pharmacy']);

        $admission->refresh();
        $this->assertSame(AdmissionStatus::Discharged, $admission->status);
        $this->assertNotNull($admission->discharged_at);
        $this->assertSame($pharmacy->id, $admission->discharged_by);
        $this->assertNotNull($admission->summary_committed_at);
        $this->assertNotNull($admission->summary_completed_at);
        $this->assertNotNull($admission->accounts_cleared_at);
        $this->assertNotNull($admission->pharmacy_cleared_at);
    }

    public function test_a_clearance_cannot_be_recorded_before_intimation(): void
    {
        $admission = Admission::factory()->create();

        $this->actingAs($this->wardNurse())
            ->post("/admissions/{$admission->id}/steps", ['step' => 'summary_committed'])
            ->assertSessionHasErrors('status');

        $this->assertNull($admission->fresh()->summary_committed_at);
    }

    public function test_a_role_cannot_record_another_departments_clearance(): void
    {
        $admission = Admission::factory()->dischargeInitiated()->create();

        $this->actingAs($this->userWithRole(Roles::Accounts))
            ->post("/admissions/{$admission->id}/steps", ['step' => 'pharmacy'])
            ->assertForbidden();
    }

    public function test_recording_the_same_step_twice_does_not_move_the_timestamp(): void
    {
        $admission = Admission::factory()->dischargeInitiated()->create();
        $ward = $this->wardNurse();

        $this->actingAs($ward)->post("/admissions/{$admission->id}/steps", ['step' => 'summary_committed']);
        $first = $admission->fresh()->summary_committed_at;

        $this->travel(5)->minutes();

        $this->actingAs($ward)->post("/admissions/{$admission->id}/steps", ['step' => 'summary_committed']);

        $this->assertTrue($first->equalTo($admission->fresh()->summary_committed_at));
    }

    public function test_cancelling_an_intimation_clears_everything(): void
    {
        $admission = Admission::factory()->dischargeInitiated()->create();

        $this->actingAs($this->wardNurse())
            ->post("/admissions/{$admission->id}/discharge/cancel")
            ->assertSessionHasNoErrors();

        $admission->refresh();
        $this->assertSame(AdmissionStatus::InAdmission, $admission->status);
        $this->assertNull($admission->initiated_at);
    }

    public function test_a_discharged_patient_cannot_be_re_discharged(): void
    {
        $admission = Admission::factory()->discharged()->create();

        $this->actingAs($this->wardNurse())
            ->post("/admissions/{$admission->id}/discharge")
            ->assertSessionHasErrors('status');
    }
}
