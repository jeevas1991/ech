<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Consultant;
use App\Models\Speciality;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SpecialityTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_add_a_speciality(): void
    {
        $this->actingAs($this->admin())
            ->post('/masters/specialities', ['name' => 'Cardiology'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('specialities', ['name' => 'Cardiology', 'is_active' => true]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'master.speciality_created']);
    }

    public function test_speciality_names_are_unique(): void
    {
        Speciality::factory()->create(['name' => 'Cardiology']);

        $this->actingAs($this->admin())
            ->post('/masters/specialities', ['name' => 'Cardiology'])
            ->assertSessionHasErrors('name');
    }

    public function test_a_speciality_can_be_hidden_and_shown(): void
    {
        $speciality = Speciality::factory()->create(['name' => 'Neurology', 'is_active' => true]);

        $this->actingAs($this->admin())
            ->delete("/masters/specialities/{$speciality->id}")
            ->assertSessionHasNoErrors();

        $this->assertFalse($speciality->fresh()->is_active);

        $this->actingAs($this->admin())
            ->post("/masters/specialities/{$speciality->id}/restore")
            ->assertSessionHasNoErrors();

        $this->assertTrue($speciality->fresh()->is_active);
    }

    public function test_a_doctor_can_be_created_with_a_speciality(): void
    {
        $speciality = Speciality::factory()->create(['name' => 'Urology']);

        $this->actingAs($this->admin())
            ->post('/masters/consultants', ['name' => 'Dr. Vasudevan', 'speciality_id' => $speciality->id])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('consultants', [
            'name' => 'Dr. Vasudevan',
            'speciality_id' => $speciality->id,
        ]);
    }

    public function test_a_doctors_speciality_can_be_changed(): void
    {
        $cardiology = Speciality::factory()->create(['name' => 'Cardiology']);
        $consultant = Consultant::factory()->create(['name' => 'Dr. Rao']);

        $this->actingAs($this->admin())
            ->put("/masters/consultants/{$consultant->id}", [
                'name' => 'Dr. Rao',
                'speciality_id' => $cardiology->id,
                'is_active' => true,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame($cardiology->id, $consultant->fresh()->speciality_id);
    }

    public function test_an_unknown_speciality_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post('/masters/consultants', ['name' => 'Dr. Ghost', 'speciality_id' => 9999])
            ->assertSessionHasErrors('speciality_id');
    }

    public function test_the_masters_page_lists_specialities_with_doctor_counts(): void
    {
        $speciality = Speciality::factory()->create(['name' => 'Paediatrics']);
        Consultant::factory()->count(2)->create(['speciality_id' => $speciality->id]);

        $this->actingAs($this->admin())
            ->get('/masters/specialities')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Masters/Specialities')
                ->has('rows', 1)
                ->where('rows.0.name', 'Paediatrics')
                ->where('rows.0.consultantsCount', 2));
    }

    public function test_only_masters_managers_can_touch_specialities(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/masters/specialities', ['name' => 'Dermatology'])
            ->assertForbidden();
    }

    public function test_the_admission_form_carries_specialities_and_doctor_links(): void
    {
        $speciality = Speciality::factory()->create(['name' => 'Orthopaedics']);
        Consultant::factory()->create(['name' => 'Dr. Bone', 'speciality_id' => $speciality->id]);

        $this->actingAs($this->frontDesk())
            ->get('/admissions/create')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admissions/Create')
                ->has('specialities', 1)
                ->where('specialities.0.name', 'Orthopaedics')
                ->where('consultants.0.specialityId', $speciality->id)
                ->where('consultants.0.specialityName', 'Orthopaedics'));
    }

    public function test_the_edit_form_prefills_the_doctors_speciality(): void
    {
        $speciality = Speciality::factory()->create(['name' => 'Nephrology']);
        $consultant = Consultant::factory()->create(['speciality_id' => $speciality->id]);
        $admission = Admission::factory()->create(['consultant_id' => $consultant->id]);

        $this->actingAs($this->frontDesk())
            ->get("/admissions/{$admission->id}/edit")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('admission.specialityId', $speciality->id)
                ->has('specialities', 1));
    }
}
