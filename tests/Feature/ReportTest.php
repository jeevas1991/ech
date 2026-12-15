<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\Consultant;
use App\Models\Patient;
use App\Models\PaymentMode;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_discharge_report_shows_time_taken_for_each_clearance(): void
    {
        $base = now()->startOfMinute();

        Admission::factory()->discharged()->create([
            'initiated_at' => $base->copy()->subHours(6),
            'summary_completed_at' => $base->copy()->subHours(4)->subMinutes(30),
            'accounts_cleared_at' => $base->copy()->subHours(3),
            'pharmacy_cleared_at' => $base->copy()->subHours(2)->subMinutes(45),
            'discharged_at' => $base->copy()->subHours(2),
        ]);

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('rows.0.summaryTaken', '1h 30m')
                ->where('rows.0.accountsTaken', '3h 00m')
                ->where('rows.0.pharmacyTaken', '3h 15m'));
    }

    public function test_short_clearances_are_shown_in_minutes(): void
    {
        $base = now()->startOfMinute();

        Admission::factory()->discharged()->create([
            'initiated_at' => $base->copy()->subMinutes(45),
            'summary_completed_at' => $base->copy()->subMinutes(20),
            'accounts_cleared_at' => null,
            'pharmacy_cleared_at' => null,
            'discharged_at' => $base->copy(),
        ]);

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges')
            ->assertInertia(fn (Assert $page) => $page
                ->where('rows.0.summaryTaken', '0h 25m')
                ->where('rows.0.accountsTaken', null)
                ->where('rows.0.pharmacyTaken', null));
    }

    public function test_long_clearances_show_days_hours_and_minutes(): void
    {
        $base = now()->startOfMinute();

        Admission::factory()->discharged()->create([
            'initiated_at' => $base->copy()->subDays(2)->subHours(3)->subMinutes(15),
            'summary_completed_at' => $base->copy()->subDays(1)->subHours(2),
            'accounts_cleared_at' => $base->copy()->subHours(5)->subMinutes(30),
            'pharmacy_cleared_at' => $base->copy()->subHours(1),
            'discharged_at' => $base->copy(),
        ]);

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges?from='.now()->subDays(6)->toDateString().'&to='.now()->toDateString())
            ->assertInertia(fn (Assert $page) => $page
                ->where('rows.0.summaryTaken', '1d 1h 15m')
                ->where('rows.0.accountsTaken', '1d 21h 45m')
                ->where('rows.0.pharmacyTaken', '2d 2h 15m')
                ->where('rows.0.turnaround', '2d 3h 15m'));
    }

    public function test_the_admission_report_filters_by_day(): void
    {
        Admission::factory()->create([
            'patient_name' => 'TODAY PATIENT',
            'admitted_at' => now(),
        ]);
        Admission::factory()->create([
            'patient_name' => 'OLD PATIENT',
            'admitted_at' => now()->subDays(3),
        ]);

        $today = now()->toDateString();
        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?from={$today}&to={$today}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Reports/Admissions')
                ->has('rows', 1)
                ->where('rows.0.name', 'TODAY PATIENT'));
    }

    public function test_the_admission_report_defaults_to_the_last_seven_days(): void
    {
        Admission::factory()->create(['patient_name' => 'TODAY PATIENT', 'admitted_at' => now()]);
        Admission::factory()->create(['patient_name' => 'OLD PATIENT', 'admitted_at' => now()->subDays(5)]);
        Admission::factory()->create(['patient_name' => 'ANCIENT PATIENT', 'admitted_at' => now()->subDays(30)]);

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/admissions')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('rows', 2)
                ->where('filters.from', now()->subDays(6)->toDateString())
                ->where('filters.to', now()->toDateString())
                ->where('sort', 'admitted')
                ->where('direction', 'desc'));
    }

    public function test_an_ip_search_filters_within_the_admission_range(): void
    {
        Admission::factory()->create(['ip_no' => 'IPOLD0001', 'patient_name' => 'OLD CASE', 'admitted_at' => now()->subDays(30)]);
        Admission::factory()->create(['ip_no' => 'IPNEW0002', 'patient_name' => 'NEW CASE', 'admitted_at' => now()]);

        $from = now()->subDays(40)->toDateString();
        $to = now()->toDateString();

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?from={$from}&to={$to}&ip=IPOLD")
            ->assertInertia(fn (Assert $page) => $page
                ->has('rows', 1)
                ->where('rows.0.name', 'OLD CASE'));
    }

    public function test_the_admission_report_filters_by_ip_and_patient(): void
    {
        Admission::factory()->create(['ip_no' => 'IP01001111', 'patient_name' => 'ALPHA', 'admitted_at' => now()]);
        Admission::factory()->create(['ip_no' => 'IP01002222', 'patient_name' => 'BETA', 'admitted_at' => now()]);

        $range = 'from='.now()->subDays(2)->toDateString().'&to='.now()->toDateString();

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?{$range}&ip=IP01001111")
            ->assertInertia(fn (Assert $page) => $page->has('rows', 1)->where('rows.0.name', 'ALPHA'));

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?{$range}&name=Beta")
            ->assertInertia(fn (Assert $page) => $page->has('rows', 1)->where('rows.0.name', 'BETA'));
    }

    public function test_the_admission_report_respects_the_date_range(): void
    {
        Admission::factory()->create(['patient_name' => 'INSIDE', 'admitted_at' => now()->subDays(2)]);
        Admission::factory()->create(['patient_name' => 'OUTSIDE', 'admitted_at' => now()->subDays(10)]);

        $from = now()->subDays(3)->toDateString();
        $to = now()->subDay()->toDateString();

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?from={$from}&to={$to}")
            ->assertInertia(fn (Assert $page) => $page
                ->has('rows', 1)
                ->where('rows.0.name', 'INSIDE')
                ->where('filters.from', $from)
                ->where('filters.to', $to));
    }

    public function test_both_admission_report_dates_are_required(): void
    {
        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/admissions?from='.now()->subDays(2)->toDateString())
            ->assertSessionHasErrors('to');

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/admissions?to='.now()->toDateString())
            ->assertSessionHasErrors('from');
    }

    public function test_the_admission_report_range_cannot_exceed_ninety_two_days(): void
    {
        $from = now()->subDays(100)->toDateString();
        $to = now()->toDateString();

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?from={$from}&to={$to}")
            ->assertSessionHasErrors('to');
    }

    public function test_the_admission_report_filters_by_bed_consultant_and_payment(): void
    {
        $bed = Bed::factory()->create(['code' => 'W9']);
        $consultant = Consultant::factory()->create(['name' => 'Dr. Report']);
        $payment = PaymentMode::factory()->create(['code' => 'CRD']);

        Admission::factory()->forBed($bed)->create([
            'patient_name' => 'MATCHING CASE',
            'consultant_id' => $consultant->id,
            'payment_mode_id' => $payment->id,
            'admitted_at' => now(),
        ]);
        Admission::factory()->create(['patient_name' => 'OTHER CASE', 'admitted_at' => now()]);

        $today = now()->toDateString();
        $range = "from={$today}&to={$today}";

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?{$range}&bed_id={$bed->id}")
            ->assertInertia(fn (Assert $page) => $page->has('rows', 1)->where('rows.0.name', 'MATCHING CASE'));

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?{$range}&consultant_id={$consultant->id}")
            ->assertInertia(fn (Assert $page) => $page->has('rows', 1));

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?{$range}&payment_mode_id={$payment->id}")
            ->assertInertia(fn (Assert $page) => $page->has('rows', 1));
    }

    public function test_admission_report_columns_can_be_sorted(): void
    {
        Admission::factory()->create(['patient_name' => 'ZULU CASE', 'admitted_at' => now()->subDay()]);
        Admission::factory()->create(['patient_name' => 'ALPHA CASE', 'admitted_at' => now()]);

        $today = now()->toDateString();
        $range = "from={$today}&to={$today}";

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?{$range}&sort=patient&direction=asc")
            ->assertInertia(fn (Assert $page) => $page
                ->where('sort', 'patient')
                ->where('rows.0.name', 'ALPHA CASE'));

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/admissions?sort=drop&direction=asc')
            ->assertInertia(fn (Assert $page) => $page->where('sort', 'admitted'));
    }

    public function test_the_admissions_pdf_downloads_with_the_filtered_rows(): void
    {
        Admission::factory()->create(['patient_name' => 'PDF PATIENT', 'admitted_at' => now()]);

        $today = now()->toDateString();
        $response = $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions/pdf?from={$today}&to={$today}");

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment;', (string) $response->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_the_discharge_report_lists_only_discharged_patients(): void
    {
        Admission::factory()->discharged()->create(['patient_name' => 'GONE HOME']);
        Admission::factory()->create(['patient_name' => 'Still Here']);

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Reports/Discharges')
                ->has('rows', 1)
                ->where('rows.0.name', 'GONE HOME')
                ->where('summary.count', 1));
    }

    public function test_discharge_filters_narrow_the_result(): void
    {
        Admission::factory()->discharged()->create(['patient_name' => 'ALPHA', 'ip_no' => 'IP00000001']);
        Admission::factory()->discharged()->create(['patient_name' => 'BETA', 'ip_no' => 'IP00000002']);

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges?name=Alpha')
            ->assertInertia(fn (Assert $page) => $page
                ->has('rows', 1)
                ->where('rows.0.name', 'ALPHA'));
    }

    public function test_the_admissions_csv_export_streams_a_file(): void
    {
        Admission::factory()->create(['admitted_at' => now()]);

        $today = now()->toDateString();

        $response = $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions/export?from={$today}&to={$today}");

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('IP No', $response->streamedContent());
    }

    public function test_reports_require_the_view_permission(): void
    {
        $this->actingAs($this->userWithRole(Roles::Tv))
            ->get('/reports/admissions')
            ->assertForbidden();
    }

    public function test_bed_labels_appear_on_the_admission_report(): void
    {
        $bed = Bed::factory()->create(['code' => 'W7']);
        Admission::factory()->forBed($bed)->create(['admitted_at' => now()]);

        $today = now()->toDateString();

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/admissions?from={$today}&to={$today}")
            ->assertInertia(fn (Assert $page) => $page->where('rows.0.bed', 'W7'));
    }

    public function test_the_discharge_report_defaults_to_the_last_seven_days(): void
    {
        Admission::factory()->discharged()->create(['patient_name' => 'RECENT DISCHARGE']);
        Admission::factory()->discharged()->create([
            'patient_name' => 'ANCIENT DISCHARGE',
            'discharged_at' => now()->subDays(30),
        ]);

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('rows', 1)
                ->where('rows.0.name', 'RECENT DISCHARGE')
                ->where('filters.from', now()->subDays(6)->toDateString())
                ->where('filters.to', now()->toDateString()));
    }

    public function test_both_discharge_dates_are_required(): void
    {
        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges?from='.now()->subDays(2)->toDateString())
            ->assertSessionHasErrors('to');

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges?to='.now()->toDateString())
            ->assertSessionHasErrors('from');
    }

    public function test_the_discharge_range_cannot_exceed_ninety_three_days(): void
    {
        $from = now()->subDays(100)->toDateString();
        $to = now()->toDateString();

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/discharges?from={$from}&to={$to}")
            ->assertSessionHasErrors('to');
    }

    public function test_the_discharge_range_must_be_ordered(): void
    {
        $from = now()->toDateString();
        $to = now()->subDays(3)->toDateString();

        $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get("/reports/discharges?from={$from}&to={$to}")
            ->assertSessionHasErrors('to');
    }

    public function test_the_discharges_pdf_downloads(): void
    {
        Admission::factory()->discharged()->create(['patient_name' => 'PDF DISCHARGE']);

        $response = $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges/pdf');

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_the_discharges_csv_respects_filters(): void
    {
        Admission::factory()->discharged()->create(['patient_name' => 'ALPHA GONE', 'ip_no' => 'IP01000001']);
        Admission::factory()->discharged()->create(['patient_name' => 'BETA GONE', 'ip_no' => 'IP01000002']);

        $response = $this->actingAs($this->userWithRole(Roles::Viewer))
            ->get('/reports/discharges/export?name=Alpha');

        $response->assertOk();
        $content = $response->streamedContent();
        $this->assertStringContainsString('ALPHA GONE', $content);
        $this->assertStringNotContainsString('BETA GONE', $content);
        $this->assertStringContainsString('Summary taken', $content);
    }

    public function test_the_admission_report_search_matches_ip_mrn_name_and_mobile(): void
    {
        $patient = Patient::factory()->create([
            'name' => 'REPORT SEARCH',
            'mrn' => 'MRN-RSEARCH-1',
            'mobile' => '9000012345',
        ]);
        Admission::factory()->forPatient($patient)->create(['ip_no' => 'IPRSEARCH01', 'admitted_at' => now()]);

        $today = now()->toDateString();
        $range = "from={$today}&to={$today}";

        foreach (['IPRSEARCH01', 'MRN-RSEARCH-1', 'Report Search', '9000012345'] as $term) {
            $this->actingAs($this->userWithRole(Roles::Viewer))
                ->get('/reports/admissions?'.$range.'&search='.urlencode($term))
                ->assertInertia(fn (Assert $page) => $page
                    ->has('rows', 1)
                    ->where('rows.0.name', 'REPORT SEARCH')
                    ->where('filters.search', $term));
        }
    }

    public function test_the_discharge_report_search_matches_ip_mrn_name_and_mobile(): void
    {
        $patient = Patient::factory()->create([
            'name' => 'DISCHARGE SEARCH',
            'mrn' => 'MRN-DSEARCH-1',
            'mobile' => '9000067890',
        ]);
        Admission::factory()->forPatient($patient)->discharged()->create(['ip_no' => 'IPDSEARCH01']);

        foreach (['IPDSEARCH01', 'MRN-DSEARCH-1', 'Discharge Search', '9000067890'] as $term) {
            $this->actingAs($this->userWithRole(Roles::Viewer))
                ->get('/reports/discharges?search='.urlencode($term))
                ->assertInertia(fn (Assert $page) => $page
                    ->has('rows', 1)
                    ->where('rows.0.name', 'DISCHARGE SEARCH')
                    ->where('filters.search', $term));
        }
    }
}
