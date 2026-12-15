<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('users.manage');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:120'],
            'username' => [
                'required', 'string', 'max:60', 'alpha_dash',
                Rule::unique('users', 'username')->ignore($user),
            ],
            'employee_code' => ['nullable', 'string', 'max:30'],
            'designation' => ['nullable', 'string', 'max:60'],
            'hospital_id' => ['nullable', 'integer', 'exists:hospitals,id'],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user)],
            // Roles are editable in Users & Access, so validate against the table.
            'role' => [
                'required', 'string',
                Rule::exists('roles', 'name')->where('guard_name', 'web'),
            ],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'is_active' => ['boolean'],
        ];
    }
}
