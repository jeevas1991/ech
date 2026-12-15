<?php

namespace Database\Factories;

use App\Enums\AdmissionStatus;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Admission>
 */
class AdmissionFactory extends Factory
{
    protected $model = Admission::class;

    public function definition(): array
    {
        return [
            'ip_no' => 'IP'.fake()->unique()->numerify('########'),
            'patient_name' => fake()->name(),
            'gender' => fake()->randomElement(['male', 'female']),
            'age' => fake()->numberBetween(1, 95),
            'diagnosis' => fake()->sentence(3),
            'admitted_at' => now()->subHours(fake()->numberBetween(1, 72)),
            'status' => AdmissionStatus::InAdmission,
            'bed_id' => null,
        ];
    }

    public function forBed(Bed $bed): static
    {
        return $this->state(fn (): array => ['bed_id' => $bed->id]);
    }

    /**
     * Link the admission to an existing patient without overwriting their
     * demographics with random factory values.
     */
    public function forPatient(Patient $patient): static
    {
        return $this->state(fn (): array => [
            'patient_id' => $patient->id,
            'patient_name' => $patient->name,
            'huid' => $patient->huid,
            'salutation' => $patient->salutation,
            'gender' => $patient->gender,
            'age' => $patient->age,
            'mobile' => $patient->mobile,
            'address' => $patient->address,
            'country' => $patient->country,
        ]);
    }

    public function dischargeInitiated(): static
    {
        return $this->state(fn (): array => [
            'status' => AdmissionStatus::DischargeInitiated,
            'initiated_at' => now()->subHours(2),
        ]);
    }

    public function discharged(): static
    {
        return $this->state(fn (): array => [
            'status' => AdmissionStatus::Discharged,
            'initiated_at' => now()->subHours(6),
            'summary_committed_at' => now()->subHours(5),
            'summary_completed_at' => now()->subHours(4),
            'accounts_cleared_at' => now()->subHours(3),
            'pharmacy_cleared_at' => now()->subHours(3),
            'discharged_at' => now()->subHours(2),
        ]);
    }
}
