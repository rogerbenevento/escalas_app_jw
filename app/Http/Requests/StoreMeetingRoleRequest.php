<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMeetingRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slots' => ['sometimes', 'array'],
            'slots.*.name' => ['required_with:slots', 'string', 'max:255'],
            'slots.*.quantity' => ['required_with:slots', 'integer', 'min:1', 'max:255'],
            'slots.*.allowed_roles' => ['required_with:slots', 'array', 'min:1'],
            'slots.*.allowed_roles.*' => ['string', 'max:64'],
        ];
    }
}
