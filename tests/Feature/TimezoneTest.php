<?php

namespace Tests\Feature;

use App\Models\Admission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimezoneTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_runs_on_indian_standard_time(): void
    {
        $this->assertSame('Asia/Kolkata', config('app.timezone'));
        $this->assertSame('Asia/Kolkata', now()->getTimezone()->getName());
    }

    public function test_the_database_connection_is_pinned_to_indian_time(): void
    {
        $this->assertSame('+05:30', config('database.connections.mysql.timezone'));
    }

    public function test_timestamps_round_trip_without_a_timezone_shift(): void
    {
        $admission = Admission::factory()->create();

        // A mismatched PHP/MySQL timezone would move this by 5h30m.
        $this->assertLessThanOrEqual(2, abs($admission->fresh()->created_at->diffInMinutes(now())));
    }
}
