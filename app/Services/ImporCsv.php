<?php

namespace App\Services;

use DateTimeImmutable;

/**
 * Inti impor CSV (tanpa basis data): membaca berkas, memeriksa kolom, dan memvalidasi tiap baris.
 * Aturannya semua-atau-tidak-sama-sekali: satu baris salah berarti tidak ada data yang diubah.
 */
final class ImporCsv
{
    public const MAKS_BARIS = 5000;

    private const NAMA_TABEL = [
        'vendors' => 'data Vendor',
        'purchase_requisitions' => 'data PR',
        'purchase_orders' => 'data PO',
        'invoices' => 'data Invoice',
    ];

    public const SPEK = [
        'vendors' => [
            'judul' => 'Vendor',
            'kunci' => 'nama',
            'kolom' => [
                'nama' => ['tipe' => 'teks', 'wajib' => true, 'maks' => 255],
                'bank_penerima' => ['tipe' => 'bank', 'wajib' => true],
                'no_rekening' => ['tipe' => 'teks', 'wajib' => true, 'maks' => 30],
            ],
            'contoh' => ['nama' => 'PT Contoh Baru', 'bank_penerima' => 'BRI', 'no_rekening' => '0000-99-999999'],
        ],
        'purchase_requisitions' => [
            'judul' => 'PR (Purchase Requisition)',
            'kunci' => 'no_pr',
            'kolom' => [
                'no_pr' => ['tipe' => 'teks', 'wajib' => true, 'maks' => 50],
                'jenis' => ['tipe' => 'pilihan', 'wajib' => true, 'nilai' => ['non sparepart', 'sparepart', 'bahan baku']],
                'tgl_disetujui' => ['tipe' => 'tanggal', 'wajib' => true],
            ],
            'contoh' => ['no_pr' => 'PR-269999', 'jenis' => 'sparepart', 'tgl_disetujui' => '2026-09-01'],
        ],
        'purchase_orders' => [
            'judul' => 'PO (Purchase Order)',
            'kunci' => 'no_po',
            'unikRujukan' => 'no_pr',
            'kolom' => [
                'no_po' => ['tipe' => 'teks', 'wajib' => true, 'maks' => 50],
                'no_pr' => ['tipe' => 'rujuk', 'wajib' => true, 'tabel' => 'purchase_requisitions'],
                'nama_vendor' => ['tipe' => 'rujuk', 'wajib' => true, 'tabel' => 'vendors'],
                'tgl_terbit' => ['tipe' => 'tanggal', 'wajib' => true],
                'nilai' => ['tipe' => 'angka', 'wajib' => true],
            ],
            'contoh' => [
                'no_po' => 'PO-4599999999', 'no_pr' => 'PR-269999', 'nama_vendor' => 'PT Contoh Baru',
                'tgl_terbit' => '2026-09-10', 'nilai' => '25000000.00',
            ],
        ],
        'goods_receipts' => [
            'judul' => 'GR (Goods Receipt)',
            'kunci' => 'no_gr',
            'kolom' => [
                'no_gr' => ['tipe' => 'teks', 'wajib' => true, 'maks' => 50],
                'no_po' => ['tipe' => 'rujuk', 'wajib' => true, 'tabel' => 'purchase_orders'],
                'tgl_gr' => ['tipe' => 'tanggal', 'wajib' => true],
            ],
            'contoh' => ['no_gr' => 'GR-5099999999', 'no_po' => 'PO-4599999999', 'tgl_gr' => '2026-10-01'],
        ],
        'invoices' => [
            'judul' => 'Invoice',
            'kunci' => 'no_invoice',
            'kolom' => [
                'no_invoice' => ['tipe' => 'teks', 'wajib' => true, 'maks' => 50],
                'no_po' => ['tipe' => 'rujuk', 'wajib' => true, 'tabel' => 'purchase_orders'],
                'tgl_terima_kasir' => ['tipe' => 'tanggal', 'wajib' => true],
                'tenor_hari' => ['tipe' => 'bulat', 'wajib' => true, 'min' => 1, 'maks' => 365],
                'jatuh_tempo_sap' => ['tipe' => 'tanggal', 'wajib' => true],
                'jatuh_tempo_mitraku' => ['tipe' => 'tanggal', 'wajib' => true],
                'status_bg_sap' => ['tipe' => 'teks', 'wajib' => false, 'maks' => 100],
                'status_bg_mitraku' => ['tipe' => 'teks', 'wajib' => false, 'maks' => 100],
                'nilai' => ['tipe' => 'angka', 'wajib' => true],
            ],
            'contoh' => [
                'no_invoice' => 'INV-2026-9999', 'no_po' => 'PO-4599999999', 'tgl_terima_kasir' => '2026-11-02',
                'tenor_hari' => '14', 'jatuh_tempo_sap' => '2026-11-16', 'jatuh_tempo_mitraku' => '2026-11-16',
                'status_bg_sap' => 'Valid', 'status_bg_mitraku' => 'Valid', 'nilai' => '25000000.00',
            ],
        ],
        'mvps' => [
            'judul' => 'MVP',
            'kunci' => 'no_mvp',
            'unikRujukan' => 'no_invoice',
            'kolom' => [
                'no_mvp' => ['tipe' => 'teks', 'wajib' => true, 'maks' => 50],
                'no_invoice' => ['tipe' => 'rujuk', 'wajib' => true, 'tabel' => 'invoices'],
                'tgl_terbit' => ['tipe' => 'tanggal', 'wajib' => true],
                'tgl_disetujui' => ['tipe' => 'tanggal', 'wajib' => false],
                'tgl_serah_keuangan' => ['tipe' => 'tanggal', 'wajib' => false],
            ],
            'contoh' => [
                'no_mvp' => 'MVP-2026-9999', 'no_invoice' => 'INV-2026-9999', 'tgl_terbit' => '2026-11-05',
                'tgl_disetujui' => '2026-11-07', 'tgl_serah_keuangan' => '2026-11-08',
            ],
        ],
        'pembayarans' => [
            'judul' => 'Pembayaran',
            'kunci' => 'no_invoice',
            'kolom' => [
                'no_invoice' => ['tipe' => 'rujuk', 'wajib' => true, 'tabel' => 'invoices'],
                'bank_penerima' => ['tipe' => 'bank', 'wajib' => true],
                'tgl_bayar' => ['tipe' => 'tanggal', 'wajib' => true],
            ],
            'contoh' => ['no_invoice' => 'INV-2026-9999', 'bank_penerima' => 'BRI', 'tgl_bayar' => '2026-11-14'],
        ],
    ];

