<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_census_counts_beds_and_occupants(): void
    {
        $ward = Ward::factory()->create(['code' => 'ICU 1', 'name' => 'ICU 1']);
        $bed = Bed::factory()->for($ward)->create(['code' => 'ICU 1 - 1']);
        Bed::factory()->for($ward)->create(['code' => 'ICU 1 - 2']);
        Admission::factory()->forBed($bed)->create(['patient_name' => 'Occupant']);
        Admission::factory()->create(['patient_name' => 'NO BED YET']);

        $this->actingAs($this->frontDesk())
            ->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('refreshSeconds', 60)
                ->where('census.totals.beds', 2)
                ->where('census.totals.occupied', 1)
                ->where('census.totals.vacant', 1)
                ->where('census.totals.unassigned', 1)
                ->has('census.unassigned', 1)
                ->where('census.unassigned.0.name', 'NO BED YET')
                ->has('census.wards', 1)
                ->has('census.wards.0.beds', 2));
    }

    public function test_unassigned_patients_are_visible_instead_of_hidden(): void
    {
        Admission::factory()->count(3)->create(['bed_id' => null]);

        $this->actingAs($this->frontDesk())
            ->get('/')
            ->assertInertia(fn (Assert $page) => $page
                ->where('census.totals.unassigned', 3)
                ->has('census.unassigned', 3));
    }

    public function test_a_user_without_census_permission_gets_no_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('census', null));
    }
}
