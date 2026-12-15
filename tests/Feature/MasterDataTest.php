<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\Consultant;
use App\Models\Department;
use App\Models\MarketingPerson;
use App\Models\PaymentMode;
use App\Models\Speciality;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_wards_can_be_added_edited_and_hidden(): void
    {
        $this->actingAs($this->admin())
            ->post('/masters/wards', ['code' => 'icu 4', 'name' => 'ICU 4', 'sort_order' => 4])
            ->assertSessionHasNoErrors();

        $ward = Ward::query()->where('code', 'ICU 4')->firstOrFail();
        $this->assertTrue($ward->is_active);

        $this->actingAs($this->admin())
            ->put("/masters/wards/{$ward->id}", ['code' => 'ICU 4', 'name' => 'ICU Four', 'sort_order' => 5])
            ->assertSessionHasNoErrors();

        $this->assertSame('ICU Four', $ward->fresh()->name);

        $this->actingAs($this->admin())
            ->delete("/masters/wards/{$ward->id}")
            ->assertSessionHasNoErrors();

        $this->assertFalse($ward->fresh()->is_active);
        $this->assertDatabaseHas('activity_logs', ['action' => 'master.ward_hidden']);
    }

    public function test_a_ward_with_beds_cannot_be_hidden(): void
    {
        $ward = Ward::factory()->create();
        Bed::factory()->for($ward)->create(['is_active' => true]);

        $this->actingAs($this->admin())
            ->delete("/masters/wards/{$ward->id}")
            ->assertSessionHasErrors('code');

        $this->assertTrue($ward->fresh()->is_active);
    }

    public function test_an_occupied_bed_cannot_be_hidden(): void
    {
        $bed = Bed::factory()->create();
        Admission::factory()->forBed($bed)->create();

        $this->actingAs($this->admin())
            ->delete("/masters/beds/{$bed->id}")
            ->assertSessionHasErrors('code');

        $this->assertTrue($bed->fresh()->is_active);
    }

    public function test_a_free_bed_can_be_hidden_and_restored(): void
    {
        $bed = Bed::factory()->create(['code' => 'E9']);

        $this->actingAs($this->admin())
            ->delete("/masters/beds/{$bed->id}")
            ->assertSessionHasNoErrors();

        $this->assertFalse($bed->fresh()->is_active);

        $this->actingAs($this->admin())
            ->post("/masters/beds/{$bed->id}/restore")
            ->assertSessionHasNoErrors();

        $this->assertTrue($bed->fresh()->is_active);
    }

    public function test_hidden_records_are_excluded_unless_requested(): void
    {
        $active = Ward::factory()->create(['code' => 'AA']);
        $hidden = Ward::factory()->create(['code' => 'BB', 'is_active' => false]);

        $this->actingAs($this->admin())
            ->get('/masters/wards')
            ->assertInertia(fn (Assert $page) => $page
                ->has('rows', 1)
                ->where('rows.0.code', $active->code)
                ->where('showingHidden', false));

        $this->actingAs($this->admin())
            ->get('/masters/wards?hidden=1')
            ->assertInertia(fn (Assert $page) => $page
                ->has('rows', 2)
                ->where('showingHidden', true)
                ->where('rows', fn ($rows): bool => collect($rows)->contains(
                    fn ($row): bool => $row['code'] === $hidden->code && $row['isActive'] === false,
                )));
    }

    public function test_beds_payload_carries_the_ward_and_occupancy(): void
    {
        $ward = Ward::factory()->create(['code' => 'SW']);
        $free = Bed::factory()->for($ward)->create(['code' => 'S1']);
        $taken = Bed::factory()->for($ward)->create(['code' => 'S2']);
        Admission::factory()->forBed($taken)->create();

        $this->actingAs($this->admin())
            ->get('/masters/beds')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Masters/Beds')
                ->has('rows', 2)
                ->has('wardOptions', 1)
                ->where('rows', fn ($rows): bool => collect($rows)->firstWhere('code', $free->code)['occupied'] === false
                    && collect($rows)->firstWhere('code', $taken->code)['occupied'] === true
                    && collect($rows)->every(fn ($row): bool => $row['wardCode'] === 'SW')));
    }

    public function test_consultants_can_be_added_with_a_speciality(): void
    {
        $speciality = Speciality::factory()->create(['name' => 'Cardiology']);

        $this->actingAs($this->admin())
            ->post('/masters/consultants', ['name' => 'Dr. New', 'speciality_id' => $speciality->id])
            ->assertSessionHasNoErrors();

        $consultant = Consultant::query()->where('name', 'Dr. New')->firstOrFail();
        $this->assertSame($speciality->id, $consultant->speciality_id);
        $this->assertDatabaseHas('activity_logs', ['action' => 'master.consultant_created']);
    }

    public function test_payment_modes_can_be_added_and_hidden(): void
    {
        $this->actingAs($this->admin())
            ->post('/masters/payment-modes', ['code' => 'upI', 'name' => 'UPI'])
            ->assertSessionHasNoErrors();

        $mode = PaymentMode::query()->where('code', 'UPI')->firstOrFail();

        $this->actingAs($this->admin())
            ->delete("/masters/payment-modes/{$mode->id}")
            ->assertSessionHasNoErrors();

        $this->assertFalse($mode->fresh()->is_active);
    }

    public function test_lists_can_be_sorted_by_clicking_a_column(): void
    {
        Ward::factory()->create(['code' => 'AAA', 'name' => 'Alpha', 'sort_order' => 1]);
        Ward::factory()->create(['code' => 'ZZZ', 'name' => 'Zulu', 'sort_order' => 2]);

        $this->actingAs($this->admin())
            ->get('/masters/wards?sort=name&direction=desc')
            ->assertInertia(fn (Assert $page) => $page
                ->where('sort', 'name')
                ->where('direction', 'desc')
                ->where('rows.0.code', 'ZZZ'));

        $this->actingAs($this->admin())
            ->get('/masters/wards?sort=code&direction=asc')
            ->assertInertia(fn (Assert $page) => $page
                ->where('rows.0.code', 'AAA'));
    }

    public function test_unknown_sort_columns_fall_back_to_the_default_order(): void
    {
        Ward::factory()->create(['code' => 'BBB', 'sort_order' => 1]);
        Ward::factory()->create(['code' => 'AAA', 'sort_order' => 2]);

        $this->actingAs($this->admin())
            ->get('/masters/wards?sort=password&direction=desc')
            ->assertInertia(fn (Assert $page) => $page->where('rows.0.code', 'BBB'));
    }

    public function test_bed_codes_sort_naturally_not_lexicographically(): void
    {
        $ward = Ward::factory()->create(['code' => 'E']);
        Bed::factory()->for($ward)->create(['code' => 'E10']);
        Bed::factory()->for($ward)->create(['code' => 'E2']);
        Bed::factory()->for($ward)->create(['code' => 'E1']);

        $this->actingAs($this->admin())
            ->get('/masters/beds?sort=code&direction=asc')
            ->assertInertia(fn (Assert $page) => $page
                ->where('rows.0.code', 'E1')
                ->where('rows.1.code', 'E2')
                ->where('rows.2.code', 'E10'));

        $this->actingAs($this->admin())
            ->get('/masters/beds?sort=code&direction=desc')
            ->assertInertia(fn (Assert $page) => $page
                ->where('rows.0.code', 'E10')
                ->where('rows.2.code', 'E1'));
    }

    public function test_ward_bays_sort_naturally_within_a_block(): void
    {
        $ward = Ward::factory()->create(['code' => 'ICU 1']);
        Bed::factory()->for($ward)->create(['code' => 'ICU 1 - 10']);
        Bed::factory()->for($ward)->create(['code' => 'ICU 1 - 2']);
        Bed::factory()->for($ward)->create(['code' => 'ICU 1 - 1']);

        $this->actingAs($this->admin())
            ->get('/masters/beds?sort=code&direction=asc')
            ->assertInertia(fn (Assert $page) => $page
                ->where('rows.0.code', 'ICU 1 - 1')
                ->where('rows.1.code', 'ICU 1 - 2')
                ->where('rows.2.code', 'ICU 1 - 10'));
    }

    public function test_departments_can_be_added_edited_hidden_and_restored(): void
    {
        $this->actingAs($this->admin())
            ->post('/masters/departments', ['code' => 'card', 'name' => 'Cardiology', 'sort_order' => 1])
            ->assertSessionHasNoErrors();

        $department = Department::query()->where('code', 'CARD')->firstOrFail();
        $this->assertTrue($department->is_active);
        $this->assertDatabaseHas('activity_logs', ['action' => 'master.department_created']);

        $this->actingAs($this->admin())
            ->put("/masters/departments/{$department->id}", ['code' => 'CARD', 'name' => 'Cardiac Sciences'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Cardiac Sciences', $department->fresh()->name);

        $this->actingAs($this->admin())
            ->delete("/masters/departments/{$department->id}")
            ->assertSessionHasNoErrors();

        $this->assertFalse($department->fresh()->is_active);

        $this->actingAs($this->admin())
            ->get('/masters/departments')
            ->assertInertia(fn (Assert $page) => $page->has('rows', 0));

        $this->actingAs($this->admin())
            ->get('/masters/departments?hidden=1')
            ->assertInertia(fn (Assert $page) => $page
                ->has('rows', 1)
                ->where('rows.0.code', 'CARD')
                ->where('rows.0.isActive', false));

        $this->actingAs($this->admin())
            ->post("/masters/departments/{$department->id}/restore")
            ->assertSessionHasNoErrors();

        $this->assertTrue($department->fresh()->is_active);
    }

    public function test_department_codes_must_be_unique(): void
    {
        Department::factory()->create(['code' => 'ORTH']);

        $this->actingAs($this->admin())
            ->post('/masters/departments', ['code' => 'ORTH', 'name' => 'Orthopaedics'])
            ->assertSessionHasErrors('code');
    }

    public function test_marketing_persons_can_be_added_edited_hidden_and_restored(): void
    {
        $this->actingAs($this->admin())
            ->post('/masters/marketing-persons', [
                'name' => 'Ravi Kumar',
                'mobile' => '9876543210',
                'email' => 'ravi@example.com',
                'whatsapp' => '9876543210',
                'address' => '12 Market Road, Chennai',
            ])
            ->assertSessionHasNoErrors();

        $person = MarketingPerson::query()->where('name', 'Ravi Kumar')->firstOrFail();
        $this->assertTrue($person->is_active);
        $this->assertDatabaseHas('activity_logs', ['action' => 'master.marketing_person_created']);

        $this->actingAs($this->admin())
            ->put("/masters/marketing-persons/{$person->id}", [
                'name' => 'Ravi Kumar',
                'mobile' => '9876500000',
                'email' => 'ravi.k@example.com',
                'whatsapp' => '9876500000',
                'address' => '14 Market Road, Chennai',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('ravi.k@example.com', $person->fresh()->email);

        $this->actingAs($this->admin())
            ->delete("/masters/marketing-persons/{$person->id}")
            ->assertSessionHasNoErrors();

        $this->assertFalse($person->fresh()->is_active);

        $this->actingAs($this->admin())
            ->get('/masters/marketing-persons')
            ->assertInertia(fn (Assert $page) => $page->has('rows', 0));

        $this->actingAs($this->admin())
            ->get('/masters/marketing-persons?hidden=1')
            ->assertInertia(fn (Assert $page) => $page
                ->has('rows', 1)
                ->where('rows.0.name', 'Ravi Kumar')
                ->where('rows.0.isActive', false));

        $this->actingAs($this->admin())
            ->post("/masters/marketing-persons/{$person->id}/restore")
            ->assertSessionHasNoErrors();

        $this->assertTrue($person->fresh()->is_active);
    }

    public function test_marketing_person_contacts_are_validated(): void
    {
        $this->actingAs($this->admin())
            ->post('/masters/marketing-persons', ['name' => 'Bad Email', 'email' => 'not-an-email'])
            ->assertSessionHasErrors('email');

        $this->actingAs($this->admin())
            ->post('/masters/marketing-persons', ['name' => 'Bad Phone', 'mobile' => 'abc'])
            ->assertSessionHasErrors('mobile');

        $this->actingAs($this->admin())
            ->post('/masters/marketing-persons', ['email' => 'no-name@example.com'])
            ->assertSessionHasErrors('name');
    }

    public function test_codes_and_names_must_be_unique(): void
    {
        Ward::factory()->create(['code' => 'SW']);
        Speciality::factory()->create(['name' => 'Cardiology']);

        $this->actingAs($this->admin())
            ->post('/masters/wards', ['code' => 'SW', 'name' => 'Duplicate'])
            ->assertSessionHasErrors('code');

        $this->actingAs($this->admin())
            ->post('/masters/specialities', ['name' => 'Cardiology'])
            ->assertSessionHasErrors('name');
    }

    public function test_the_old_masters_url_redirects_to_wards(): void
    {
        $this->actingAs($this->admin())
            ->get('/masters')
            ->assertRedirect('/masters/wards');
    }

    public function test_every_master_page_loads(): void
    {
        foreach (['wards', 'beds', 'departments', 'specialities', 'consultants', 'payment-modes', 'marketing-persons'] as $resource) {
            $this->actingAs($this->admin())
                ->get("/masters/{$resource}")
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page->has('rows'));
        }
    }

    public function test_only_masters_managers_can_edit_masters(): void
    {
        $ward = Ward::factory()->create();

        $this->actingAs($this->frontDesk())
            ->post('/masters/wards', ['code' => 'NEW', 'name' => 'New'])
            ->assertForbidden();

        $this->actingAs($this->frontDesk())
            ->delete("/masters/wards/{$ward->id}")
            ->assertForbidden();
    }
}
