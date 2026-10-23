<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UbahUsernameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Username wajib diisi.',
            'name.min' => 'Username minimal 3 karakter.',
            'name.max' => 'Username maksimal 255 karakter.',
        ];
    }
}
