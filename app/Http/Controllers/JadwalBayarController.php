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

    public function peringatan()
    {
        $baris = $this->semuaBaris()
            ->filter(fn ($b) => in_array(StatusJadwalBayar::LABEL_SELISIH, $b['hasil']['label'], true))
            ->sortBy(fn ($b) => $b['invoice']->jatuh_tempo_sap->timestamp)
            ->values();

        return view('jadwal-bayar.peringatan', [
            'baris' => $baris,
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