<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\PaymentMode;
use App\Models\Speciality;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Payment mode is mandatory on both create and edit, with no pre-selected
 * default: the form opens on the "Select payment mode" placeholder.
 */
class PaymentModeTest extends TestCase
{
    use RefreshDatabase;

    private PaymentMode $cash;

    private PaymentMode $insurance;

    private Speciality $speciality;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cash = PaymentMode::factory()->create(['code' => 'CASH', 'name' => 'Cash', 'sort_order' => 0]);
        $this->insurance = PaymentMode::factory()->create(['code' => 'INS', 'name' => 'Insurance', 'sort_order' => 1]);
        $this->speciality = Speciality::factory()->create(['name' => 'General Medicine']);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'ip_no' => 'IP01008888',
            'huid' => 'HUID-PAY-0001',
            'salutation' => 'Mr.',
            'patient_name' => 'Payment Patient',
            'gender' => 'male',
            'age' => 40,
            'mobile' => '9876543210',
            'speciality_id' => $this->speciality->id,
            'address' => '1, Main Road',
            'country' => 'India',
            'admitted_at' => now()->format('Y-m-d\TH:i'),
        ], $overrides);
    }

    public function test_the_form_lists_modes_without_preselecting_one(): void
    {
        $this->actingAs($this->frontDesk())
            ->get('/admissions/create')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('paymentModes', 2)
                ->missing('defaults.payment_mode_id'));
    }

    public function test_payment_mode_is_required_to_save_an_admission(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload())
            ->assertSessionHasErrors('payment_mode_id');

        $this->assertSame(0, Admission::query()->count());
    }

    public function test_the_chosen_mode_is_stored(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['payment_mode_id' => $this->insurance->id]))
            ->assertSessionHasNoErrors();

        $this->assertSame($this->insurance->id, Admission::query()->firstOrFail()->payment_mode_id);
    }

    public function test_cash_can_be_chosen_explicitly(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['payment_mode_id' => $this->cash->id]))
            ->assertSessionHasNoErrors();

        $this->assertSame($this->cash->id, Admission::query()->firstOrFail()->payment_mode_id);
    }

    public function test_an_unknown_mode_is_rejected(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/admissions', $this->payload(['payment_mode_id' => 9999]))
            ->assertSessionHasErrors('payment_mode_id');
    }

    public function test_editing_requires_a_payment_mode_too(): void
    {
        $admission = Admission::factory()->create([
            'payment_mode_id' => $this->cash->id,
            'admitted_at' => now(),
        ]);

        $payload = [
            'ip_no' => $admission->ip_no,
            'patient_name' => $admission->patient_name,
            'gender' => $admission->gender,
            'age' => $admission->age,
            'admitted_at' => $admission->admitted_at->format('Y-m-d\TH:i'),
        ];

        $this->actingAs($this->frontDesk())
            ->put("/admissions/{$admission->id}", $payload)
            ->assertSessionHasErrors('payment_mode_id');
    }

    public function test_the_edit_form_shows_the_stored_mode(): void
    {
        $admission = Admission::factory()->create(['payment_mode_id' => $this->insurance->id]);

        $this->actingAs($this->frontDesk())
            ->get("/admissions/{$admission->id}/edit")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('admission.paymentModeId', $this->insurance->id)
                ->has('paymentModes', 2));
    }
}
