<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:100'],
            'section'       => ['nullable', 'string', 'max:50'],
            'academic_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'capacity'      => ['required', 'integer', 'min:1', 'max:200'],
        ];
    }
}
