<?php

namespace Tests\Unit;

use App\Models\SertifikatPkl;
use PHPUnit\Framework\TestCase;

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
}
