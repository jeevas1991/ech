<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RoomChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_patient_can_be_moved_and_the_history_is_kept(): void
    {
        $from = Bed::factory()->create(['code' => 'E1']);
        $to = Bed::factory()->create(['code' => 'E5']);
        $admission = Admission::factory()->forBed($from)->create();
        $user = $this->frontDesk();

        $this->actingAs($user)
            ->post("/admissions/{$admission->id}/room", ['bed_id' => $to->id])
            ->assertSessionHasNoErrors();

        $this->assertSame($to->id, $admission->fresh()->bed_id);
        $this->assertDatabaseHas('room_changes', [
            'admission_id' => $admission->id,
            'from_bed_id' => $from->id,
            'to_bed_id' => $to->id,
            'changed_by' => $user->id,
        ]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'admission.room_changed']);
    }

    public function test_an_occupied_bed_cannot_be_the_destination(): void
    {
        $admission = Admission::factory()->forBed(Bed::factory()->create())->create();
        $occupied = Bed::factory()->create(['code' => 'E9']);
        Admission::factory()->forBed($occupied)->create();

        $this->actingAs($this->frontDesk())
            ->post("/admissions/{$admission->id}/room", ['bed_id' => $occupied->id])
            ->assertSessionHasErrors('bed_id');
    }

    public function test_moving_to_the_same_bed_is_rejected(): void
    {
        $bed = Bed::factory()->create();
        $admission = Admission::factory()->forBed($bed)->create();

        $this->actingAs($this->frontDesk())
            ->post("/admissions/{$admission->id}/room", ['bed_id' => $bed->id])
            ->assertSessionHasErrors('bed_id');
    }

    public function test_discharged_patients_cannot_be_moved(): void
    {
        $admission = Admission::factory()->discharged()->create(['bed_id' => null]);
        $bed = Bed::factory()->create();

        $this->actingAs($this->frontDesk())
            ->post("/admissions/{$admission->id}/room", ['bed_id' => $bed->id])
            ->assertSessionHasErrors('bed_id');
    }

    public function test_an_unassigned_patient_can_be_given_a_bed(): void
    {
        $admission = Admission::factory()->create(['bed_id' => null]);
        $bed = Bed::factory()->create(['code' => 'E3']);

        $this->actingAs($this->frontDesk())
            ->post("/admissions/{$admission->id}/room", ['bed_id' => $bed->id])
            ->assertSessionHasNoErrors();

        $this->assertSame($bed->id, $admission->fresh()->bed_id);
        $this->assertDatabaseHas('room_changes', [
            'admission_id' => $admission->id,
            'from_bed_id' => null,
            'to_bed_id' => $bed->id,
        ]);
    }

    public function test_patients_with_a_discharge_intimation_cannot_be_moved(): void
    {
        $bed = Bed::factory()->create(['code' => 'E2']);
        $target = Bed::factory()->create(['code' => 'E7']);
        $admission = Admission::factory()->dischargeInitiated()->create(['bed_id' => $bed->id]);

        $this->actingAs($this->frontDesk())
            ->post("/admissions/{$admission->id}/room", ['bed_id' => $target->id])
            ->assertSessionHasErrors('bed_id');

        $this->assertSame($bed->id, $admission->fresh()->bed_id);
    }

    public function test_only_permitted_roles_can_move_patients(): void
    {
        $admission = Admission::factory()->create();
        $bed = Bed::factory()->create();

        $this->actingAs($this->userWithRole(Roles::Pharmacy))
            ->post("/admissions/{$admission->id}/room", ['bed_id' => $bed->id])
            ->assertForbidden();
    }

    public function test_the_admission_file_shows_transfer_history(): void
    {
        $from = Bed::factory()->create(['code' => 'E1']);
        $to = Bed::factory()->create(['code' => 'E5']);
        $admission = Admission::factory()->forBed($from)->create();

        $this->actingAs($this->frontDesk())
            ->post("/admissions/{$admission->id}/room", ['bed_id' => $to->id]);

        $this->actingAs($this->frontDesk())
            ->get("/admissions/{$admission->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admissions/Show')
                ->where('admission.bedCode', 'E5')
                ->has('admission.roomChanges', 1)
                ->where('admission.roomChanges.0.from', 'E1')
                ->where('admission.roomChanges.0.to', 'E5'));
    }
}
