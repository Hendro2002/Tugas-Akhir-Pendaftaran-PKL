<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SertifikatRequest extends FormRequest
{
    /**
     * Hanya admin (sudah login) yang boleh mengelola sertifikat.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validasi data sertifikat.
     *
     * Field hasil sengaja divalidasi "numeric" (bukan integer) supaya
     * tetap bisa menampung nilai dalam bentuk string di database,
     * tapi isinya dipastikan angka.
     */
    public function rules(): array
    {
        return [
            'nomor_sertifikat' => 'required|string|max:100',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nis' => 'required|string|max:50',
            'asal_sekolah' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'tanggal_mulai_pkl' => 'required|date',
            'tanggal_selesai_pkl' => 'required|date|after_or_equal:tanggal_mulai_pkl',
            'tanggal_terbit' => 'required|date',

            // Nilai diisi instruktur setelah sertifikat dibuat; setiap pasangan harus lengkap.
            'mata_pelajaran1' => 'nullable|required_with:hasil1|string|max:100',
            'hasil1' => 'nullable|required_with:mata_pelajaran1|numeric',
            'mata_pelajaran2' => 'nullable|required_with:hasil2|string|max:100',
            'hasil2' => 'nullable|required_with:mata_pelajaran2|numeric',
            'mata_pelajaran3' => 'nullable|required_with:hasil3|string|max:100',
            'hasil3' => 'nullable|required_with:mata_pelajaran3|numeric',
            'mata_pelajaran4' => 'nullable|required_with:hasil4|string|max:100',
            'hasil4' => 'nullable|required_with:mata_pelajaran4|numeric',
            'mata_pelajaran5' => 'nullable|required_with:hasil5|string|max:100',
            'hasil5' => 'nullable|required_with:mata_pelajaran5|numeric',
        ];
    }

    /**
     * Pesan error Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nomor_sertifikat.required' => 'Nomor sertifikat wajib diisi.',
            'nomor_sertifikat.max' => 'Nomor sertifikat maksimal 100 karakter.',

            'nama.required' => 'Nama wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'nis.required' => 'NIS wajib diisi.',
            'asal_sekolah.required' => 'Asal sekolah wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'telepon.required' => 'No. telepon wajib diisi.',

            'tanggal_mulai_pkl.required' => 'Tanggal mulai PKL wajib diisi.',
            'tanggal_selesai_pkl.required' => 'Tanggal selesai PKL wajib diisi.',
            'tanggal_selesai_pkl.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'tanggal_terbit.required' => 'Tanggal terbit wajib diisi.',
            'tanggal_terbit.date' => 'Format tanggal terbit tidak valid.',

            'mata_pelajaran1.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'hasil1.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'mata_pelajaran2.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'hasil2.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'mata_pelajaran3.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'hasil3.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'mata_pelajaran4.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'hasil4.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'mata_pelajaran5.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'hasil5.required_with' => 'Isi mata pelajaran dan nilai secara berpasangan.',
            'hasil1.numeric' => 'Nilai harus berupa angka.',
            'hasil2.numeric' => 'Nilai harus berupa angka.',
            'hasil3.numeric' => 'Nilai harus berupa angka.',
            'hasil4.numeric' => 'Nilai harus berupa angka.',
            'hasil5.numeric' => 'Nilai harus berupa angka.',
        ];
    }
}
