<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePersonRequest extends FormRequest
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
            'role' => ['required', 'string', 'max:64'],
            'active' => ['sometimes', 'boolean'],
            'blocked_meeting_role_ids' => ['sometimes', 'array'],
            'blocked_meeting_role_ids.*' => ['integer', 'exists:meeting_roles,id'],
        ];
    }
}
