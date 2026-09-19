<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class UbahPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:8|max:255|different:password_lama',
            'konfirmasi_password' => 'required|string|same:password_baru',
        ];
    }

    public function messages(): array
    {
        return [
            'password_lama.required' => 'Password lama wajib diisi.',

            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.max' => 'Password baru maksimal 255 karakter.',
            'password_baru.different' => 'Password baru tidak boleh sama dengan password lama.',

            'konfirmasi_password.required' => 'Konfirmasi password wajib diisi.',
            'konfirmasi_password.same' => 'Konfirmasi password tidak cocok dengan password baru.',
        ];
    }

    /**
     * Cek password lama admin sebelum validasi field lain.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->has('password_lama')) {
                return;
            }

            if (! Hash::check($this->password_lama, auth()->user()->password)) {
                $validator->errors()->add('password_lama', 'Password lama tidak sesuai.');
            }
        });
    }
}
