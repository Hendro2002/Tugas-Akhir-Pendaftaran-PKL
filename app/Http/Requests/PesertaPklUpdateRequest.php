<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PesertaPklUpdateRequest extends FormRequest
{
    /**
     * Hanya admin yang login boleh memakai request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validasi seluruh field yang bisa diedit admin.
     * Foto tidak termasuk (tidak diubah di modul ini).
     */
    public function rules(): array
    {
        return [
            // Data diri
            'nik' => 'required|digits:16',
            'nis' => 'required|numeric|digits_between:1,20',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date_format:d/m/Y|before:today',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'kode_pos' => 'required|digits:5',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|max:255',

            // Data orang tua
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',

            // Data sekolah
            'asal_sekolah' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',

            // Data PKL
            // Tanggal PKL opsional saat edit. Wajib diisi terpisah saat
            // admin menekan tombol "Kirim Jadwal" (lihat DataPesertaController).
            'tanggal_mulai_pkl' => 'nullable|date_format:d/m/Y',
            'tanggal_selesai_pkl' => 'nullable|date_format:d/m/Y|after_or_equal:tanggal_mulai_pkl',
            'status_pkl' => 'required|in:belum_mulai,berlangsung,selesai',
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

            'nama_ayah.required' => 'Nama ayah wajib diisi.',

            'nama_ibu.required' => 'Nama ibu wajib diisi.',

            'asal_sekolah.required' => 'Asal sekolah wajib diisi.',

            'jurusan.required' => 'Jurusan wajib diisi.',

            'tanggal_mulai_pkl.date' => 'Format tanggal mulai PKL tidak valid.',

            'tanggal_selesai_pkl.date' => 'Format tanggal selesai PKL tidak valid.',
            'tanggal_selesai_pkl.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',

            'status_pkl.required' => 'Status PKL wajib dipilih.',
            'status_pkl.in' => 'Status PKL tidak valid.',
        ];
    }
}
