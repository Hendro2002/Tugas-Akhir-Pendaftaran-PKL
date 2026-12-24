<?php

namespace Tests\Feature;

use App\Models\PesertaPkl;
use App\Models\SertifikatPkl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class PesertaSelfServiceTest extends TestCase
{
    use RefreshDatabase;

    private function peserta(array $overrides = []): PesertaPkl
    {
        return PesertaPkl::create(array_merge([
            'nik' => '1234567890123456',
            'nis' => 'NIS-001',
            'nama' => 'Peserta Uji',
            'foto' => 'foto.jpg',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Kudus',
            'tanggal_lahir' => '2005-01-01',
            'agama' => 'Islam',
            'alamat' => 'Alamat uji',
            'kecamatan' => 'Kecamatan',
            'kabupaten' => 'Kabupaten',
            'kode_pos' => '59300',
            'telepon' => '081234567890',
            'email' => 'peserta@example.test',
            'password' => Hash::make('secret123'),
            'nama_ayah' => 'Ayah',
            'nama_ibu' => 'Ibu',
            'asal_sekolah' => 'Sekolah Uji',
            'jurusan' => 'RPL',
            'status_pendaftaran' => 'diterima',
        ], $overrides));
    }

    public function test_logbook_time_is_assigned_by_server(): void
    {
        $peserta = $this->peserta();
        $this->actingAs($peserta, 'peserta')->post(route('peserta.logbook.store'), [
            'kegiatan' => 'Kegiatan hari ini',
            'waktu_kegiatan' => '2000-01-01 00:00:00',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('logbook_harian', [
            'peserta_id' => $peserta->id_peserta_pkl,
            'kegiatan' => 'Kegiatan hari ini',
            'waktu_kegiatan' => now()->format('Y-m-d H:i:s'),
        ]);
    }

    public function test_participant_can_view_owned_sent_certificate(): void
    {
        $peserta = $this->peserta();
        SertifikatPkl::create([
            'nomor_sertifikat' => 'SERT-001',
            'nama' => $peserta->nama,
            'tempat_lahir' => $peserta->tempat_lahir,
            'tanggal_lahir' => '2005-01-01',
            'nis' => $peserta->nis,
            'asal_sekolah' => 'Sekolah Uji',
            'email' => $peserta->email,
            'telepon' => $peserta->telepon,
            'tanggal_mulai_pkl' => '2026-01-01',
            'tanggal_selesai_pkl' => '2026-01-31',
            'mata_pelajaran1' => 'Pemrograman',
            'hasil1' => '90',
            'tanggal_terbit' => '2026-02-01',
            'tanggal_kirim' => now()->toDateString(),
            'status_kirim' => 'terkirim',
            'token' => Str::uuid()->toString(),
        ]);

        $this->actingAs($peserta, 'peserta')->get(route('peserta.sertifikat'))
            ->assertOk();
    }
}
