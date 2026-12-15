<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\NormalisesPatientProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Editing stays lenient for the new identity fields: the 87 imported legacy
 * admissions have no HUID or mobile, and they must remain editable (e.g. to
 * correct a bed or a diagnosis) without being blocked by data completion.
 */
class UpdateAdmissionRequest extends FormRequest
{
    use NormalisesPatientProfile;

    public function authorize(): bool
    {
        return $this->user()->can('admissions.update');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge([
            'ip_no' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9\/\-]+$/'],
            'patient_name' => ['required', 'string', 'max:120'],
            'gender' => ['required', 'in:male,female,other'],
            'age' => ['nullable', 'integer', 'min:0', 'max:130', 'required_without:dob'],
            'consultant_id' => ['nullable', 'integer', 'exists:consultants,id'],
            'speciality_id' => ['required', 'integer', 'exists:specialities,id'],
            'payment_mode_id' => ['required', 'integer', 'exists:payment_modes,id'],
            'diagnosis' => ['nullable', 'string', 'max:500'],
            'bed_id' => ['nullable', 'integer', 'exists:beds,id'],
            'admitted_at' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:500'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'patient_type_id' => ['nullable', 'integer', 'exists:patient_types,id'],
            'price_list_id' => ['nullable', 'integer', 'exists:price_lists,id'],
            'case_type_id' => ['nullable', 'integer', 'exists:case_types,id'],
            'source_of_admission_id' => ['nullable', 'integer', 'exists:admission_sources,id'],
            'referral_source_id' => ['nullable', 'integer', 'exists:referral_sources,id'],
            'referral_source_name' => ['nullable', 'string', 'max:150'],
            'referral_doctor_id' => ['nullable', 'integer', 'exists:consultants,id'],
            'secondary_doctor_id' => ['nullable', 'integer', 'exists:consultants,id'],
            'patient_status_id' => ['nullable', 'integer', 'exists:patient_statuses,id'],
            'estimated_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'admission_type' => ['nullable', 'string', 'max:30'],
            'day_care' => ['boolean'],
            'bed_type_id' => ['nullable', 'integer', 'exists:bed_types,id'],
            'billable_bed_type_id' => ['nullable', 'integer', 'exists:bed_types,id'],
            'expected_discharge_date' => ['nullable', 'date', 'after_or_equal:admitted_at'],
            'estimated_remarks' => ['nullable', 'string', 'max:1000'],
            'pharmacy_pay_type_id' => ['nullable', 'integer', 'exists:pharmacy_pay_types,id'],
        ], $this->patientProfileRules(mandatory: true), $this->referralRules(), [
            'huid' => [
                'required', 'string', 'max:20',
                Rule::unique('patients', 'mrn')->ignore($this->route('admission')?->patient_id),
            ],
            'dob' => [Rule::requiredIf(fn (): bool => blank($this->input('age'))), 'nullable', 'date', 'before:today'],
            'marital_status' => ['nullable', Rule::in(config('hospital.marital_statuses'))],
            'country' => ['required', 'string', 'max:60', Rule::in(config('hospital.countries'))],
            'salutation' => ['required', 'string', Rule::in(config('hospital.salutations'))],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge([
            'ip_no.regex' => 'IP number may only contain letters, digits, hyphens and slashes.',
            'huid.unique' => 'This UHID / MRN is already registered against another admission.',
        ], $this->patientProfileMessages(), $this->referralMessages());
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'ip_no' => is_string($this->ip_no) ? strtoupper(trim($this->ip_no)) : $this->ip_no,
        ]);

        $this->normalisePatientProfile();
    }
}
