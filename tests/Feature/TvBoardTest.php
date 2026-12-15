<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\User;
use App\Models\Ward;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TvBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_board_only_contains_its_own_wards(): void
    {
        $sw = Ward::factory()->create(['code' => 'SW', 'name' => 'SW']);
        $icu = Ward::factory()->create(['code' => 'ICU 1', 'name' => 'ICU 1']);

        $swBed = Bed::factory()->for($sw)->create(['code' => 'E1']);
        Bed::factory()->for($icu)->create(['code' => 'ICU 1 - 1']);
        Admission::factory()->forBed($swBed)->create(['patient_name' => 'BED OCCUPANT']);

        $this->actingAs($this->userWithRole(Roles::Tv))
            ->get('/tv/sw')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Tv/Board')
                ->where('board.slug', 'sw')
                ->where('refreshSeconds', 60)
                ->has('census.wards', 1)
                ->where('census.wards.0.code', 'SW')
                ->has('census.wards.0.beds', 1)
                ->where('census.wards.0.beds.0.occupant.name', 'BED OCCUPANT')
                ->has('census.wards.0.beds.0.occupant.steps'));
    }

    public function test_the_sw_board_covers_sw_and_ex_wards(): void
    {
        $sw = Ward::factory()->create(['code' => 'SW']);
        $ex = Ward::factory()->create(['code' => 'EX']);
        Bed::factory()->for($sw)->create();
        Bed::factory()->for($ex)->create();

        $this->actingAs($this->userWithRole(Roles::Tv))
            ->get('/tv/sw')
            ->assertInertia(fn (Assert $page) => $page->has('census.wards', 2));
    }

    public function test_the_tetra_board_groups_the_four_tetra_wards(): void
    {
        foreach (['TETRA 1' => 'Tetra I', 'TETRA 2' => 'Tetra 2', 'TETRA 3' => 'Tetra 3', 'TETRA 4' => 'Tetra 4'] as $code => $name) {
            $ward = Ward::factory()->create(['code' => $code, 'name' => $name]);
            Bed::factory()->count(3)->for($ward)->create();
        }

        $this->actingAs($this->userWithRole(Roles::Tv))
            ->get('/tv/tetra')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Tv/Board')
                ->where('board.label', 'Tetra TV')
                ->has('census.wards', 4)
                ->where('census.wards', fn ($wards): bool => collect($wards)->pluck('code')->sort()->values()->all()
                    === ['TETRA 1', 'TETRA 2', 'TETRA 3', 'TETRA 4'])
                ->where('census.wards', fn ($wards): bool => collect($wards)->every(fn ($ward): bool => count($ward['beds']) === 3)));
    }

    public function test_unknown_boards_are_not_found(): void
    {
        $this->actingAs($this->userWithRole(Roles::Tv))
            ->get('/tv/does-not-exist')
            ->assertNotFound();
    }

    public function test_users_without_the_tv_permission_are_forbidden(): void
    {
        $this->actingAs($this->userWithRole(Roles::Admin))
            ->get('/tv/sw')
            ->assertOk();

        $user = User::factory()->create();
        $this->actingAs($user)->get('/tv/sw')->assertForbidden();
    }
}