    /** Membaca teks CSV. Pemisah koma atau titik koma dideteksi otomatis. */
    public static function baca(string $isi): array
    {
        if (! mb_check_encoding($isi, 'UTF-8')) {
            $isi = mb_convert_encoding($isi, 'UTF-8', 'Windows-1252');
        }
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', $isi);

        $pertama = strstr($isi, "\n", true);
        if ($pertama === false) {
            $pertama = $isi;
        }
        $pemisah = substr_count($pertama, ';') > substr_count($pertama, ',') ? ';' : ',';

        $aliran = fopen('php://temp', 'r+');
        fwrite($aliran, $isi);
        rewind($aliran);

        $semua = [];
        while (($r = fgetcsv($aliran, 0, $pemisah, '"', '\\')) !== false) {
            if (trim(implode('', array_map(fn ($c) => (string) $c, $r))) === '') {
                continue; // baris kosong
            }
            $semua[] = $r;
        }
        fclose($aliran);

        if ($semua === []) {
            return self::galatBerkas('Berkas kosong.');
        }

        $header = array_map(fn ($h) => strtolower(trim((string) $h)), array_shift($semua));
        if (count($header) !== count(array_unique($header))) {
            return self::galatBerkas('Ada nama kolom yang ganda di baris judul.');
        }
        if ($semua === []) {
            return self::galatBerkas('Tidak ada baris data di bawah baris judul.');
        }
        if (count($semua) > self::MAKS_BARIS) {
            return self::galatBerkas('Maksimal '.self::MAKS_BARIS.' baris data per berkas.');
        }

        $baris = [];
        foreach ($semua as $r) {
            $satu = [];
            foreach ($header as $i => $h) {
                $satu[$h] = trim((string) ($r[$i] ?? ''));
            }
            $baris[] = $satu;
        }

        return ['header' => $header, 'baris' => $baris, 'galat' => []];
    }

