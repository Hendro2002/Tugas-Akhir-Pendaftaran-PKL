<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PendaftaranRequest extends FormRequest
{
    /**
     * Form pendaftaran bersifat publik (peserta tidak login).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi 18 field + foto.
     */
    public function rules(): array
    {
        return [
            // Data diri
            'nik' => 'required|digits:16',
            'nis' => 'required|numeric|digits_between:1,20',
            'nama' => 'required|string|max:255',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'kode_pos' => 'required|digits:5',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:tb_peserta_pkl,email',
            'password' => 'required|string|min:8|confirmed',

            // Data orang tua
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',

            // Data sekolah
            'asal_sekolah' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
        ];
    }

    /**
     * Pesan error Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit angka.',

            'nis.required' => 'NIS wajib diisi.',
            'nis.numeric' => 'NIS harus berupa angka.',
            'nis.digits_between' => 'NIS maksimal 20 digit angka.',

            'nama.required' => 'Nama lengkap wajib diisi.',

            'foto.required' => 'Foto wajib diunggah.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',

            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',

            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',

            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',

            'agama.required' => 'Agama wajib dipilih.',

            'alamat.required' => 'Alamat wajib diisi.',

            'kecamatan.required' => 'Kecamatan wajib diisi.',

            'kabupaten.required' => 'Kabupaten wajib diisi.',

            'kode_pos.required' => 'Kode pos wajib diisi.',
            'kode_pos.digits' => 'Kode pos harus 5 digit angka.',

            'telepon.required' => 'No. telepon wajib diisi.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',

            'nama_ayah.required' => 'Nama ayah wajib diisi.',

            'nama_ibu.required' => 'Nama ibu wajib diisi.',

            'asal_sekolah.required' => 'Asal sekolah wajib diisi.',

            'jurusan.required' => 'Jurusan wajib diisi.',
        ];
    }
}
