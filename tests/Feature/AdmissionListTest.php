<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\Consultant;
use App\Models\PaymentMode;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdmissionListTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_list_is_paginated_newest_first(): void
    {
        Admission::factory()->count(30)->create(['admitted_at' => now()->subDay()]);
        Admission::factory()->create(['patient_name' => 'NEWEST PATIENT', 'admitted_at' => now()]);

        $this->actingAs($this->frontDesk())
            ->get('/admissions/list')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admissions/List')
                ->has('admissions.data', 25)
                ->where('admissions.total', 31)
                ->where('admissions.data.0.name', 'NEWEST PATIENT')
                ->has('statuses', 3));
    }

    public function test_search_matches_ip_name_mobile_and_huid(): void
    {
        Admission::factory()->create([
            'ip_no' => 'IP01007777',
            'patient_name' => 'ALPHA KUMAR',
            'mobile' => '9876500001',
            'huid' => 'HUID-ALPHA',
        ]);
        Admission::factory()->create([
            'ip_no' => 'IP01008888',
            'patient_name' => 'BETA RAJ',
            'mobile' => '9876500002',
            'huid' => 'HUID-BETA',
        ]);

        foreach (['IP01007777', 'ALPHA', '9876500002', 'HUID-ALPHA'] as $term) {
            $this->actingAs($this->frontDesk())
                ->get('/admissions/list?search='.urlencode($term))
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page->has('admissions.data', 1));
        }
    }

    public function test_the_status_filter_narrows_the_list(): void
    {
        Admission::factory()->count(2)->create();
        Admission::factory()->discharged()->create(['patient_name' => 'GONE HOME']);

        $this->actingAs($this->frontDesk())
            ->get('/admissions/list?status=discharged')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('admissions.data', 1)
                ->where('admissions.data.0.name', 'GONE HOME'));
    }

    public function test_the_default_order_is_latest_admission_first(): void
    {
        Admission::factory()->discharged()->create(['patient_name' => 'LATEST DISCHARGE', 'admitted_at' => now()]);
        Admission::factory()->create(['patient_name' => 'OLDER ACTIVE', 'admitted_at' => now()->subDay()]);

        $this->actingAs($this->frontDesk())
            ->get('/admissions/list')
            ->assertInertia(fn (Assert $page) => $page
                ->where('admissions.data.0.name', 'LATEST DISCHARGE')
                ->where('sort', 'admitted')
                ->where('direction', 'desc'));
    }

    public function test_the_admission_date_range_filter_narrows_the_list(): void
    {
        Admission::factory()->create(['patient_name' => 'INSIDE RANGE', 'admitted_at' => now()->subDays(2)]);
        Admission::factory()->create(['patient_name' => 'TOO OLD', 'admitted_at' => now()->subDays(20)]);
        Admission::factory()->create(['patient_name' => 'TOO NEW', 'admitted_at' => now()]);

        $from = now()->subDays(4)->toDateString();
        $to = now()->subDay()->toDateString();

        $this->actingAs($this->frontDesk())
            ->get("/admissions/list?from={$from}&to={$to}")
            ->assertInertia(fn (Assert $page) => $page
                ->has('admissions.data', 1)
                ->where('admissions.data.0.name', 'INSIDE RANGE'));
    }

    public function test_the_list_defaults_to_the_last_seven_admission_days(): void
    {
        Admission::factory()->create(['patient_name' => 'RECENT ADMISSION', 'admitted_at' => now()->subDay()]);
        Admission::factory()->create(['patient_name' => 'ANCIENT ADMISSION', 'admitted_at' => now()->subDays(30)]);

        $this->actingAs($this->frontDesk())
            ->get('/admissions/list')
            ->assertInertia(fn (Assert $page) => $page
                ->has('admissions.data', 1)
                ->where('admissions.data.0.name', 'RECENT ADMISSION')
                ->where('filters.from', now()->subDays(6)->toDateString())
                ->where('filters.to', now()->toDateString()));
    }

    public function test_both_admission_dates_are_required(): void
    {
        $this->actingAs($this->frontDesk())
            ->get('/admissions/list?from='.now()->subDays(2)->toDateString())
            ->assertSessionHasErrors('to');

        $this->actingAs($this->frontDesk())
            ->get('/admissions/list?to='.now()->toDateString())
            ->assertSessionHasErrors('from');
    }

    public function test_the_admission_range_cannot_exceed_ninety_two_days(): void
    {
        $from = now()->subDays(100)->toDateString();
        $to = now()->toDateString();

        $this->actingAs($this->frontDesk())
            ->get("/admissions/list?from={$from}&to={$to}")
            ->assertSessionHasErrors('to');
    }

    public function test_the_admission_range_must_be_ordered(): void
    {
        $from = now()->toDateString();
        $to = now()->subDays(3)->toDateString();

        $this->actingAs($this->frontDesk())
            ->get("/admissions/list?from={$from}&to={$to}")
            ->assertSessionHasErrors('to');
    }

    public function test_the_list_filters_by_bed_consultant_and_payment(): void
    {
        $bed = Bed::factory()->create(['code' => 'E5']);
        $consultant = Consultant::factory()->create(['name' => 'Dr. Filter']);
        $payment = PaymentMode::factory()->create(['code' => 'INS']);

        Admission::factory()->forBed($bed)->create([
            'patient_name' => 'MATCHING PATIENT',
            'consultant_id' => $consultant->id,
            'payment_mode_id' => $payment->id,
        ]);
        Admission::factory()->create(['patient_name' => 'OTHER PATIENT']);

        $this->actingAs($this->frontDesk())
            ->get("/admissions/list?bed_id={$bed->id}")
            ->assertInertia(fn (Assert $page) => $page
                ->has('admissions.data', 1)
                ->where('admissions.data.0.name', 'MATCHING PATIENT'));

        $this->actingAs($this->frontDesk())
            ->get("/admissions/list?consultant_id={$consultant->id}")
            ->assertInertia(fn (Assert $page) => $page->has('admissions.data', 1));

        $this->actingAs($this->frontDesk())
            ->get("/admissions/list?payment_mode_id={$payment->id}")
            ->assertInertia(fn (Assert $page) => $page->has('admissions.data', 1));
    }

    public function test_columns_can_be_sorted(): void
    {
        Admission::factory()->create(['patient_name' => 'ZULU PATIENT', 'ip_no' => 'IP00000002', 'admitted_at' => now()->subDay()]);
        Admission::factory()->create(['patient_name' => 'ALPHA PATIENT', 'ip_no' => 'IP00000001', 'admitted_at' => now()]);

        $this->actingAs($this->frontDesk())
            ->get('/admissions/list?sort=patient&direction=asc')
            ->assertInertia(fn (Assert $page) => $page
                ->where('sort', 'patient')
                ->where('direction', 'asc')
                ->where('admissions.data.0.name', 'ALPHA PATIENT'));

        $this->actingAs($this->frontDesk())
            ->get('/admissions/list?sort=ip&direction=desc')
            ->assertInertia(fn (Assert $page) => $page
                ->where('admissions.data.0.ipNo', 'IP00000002'));
    }

    public function test_an_unknown_sort_column_falls_back_to_the_default(): void
    {
        Admission::factory()->create(['patient_name' => 'DEFAULT ORDER', 'admitted_at' => now()]);

        $this->actingAs($this->frontDesk())
            ->get('/admissions/list?sort=drop&direction=asc')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('sort', 'admitted')
                ->where('admissions.data.0.name', 'DEFAULT ORDER'));
    }

    public function test_roles_without_admission_access_cannot_open_the_list(): void
    {
        $this->actingAs($this->userWithRole(Roles::Tv))
            ->get('/admissions/list')
            ->assertForbidden();
    }
}
