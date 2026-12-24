<?php

namespace Tests\Unit;

use App\Models\SertifikatPkl;
use App\Http\Requests\SertifikatRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class SertifikatReadinessTest extends TestCase
{
    public function test_print_readiness_requires_complete_subject_and_score_pairs(): void
    {
        $certificate = new SertifikatPkl(['mata_pelajaran1' => 'Pemrograman', 'hasil1' => '90']);
        self::assertTrue($certificate->siap_cetak);

        $certificate->mata_pelajaran2 = 'Jaringan';
        self::assertFalse($certificate->siap_cetak);

        $certificate->hasil2 = '85';
        self::assertTrue($certificate->siap_cetak);
    }

    public function test_certificate_can_be_created_before_instructor_fills_subjects_and_scores(): void
    {
        $data = [
            'nomor_sertifikat' => 'SERT-001', 'nama' => 'Peserta Uji', 'tempat_lahir' => 'Kudus',
            'tanggal_lahir' => '2005-01-01', 'nis' => 'NIS-001', 'asal_sekolah' => 'Sekolah Uji',
            'email' => 'peserta@example.test', 'telepon' => '081234567890',
            'tanggal_mulai_pkl' => '2026-01-01', 'tanggal_selesai_pkl' => '2026-01-31',
            'tanggal_terbit' => '2026-02-01',
        ];
        $rules = (new SertifikatRequest())->rules();

        self::assertTrue(Validator::make($data, $rules)->passes());
        self::assertFalse(Validator::make($data + ['mata_pelajaran1' => 'Pemrograman'], $rules)->passes());
    }
}