    /** Membaca dan memvalidasi seluruh berkas. */
    public static function proses(string $entitas, string $isi, array $konteks): array
    {
        $spek = self::SPEK[$entitas];
        $bacaan = self::baca($isi);
        if ($bacaan['galat'] !== []) {
            return self::hasil($bacaan['galat'], []);
        }

        $dibutuhkan = array_keys($spek['kolom']);
        $galat = [];
        foreach (array_diff($dibutuhkan, $bacaan['header']) as $h) {
            $galat[] = ['baris' => 1, 'kolom' => $h, 'pesan' => 'kolom ini tidak ada di baris judul'];
        }
        foreach (array_diff($bacaan['header'], $dibutuhkan) as $h) {
            $galat[] = ['baris' => 1, 'kolom' => $h, 'pesan' => 'kolom tidak dikenal untuk jenis data ini'];
        }
        if ($galat !== []) {
            return self::hasil($galat, []);
        }

        $v = self::validasi($entitas, $bacaan['baris'], $konteks);

        return self::hasil($v['galat'], $v['baris']);
    }

    /**
     * @param array $konteks Kunci: bank (daftar bank), ada (kunci yang sudah ada per tabel rujukan),
     *                       terpakai (nilai rujukan yang sudah dipakai data lain)
     */
    public static function validasi(string $entitas, array $baris, array $konteks): array
    {
        $spek = self::SPEK[$entitas];
        $galat = [];
        $hasil = [];
        $kunciDilihat = [];
        $rujukDilihat = [];

        foreach ($baris as $i => $b) {
            $no = $i + 2; // baris judul = 1
            $nilai = [];
            $adaGalat = false;

            foreach ($spek['kolom'] as $nama => $k) {
                [$ok, $v, $pesan] = self::periksaNilai($k, trim((string) ($b[$nama] ?? '')), $konteks);
                if (! $ok) {
                    $galat[] = ['baris' => $no, 'kolom' => $nama, 'pesan' => $pesan];
                    $adaGalat = true;
                }
                $nilai[$nama] = $v;
            }

            if (! $adaGalat) {
                if ($entitas === 'mvps' && $nilai['tgl_serah_keuangan'] !== null && $nilai['tgl_disetujui'] === null) {
                    $galat[] = ['baris' => $no, 'kolom' => 'tgl_serah_keuangan', 'pesan' => 'tanggal serah ke Keuangan memerlukan tgl_disetujui'];
                    $adaGalat = true;
                }
                if ($entitas === 'invoices' && $nilai['jatuh_tempo_sap'] < $nilai['tgl_terima_kasir']) {
                    $galat[] = ['baris' => $no, 'kolom' => 'jatuh_tempo_sap', 'pesan' => 'jatuh tempo tidak boleh sebelum tanggal terima kasir'];
                    $adaGalat = true;
                }
            }

            $kunci = $nilai[$spek['kunci']];
            if ($kunci !== null) {
                if (isset($kunciDilihat[$kunci])) {
                    $galat[] = [
                        'baris' => $no, 'kolom' => $spek['kunci'],
                        'pesan' => "'{$kunci}' sama dengan baris {$kunciDilihat[$kunci]}",
                    ];
                    $adaGalat = true;
                } else {
                    $kunciDilihat[$kunci] = $no;
                }
            }

            // Satu rujukan hanya boleh dipakai satu data (misalnya satu PR hanya untuk satu PO)
            $kolomUnik = $spek['unikRujukan'] ?? null;
            if ($kolomUnik !== null && $kunci !== null && $nilai[$kolomUnik] !== null) {
                $rujuk = $nilai[$kolomUnik];
                if (isset($rujukDilihat[$rujuk]) && $rujukDilihat[$rujuk][0] !== $kunci) {
                    $galat[] = [
                        'baris' => $no, 'kolom' => $kolomUnik,
                        'pesan' => "'{$rujuk}' juga dipakai baris {$rujukDilihat[$rujuk][1]} ({$rujukDilihat[$rujuk][0]})",
                    ];
                    $adaGalat = true;
                } else {
                    $rujukDilihat[$rujuk] = [$kunci, $no];
                }
                $pakai = $konteks['terpakai'][$rujuk] ?? null;
                if ($pakai !== null && $pakai !== $kunci) {
                    $galat[] = [
                        'baris' => $no, 'kolom' => $kolomUnik,
                        'pesan' => "'{$rujuk}' sudah dipakai oleh {$pakai}",
                    ];
                    $adaGalat = true;
                }
            }

            if (! $adaGalat) {
                $hasil[] = $nilai;
            }
        }

        return ['galat' => $galat, 'baris' => $hasil];
    }

