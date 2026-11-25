<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Services\PengaturanAplikasi;
use App\Services\StatusJadwalBayar;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class JadwalBayarController extends Controller
{
    public function index(Request $request)
    {
        $this->validasiTanggal($request);

        $semua = $this->semuaBaris();
        $filter = $this->filter($request);

        $ringkasan = [
            'hari_ini' => $semua->filter(
                fn ($b) => $b['hasil']['status'] !== StatusJadwalBayar::DIBAYAR && $b['hasil']['sisa_hari'] === 0
            )->count(),
            'siap_bayar' => $semua->filter(
                fn ($b) => $b['hasil']['status'] === StatusJadwalBayar::SIAP_BAYAR
            )->count(),
            'perlu_tindakan' => $semua->filter(
                fn ($b) => in_array($b['hasil']['status'], [
                    StatusJadwalBayar::TERTAHAN,
                    StatusJadwalBayar::MENUNGGU_TTD,
                ], true)
            )->count(),
        ];

        return view('jadwal-bayar.index', [
            'baris' => $this->terapkanFilter($semua, $filter),
            'ringkasan' => $ringkasan,
            'daftarBank' => explode(',', Pengaturan::find('daftar_bank')?->nilai ?? 'BRI,Mandiri,BNI,BCA'),
            'daftarStatus' => [
                StatusJadwalBayar::SIAP_BAYAR,
                StatusJadwalBayar::MENUNGGU_TTD,
                StatusJadwalBayar::TERTAHAN,
                StatusJadwalBayar::DIBAYAR,
            ],
            'dataPer' => Pengaturan::find('data_per')?->nilai,
            'filter' => $filter,
        ]);
    }

    public function ekspor(Request $request)
    {
        $this->validasiTanggal($request);

        $baris = $this->terapkanFilter($this->semuaBaris(), $this->filter($request));

        LogAktivitas::create([
            'user_id' => $request->user()->id,
            'aksi' => 'ekspor_jadwal_bayar',
            'rincian' => $baris->count().' baris diekspor',
        ]);

        return response()->streamDownload(function () use ($baris) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, [
                'Jatuh tempo', 'Vendor', 'No. invoice', 'No. MVP', 'Bank',
                'Kelengkapan', 'Status', 'Label', 'Belum ada', 'Lokasi arsip',
            ], ';', '"', '\\');

            foreach ($baris as $b) {
                $inv = $b['invoice'];
                $h = $b['hasil'];

                fputcsv($f, array_map(fn ($n) => $this->aman($n), [
                    $inv->jatuh_tempo_sap->format('Y-m-d'),
                    $b['vendor']->nama,
                    $inv->no_invoice,
                    $inv->mvp->no_mvp,
                    $b['vendor']->bank_penerima,
                    $h['kelengkapan'].' dari 4',
                    $h['status'],
                    implode('; ', $h['label']),
                    $h['status'] === StatusJadwalBayar::TERTAHAN ? implode('; ', $h['kurang']) : '',
                    $inv->catatanDokumen?->lokasi_arsip ?? '',
                ]), ';', '"', '\\');
            }

            fclose($f);
        }, 'jadwal-bayar-'.date('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    
public function peringatan(Request $request)
{
    // Ambil transaksi yang sudah terdeteksi memiliki selisih.
    $baris = $this->semuaBaris()
        ->filter(fn ($b) => in_array(
            StatusJadwalBayar::LABEL_SELISIH,
            $b['hasil']['label'],
            true
        ))
        ->map(function ($b) {
            $inv = $b['invoice'];

            $tglSap = $inv->jatuh_tempo_sap;
            $tglMitraku = $inv->jatuh_tempo_mitraku;

            // Periksa perbedaan tanggal jatuh tempo.
            $bedaTgl = ($tglSap === null) !== ($tglMitraku === null)
                || ($tglSap && $tglMitraku && ! $tglSap->isSameDay($tglMitraku));

            // Periksa perbedaan status bank garansi.
            $bgSap = mb_strtolower(trim((string) $inv->status_bg_sap));
            $bgMitraku = mb_strtolower(trim((string) $inv->status_bg_mitraku));

            $bedaBg = $bgSap !== $bgMitraku;

            // Susun jenis selisih.
            $jenis = [];

            if ($bedaTgl) {
                $jenis[] = 'Tanggal jatuh tempo';
            }

            if ($bedaBg) {
                $jenis[] = 'Status bank garansi';
            }

            // Hitung selisih tanggal jika kedua tanggal tersedia.
            $selisihHari = null;

            if ($bedaTgl && $tglSap && $tglMitraku) {
                $selisihHari = abs($tglSap->diffInDays($tglMitraku));
            }

            return [
                'invoice' => $inv,
                'vendor' => $b['vendor'],
                'hasil' => $b['hasil'],
                'beda_tgl' => $bedaTgl,
                'beda_bg' => $bedaBg,
                'jenis' => $jenis,
                'selisih_hari' => $selisihHari,
            ];
        })
        ->filter(fn ($b) => count($b['jenis']) > 0)
        ->values();

    // Ringkasan jumlah transaksi berdasarkan jenis selisih.
    $ringkasan = [
        'total' => $baris->count(),

        'jatuh_tempo' => $baris
            ->where('beda_tgl', true)
            ->count(),

        'bank_garansi' => $baris
            ->where('beda_bg', true)
            ->count(),
    ];

    // Filter jenis selisih.
    $jenisFilter = $request->query('jenis', 'semua');

    if (! in_array($jenisFilter, [
        'semua',
        'jatuh_tempo',
        'bank_garansi',
    ], true)) {
        $jenisFilter = 'semua';
    }

    if ($jenisFilter === 'jatuh_tempo') {
        $baris = $baris->where('beda_tgl', true)->values();
    } elseif ($jenisFilter === 'bank_garansi') {
        $baris = $baris->where('beda_bg', true)->values();
    }

    // Pencarian vendor, nomor invoice, dan nomor MVP.
    $cari = trim((string) $request->query('cari', ''));

    if ($cari !== '') {
        $kata = mb_strtolower($cari);

        $baris = $baris->filter(function ($b) use ($kata) {
            $teks = mb_strtolower(implode(' ', [
                $b['vendor']->nama,
                $b['invoice']->no_invoice,
                $b['invoice']->mvp->no_mvp,
            ]));

            return str_contains($teks, $kata);
        })->values();
    }

    // Urutkan berdasarkan tanggal jatuh tempo SAP.
    $baris = $baris
        ->sortBy(fn ($b) => $b['invoice']->jatuh_tempo_sap?->timestamp ?? PHP_INT_MAX)
        ->values();

    return view('jadwal-bayar.peringatan', [
        'baris' => $baris,
        'ringkasan' => $ringkasan,
        'jenisFilter' => $jenisFilter,
        'cari' => $cari,
        'dataPer' => Pengaturan::find('data_per')?->nilai,
    ]);
}


    /** BR-13: hanya invoice yang MVP-nya sudah diserahkan ke Keuangan. */
    private function semuaBaris(): Collection
    {
        $acuan = PengaturanAplikasi::tanggalAcuan();
        $ambang = PengaturanAplikasi::ambangHari();

        return Invoice::query()
            ->whereHas('mvp', fn ($q) => $q->whereNotNull('tgl_serah_keuangan'))
            ->with(['purchaseOrder.vendor', 'mvp', 'catatanDokumen', 'pembayaran'])
            ->get()
            ->map(fn (Invoice $invoice) => [
                'invoice' => $invoice,
                'vendor' => $invoice->purchaseOrder->vendor,
                'hasil' => StatusJadwalBayar::dariInvoice($invoice, $acuan, $ambang),
            ]);
    }

    private function filter(Request $request): array
    {
        return [
            'dari' => $request->input('dari'),
            'sampai' => $request->input('sampai'),
            'bank' => $request->input('bank'),
            'cari' => trim((string) $request->input('cari', '')),
            'status' => $request->input('status', 'belum_dibayar'),
        ];
    }

    private function terapkanFilter(Collection $semua, array $f): Collection
    {
        $baris = $semua;

        if ($f['dari']) {
            $dari = Carbon::parse($f['dari'])->startOfDay();
            $baris = $baris->filter(fn ($b) => $b['invoice']->jatuh_tempo_sap->gte($dari));
        }
        if ($f['sampai']) {
            $sampai = Carbon::parse($f['sampai'])->startOfDay();
            $baris = $baris->filter(fn ($b) => $b['invoice']->jatuh_tempo_sap->lte($sampai));
        }
        if ($f['bank']) {
            $baris = $baris->filter(fn ($b) => $b['vendor']->bank_penerima === $f['bank']);
        }
        if ($f['cari'] !== '') {
            $kata = mb_strtolower($f['cari']);
            $baris = $baris->filter(function ($b) use ($kata) {
                $teks = mb_strtolower(implode(' ', [
                    $b['vendor']->nama,
                    $b['invoice']->no_invoice,
                    $b['invoice']->mvp->no_mvp,
                    $b['invoice']->catatanDokumen?->lokasi_arsip ?? '',
                ]));

                return str_contains($teks, $kata);
            });
        }

        if ($f['status'] === 'belum_dibayar') {
            $baris = $baris->filter(fn ($b) => $b['hasil']['status'] !== StatusJadwalBayar::DIBAYAR);
        } elseif ($f['status'] !== 'semua') {
            $baris = $baris->filter(fn ($b) => $b['hasil']['status'] === $f['status']);
        }

        return $baris
            ->sortBy(fn ($b) => $b['invoice']->jatuh_tempo_sap->timestamp)
            ->values();
    }

    private function validasiTanggal(Request $request): void
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);
    }

    /** Mencegah teks yang diawali = + - @ dibaca Excel sebagai rumus. */
    private function aman(mixed $nilai): string
    {
        $teks = (string) $nilai;

        return $teks !== '' && in_array($teks[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$teks : $teks;
    }
}