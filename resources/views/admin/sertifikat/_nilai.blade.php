{{--
    Partial daftar nilai (halaman belakang sertifikat).
    Dipakai oleh: cetak-print.blade.php (print), print-nilai.blade.php.
--}}
@php
    /**
     * Konversi nilai angka menjadi keterangan huruf.
     * A = 86-100 Memuaskan, B = 75-85 Baik, C = 65-74 Cukup,
     * D = 55-64 Kurang, E = 0-54 Tidak Lulus.
     */
    $ketertangan = function ($nilai) {
        if ($nilai === null || $nilai === '') {
            return null;
        }
        if ($nilai >= 86) {
            return 'Memuaskan';
        }
        if ($nilai >= 75) {
            return 'Baik';
        }
        if ($nilai >= 65) {
            return 'Cukup';
        }
        if ($nilai >= 55) {
            return 'Kurang';
        }
        return 'Tidak Lulus';
    };
@endphp

<div class="halaman-nilai">
    <div class="judul-nilai">Daftar Nilai</div>

    <table class="table-nama">
        <tr>
            <td class="label">Nama</td>
            <td class="titik-dua">:</td>
            <td class="nilai">{{ $sertifikat->nama }}</td>
        </tr>
        <tr>
            <td class="label">No. Induk</td>
            <td class="titik-dua">:</td>
            <td class="nilai">{{ $sertifikat->nis }}</td>
        </tr>
    </table>

    <table class="table-nilai">
        <tr>
            <th class="kolom-no">No.</th>
            <th>MATA PELAJARAN</th>
            <th class="kolom-nilai">NILAI</th>
            <th class="kolom-ket">KETERANGAN</th>
        </tr>
        @for ($i = 1; $i <= 5; $i++)
            @php
                $mapel = $sertifikat->{'mata_pelajaran' . $i};
                $hasil = $sertifikat->{'hasil' . $i};
                $ket = $ketertangan($hasil);
            @endphp
            <tr>
                <td class="kolom-no">{{ $i }}.</td>
                <td class="mapel">{{ $mapel }}</td>
                <td class="kolom-nilai">{{ $hasil }}</td>
                <td class="kolom-ket">{{ $ket ?? '&nbsp;' }}</td>
            </tr>
        @endfor
    </table>

    <table class="baris-bawah">
        <tr>
            <td class="kolom-ket">
                <table class="tabel-keterangan">
                    <tr>
                        <td colspan="4" class="judul-ket">Keterangan</td>
                    </tr>
                    <tr>
                        <td class="huruf">A</td>
                        <td class="rentang">86 - 100</td>
                        <td class="sama">=</td>
                        <td>Memuaskan</td>
                    </tr>
                    <tr>
                        <td class="huruf">B</td>
                        <td class="rentang">75 - 85</td>
                        <td class="sama">=</td>
                        <td>Baik</td>
                    </tr>
                    <tr>
                        <td class="huruf">C</td>
                        <td class="rentang">65 - 74</td>
                        <td class="sama">=</td>
                        <td>Cukup</td>
                    </tr>
                    <tr>
                        <td class="huruf">D</td>
                        <td class="rentang">55 - 64</td>
                        <td class="sama">=</td>
                        <td>Kurang</td>
                    </tr>
                    <tr>
                        <td class="huruf">E</td>
                        <td class="rentang">0 - 54</td>
                        <td class="sama">=</td>
                        <td>Tidak Lulus</td>
                    </tr>
                </table>

            </td>
            <td class="kolom-ttd">
                <div class="tanda-tangan">
                    <p>Kebumen, {{ $sertifikat->tanggal_terbit?->isoFormat('DD MMMM Y') }}</p>
                    <p>Bagian Akademik</p>
                    <img src="{{ asset('img/tanda_tangan-2.webp') }}" alt="Tanda tangan Bagian Akademik">
                    <p class="nama-ttd"><u><b>SITI SUGIHATI</b></u></p>
                </div>
            </td>
        </tr>
    </table>
</div>