    /** Isi berkas templat CSV (pemisah titik koma, dengan BOM agar terbaca di Excel). */
    public static function templat(string $entitas): string
    {
        $spek = self::SPEK[$entitas];
        $kolom = array_keys($spek['kolom']);

        $aliran = fopen('php://temp', 'r+');
        fputcsv($aliran, $kolom, ';', '"', '\\');
        fputcsv($aliran, array_map(fn ($k) => $spek['contoh'][$k] ?? '', $kolom), ';', '"', '\\');
        rewind($aliran);
        $teks = stream_get_contents($aliran);
        fclose($aliran);

        return "\xEF\xBB\xBF".$teks;
    }

    private static function periksaNilai(array $k, string $mentah, array $konteks): array
    {
        if ($mentah === '') {
            return ($k['wajib'] ?? false) ? [false, null, 'wajib diisi'] : [true, null, null];
        }

        switch ($k['tipe']) {
            case 'teks':
                $maks = $k['maks'] ?? 255;
                if (mb_strlen($mentah) > $maks) {
                    return [false, null, "maksimal {$maks} karakter"];
                }

                return [true, $mentah, null];

            case 'bank':
                $daftar = $konteks['bank'] ?? [];
                if (! in_array($mentah, $daftar, true)) {
                    return [false, null, 'bank tidak ada di daftar ('.implode(', ', $daftar).')'];
                }

                return [true, $mentah, null];

            case 'pilihan':
                if (! in_array($mentah, $k['nilai'], true)) {
                    return [false, null, 'harus salah satu dari: '.implode(', ', $k['nilai'])];
                }

                return [true, $mentah, null];

            case 'tanggal':
                $d = DateTimeImmutable::createFromFormat('!Y-m-d', $mentah);
                if ($d === false || $d->format('Y-m-d') !== $mentah) {
                    return [false, null, 'format tanggal harus TTTT-BB-HH, contoh 2026-11-17'];
                }
                if ((int) $d->format('Y') < 2000 || (int) $d->format('Y') > 2100) {
                    return [false, null, 'tahun harus antara 2000 dan 2100'];
                }

                return [true, $mentah, null];

            case 'bulat':
                $min = $k['min'] ?? 0;
                $maks = $k['maks'] ?? 999999999;
                if (! preg_match('/^\d{1,9}$/', $mentah) || (int) $mentah < $min || (int) $mentah > $maks) {
                    return [false, null, "harus bilangan bulat antara {$min} dan {$maks}"];
                }

                return [true, (int) $mentah, null];

            case 'angka':
                if (! preg_match('/^\d{1,13}(\.\d{1,2})?$/', $mentah)) {
                    return [false, null, 'harus angka positif, titik untuk desimal, tanpa pemisah ribuan'];
                }

                return [true, $mentah, null];

            case 'rujuk':
                if (! array_key_exists($mentah, $konteks['ada'][$k['tabel']] ?? [])) {
                    return [false, null, "'{$mentah}' tidak ditemukan di ".self::NAMA_TABEL[$k['tabel']]];
                }

                return [true, $mentah, null];
        }

        return [false, null, 'tipe kolom tidak dikenal'];
    }

    private static function galatBerkas(string $pesan): array
    {
        return ['header' => [], 'baris' => [], 'galat' => [['baris' => 1, 'kolom' => null, 'pesan' => $pesan]]];
    }

    private static function hasil(array $galat, array $baris): array
    {
        return [
            'galat' => array_slice($galat, 0, 100),
            'jumlah_galat' => count($galat),
            'baris' => $galat === [] ? $baris : [],
        ];
    }
}