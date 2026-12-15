<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangeBedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('rooms.change');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'bed_id' => ['required', 'integer', 'exists:beds,id'],
        ];
    }
}
