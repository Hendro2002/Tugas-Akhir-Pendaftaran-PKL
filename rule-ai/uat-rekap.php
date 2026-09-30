<?php

/**
 * Kalkulator rekapitulasi UAT Likert.
 *
 * Sumber data: rule-ai/data-uat.csv
 * Header     : id,peran,uat01,uat02,...,uat14
 * Peran      : admin | peserta
 *
 * Jalankan: php rule-ai/uat-rekap.php
 */
$file = __DIR__.'/data-uat.csv';

if (! is_file($file)) {
    fwrite(STDERR, "File data-uat.csv belum ada. Lihat rule-ai/instrumen-uat-likert.md\n");
    exit(1);
}

$rows = array_filter(array_map('trim', file($file, FILE_IGNORE_NEW_LINES)));
array_shift($rows); // buang header

if ($rows === []) {
    fwrite(STDERR, "Belum ada data responden di data-uat.csv (hanya header).\n");
    fwrite(STDERR, "Isi dulu: id,peran,uat01..uat14  (1-5). Lihat rule-ai/instrumen-uat-likert.md\n");
    exit(1);
}

$peran = ['admin' => [], 'peserta' => []];

foreach ($rows as $row) {
    $col = explode(',', $row);
    if (count($col) < 16) {
        fwrite(STDERR, "Baris dilewati (kolom < 16): $row\n");

        continue;
    }
    $p = strtolower(trim($col[1]));
    if (! isset($peran[$p])) {
        fwrite(STDERR, "Peran tidak dikenal '$p' pada baris: $row\n");

        continue;
    }
    $peran[$p][] = array_map('intval', array_slice($col, 2, 14));
}

/** Interval Likert → kategori. */
function kategori(float $rata): string
{
    return match (true) {
        $rata >= 4.21 => 'Sangat Layak',
        $rata >= 3.41 => 'Layak',
        $rata >= 2.61 => 'Cukup Layak',
        $rata >= 1.81 => 'Kurang Layak',
        default => 'Tidak Layak',
    };
}

$semua = array_merge($peran['admin'], $peran['peserta']);

$baris = '| No | Pernyataan | Rata-rata | Kategori |';
$baris .= "\n|----|------------|-----------|----------|";

$pernyataan = [
    'Tampilan sistem menarik dan konsisten',
    'Menu mudah dipahami dan dinavigasi',
    'Proses penerimaan peserta PKL mudah dilakukan',
    'Pengelolaan data peserta PKL mudah dilakukan',
    'Pembuatan & pengiriman sertifikat mudah dilakukan',
    'Notifikasi Email & WhatsApp sangat membantu pekerjaan',
    'Sistem merespons cepat saat dioperasikan',
    'Data peserta & sertifikat tersimpan dengan benar',
    'Secara keseluruhan sistem ini layak digunakan',
    'Halaman pendaftaran PKL mudah diisi',
    'Informasi status pendaftaran saya jelas',
    'Notifikasi jadwal PKL jelas & bermanfaat',
    'Sertifikat PKL mudah diakses & dicetak',
    'Secara keseluruhan sistem ini membantu saya',
];

$totalSkor = 0;
$totalNilai = 0;

foreach ($pernyataan as $i => $label) {
    $nilai = array_column($semua, $i);
    $rata = $nilai ? array_sum($nilai) / count($nilai) : 0;
    $totalSkor += $nilai ? array_sum($nilai) : 0;
    $totalNilai += count($nilai);

    $baris .= sprintf(
        "\n| UAT-%02d | %s | %.2f | %s |",
        $i + 1,
        $label,
        $rata,
        $nilai ? kategori($rata) : '-'
    );
}

$rataKeseluruhan = $totalNilai ? $totalSkor / $totalNilai : 0;

echo "== REKAPITULASI UAT LIKERT ==\n";
echo 'Responden admin   : '.count($peran['admin'])."\n";
echo 'Responden peserta : '.count($peran['peserta'])."\n\n";
echo $baris."\n\n";
echo 'Rata-rata keseluruhan : '.number_format($rataKeseluruhan, 2, ',', '.')."\n";
echo 'Kategori               : '.kategori($rataKeseluruhan)."\n";
echo $rataKeseluruhan >= 3.41 ? "Kesimpulan: LAYAK\n" : "Kesimpulan: BELUM LAYAK\n";
