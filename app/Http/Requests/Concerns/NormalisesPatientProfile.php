<?php

namespace App\Http\Requests\Concerns;

use App\Models\Referral;
use Illuminate\Validation\Rule;

/**
 * Shared validation and normalisation for the patient identity block that both
 * the create and edit admission forms submit.
 */
trait NormalisesPatientProfile
{
    /**
     * Strip formatting from identifiers and phone numbers before validation, so
     * "+91 98765-43210" and "9876543210" compare consistently and aadhaar is
     * stored as twelve digits.
     */
    protected function normalisePatientProfile(): void
    {
        $this->merge([
            'patient_name' => $this->upperText($this->patient_name),
            'huid' => $this->upperText($this->huid),
            'op_no' => $this->upperText($this->op_no),
            'mobile' => $this->cleanPhone($this->mobile),
            'alternate_mobile' => $this->cleanPhone($this->alternate_mobile),
            'whatsapp' => $this->cleanPhone($this->whatsapp),
            'relation_mobile' => $this->cleanPhone($this->relation_mobile),
            'aadhar' => $this->cleanDigits($this->aadhar),
            'pincode' => $this->cleanDigits($this->pincode),
            'abha_number' => $this->cleanText($this->abha_number),
            'national_id' => $this->cleanText($this->national_id),
            'email' => $this->cleanText($this->email),
            'country' => $this->cleanText($this->country) ?: null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function patientProfileRules(bool $mandatory): array
    {
        $presence = $mandatory ? 'required' : 'nullable';

        $phone = ['nullable', 'string', 'max:15', 'regex:/^\+?[0-9]{6,15}$/'];
        $phoneRequired = ['required', 'string', 'max:15', 'regex:/^\+?[0-9]{6,15}$/'];

        return [
            'huid' => [$presence, 'string', 'max:20'],
            'op_no' => ['nullable', 'string', 'max:20'],
            'salutation' => [$presence, 'string', 'max:10'],
            'mobile' => $mandatory ? $phoneRequired : $phone,
            'alternate_mobile' => $phone,
            'whatsapp' => $phone,
            'relation_mobile' => ['nullable', 'string', 'max:15'],
            'email' => ['nullable', 'email', 'max:150'],
            'aadhar' => ['nullable', 'digits:12'],
            'national_id' => ['nullable', 'string', 'max:40'],
            'abha_number' => ['nullable', 'string', 'max:20'],
            'blood_group' => ['nullable', Rule::in(config('hospital.blood_groups'))],
            'relation' => ['nullable', 'string', 'max:30'],
            'relation_name' => ['nullable', 'string', 'max:120'],
            'religion' => ['nullable', 'string', 'max:40'],
            'occupation' => ['nullable', 'string', 'max:60'],
            'patient_tag' => ['nullable', 'string', 'max:40'],
            'nationality' => ['nullable', 'string', 'max:60'],
            'dob' => ['nullable', 'date', 'before:today'],
            'marital_status' => ['nullable', 'string', 'max:20'],
            'address' => [$presence, 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:60'],
            'state' => ['nullable', 'string', 'max:60'],
            'pincode' => ['nullable', 'digits:6'],
            'country' => [$presence, 'string', 'max:60'],
            'is_vip' => ['boolean'],
            'is_mlc' => ['boolean'],
            'is_expats' => ['boolean'],
            'is_specially_abled' => ['boolean'],
            'is_newborn' => ['boolean'],
            'receive_sms' => ['boolean'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function referralRules(): array
    {
        return [
            'referrals' => ['nullable', 'array', 'max:20'],
            'referrals.*.type' => ['required', Rule::in(Referral::TYPES)],
            'referrals.*.consultant_id' => ['nullable', 'integer', 'exists:consultants,id'],
            'referrals.*.marketing_person_id' => ['nullable', 'integer', 'exists:marketing_people,id'],
            'referrals.*.staff_employee_code' => ['nullable', 'string', 'max:40'],
            'referrals.*.staff_name' => ['nullable', 'string', 'max:120'],
            'referrals.*.ambulance_name' => ['nullable', 'string', 'max:120'],
            'referrals.*.ambulance_mobile' => ['nullable', 'string', 'max:15'],
            'referrals.*.outside_doctor_name' => ['nullable', 'string', 'max:120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function referralMessages(): array
    {
        return [
            'referrals.*.type.required' => 'Choose the referral type.',
            'referrals.*.type.in' => 'Choose a valid referral type.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function patientProfileMessages(): array
    {
        return [
            'mobile.required' => 'A mobile number is required for the patient.',
            'mobile.regex' => 'Enter a mobile number with 6 to 15 digits; spaces and dashes are removed automatically.',
            'alternate_mobile.regex' => 'Enter 6 to 15 digits for the alternate number.',
            'whatsapp.regex' => 'Enter 6 to 15 digits for the WhatsApp number.',
            'aadhar.digits' => 'Aadhaar must be exactly 12 digits.',
            'pincode.digits' => 'PIN code must be exactly 6 digits.',
            'dob.before' => 'Date of birth must be in the past.',
        ];
    }

    private function cleanText(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim(preg_replace('/\s+/', ' ', $value) ?? '');

        return $value === '' ? null : $value;
    }

    /**
     * Names, HUIDs and OP/IP numbers are always stored in upper case.
     */
    private function upperText(mixed $value): ?string
    {
        $clean = $this->cleanText($value);

        return $clean === null ? null : mb_strtoupper($clean);
    }

    private function cleanPhone(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $cleaned = preg_replace('/[^0-9+]/', '', $value) ?? '';
        $hasPlus = str_starts_with($cleaned, '+');
        $number = ltrim($cleaned, '+');

        if ($number === '') {
            return null;
        }

        return $hasPlus ? '+'.$number : $number;
    }

    private function cleanDigits(mixed $value): ?string
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', (string) $value) ?? '';

        return $digits === '' ? null : $digits;
    }
}
