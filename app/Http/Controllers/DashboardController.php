<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PurchaseRequisition;
use App\Services\PengaturanAplikasi;
use App\Services\StatusJadwalBayar;
use App\Services\TahapPo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | DASHBOARD PENGGUNA UMUM
        |--------------------------------------------------------------------------
        | Pengguna umum tetap berada di dashboard.
        | Pencarian dilakukan berdasarkan nomor PR atau nomor PO.
        */

        if ($request->user()->peran === 'pengguna_umum') {
            $request->validate([
                'q' => ['nullable', 'string', 'max:100'],
            ]);

            $nomor = trim((string) $request->input('q', ''));
            $pelacakan = null;

            if ($nomor !== '') {
                $pr = PurchaseRequisition::query()
                    ->with([
                        'purchaseOrder.vendor',
                        'purchaseOrder.goodsReceipts',
                        'purchaseOrder.invoices.mvp',
                        'purchaseOrder.invoices.pembayaran',
                    ])
                    ->where(function ($query) use ($nomor) {
                        $query->where('no_pr', $nomor)
                            ->orWhereHas('purchaseOrder', function ($po) use ($nomor) {
                                $po->where('no_po', $nomor);
                            });
                    })
                    ->first();

                if ($pr) {
                    $po = $pr->purchaseOrder;

                    $gr = $po?->goodsReceipts
                        ->sortBy('tgl_gr')
                        ->first();

                    $invoice = $po?->invoices
                        ->sortBy('tgl_terima_kasir')
                        ->first();

                    $hasil = TahapPo::dariPurchaseRequisition($pr);

                    $dokumen = [
                        1 => $pr->no_pr,
                        2 => $po?->no_po,
                        3 => $gr?->no_gr,
                        4 => $invoice?->no_invoice,
                        5 => $invoice?->mvp?->no_mvp,
                        6 => null,
                    ];

                    $sumber = [
                        1 => 'ProcureX, SAP',
                        2 => 'SAP',
                        3 => 'MOKONDO, SAP',
                        4 => 'Mitraku',
                        5 => 'SAP, Mitraku',
                        6 => 'Aplikasi Bank, Mitraku',
                    ];

                    $garis = collect($hasil['tahap'])->map(function ($t) use ($dokumen, $sumber) {
                        return [
                            'no' => $t['no'],
                            'nama' => $t['nama'],
                            'status' => $t['status'],
                            'tanggal' => $t['tanggal']
                                ? Carbon::instance($t['tanggal'])->translatedFormat('d M Y')
                                : null,
                            'dokumen' => $dokumen[$t['no']] ?? null,
                            'sumber' => $sumber[$t['no']] ?? '-',
                        ];
                    })->values();

                    $pelacakan = [
                        'selesai' => $hasil['selesai'],
                        'saat_ini' => $hasil['saat_ini'],
                        'no_pr' => $pr->no_pr,
                        'no_po' => $po?->no_po ?? 'Belum terbit',
                        'jenis' => $pr->jenis ?? '-',
                        'vendor' => $po?->vendor?->nama ?? '-',
                        'garis' => $garis,
                    ];
                }
            }

            return view('dashboard', [
                'nomor' => $nomor,
                'pelacakan' => $pelacakan,

                // Data dashboard admin dan keuangan tidak digunakan pengguna umum.
                'kartuTahap' => collect(),
                'ringkasan' => null,
                'perluTindakan' => collect(),
                'tanggal' => null,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN DAN STAF KEUANGAN
        |--------------------------------------------------------------------------
        */

        $lengkap = in_array(
            $request->user()->peran,
            ['staf_keuangan', 'admin'],
            true
        );

        // PO yang masih berjalan, dikelompokkan berdasarkan tahap.
        $perTahap = PurchaseRequisition::query()
            ->with([
                'purchaseOrder.goodsReceipts',
                'purchaseOrder.invoices.mvp',
                'purchaseOrder.invoices.pembayaran',
            ])
            ->get()
            ->map(fn (PurchaseRequisition $pr) =>
                TahapPo::dariPurchaseRequisition($pr)
            )
            ->reject(fn ($hasil) => $hasil['selesai'])
            ->countBy('saat_ini');

        $kartuTahap = collect(TahapPo::TAHAP)
            ->except(1)
            ->map(fn ($nama) => [
                'nama' => $nama,
                'jumlah' => $perTahap->get($nama, 0),
            ])
            ->values();

        $ringkasan = null;
        $perluTindakan = collect();
        $tanggal = null;

        /*
        |--------------------------------------------------------------------------
        | INFORMASI KEUANGAN
        |--------------------------------------------------------------------------
        | Hanya dihitung untuk staf keuangan dan admin.
        */

        if ($lengkap) {
            $acuan = PengaturanAplikasi::tanggalAcuan();
            $ambang = PengaturanAplikasi::ambangHari();

            $baris = Invoice::query()
                ->whereHas('mvp', fn ($q) =>
                    $q->whereNotNull('tgl_serah_keuangan')
                )
                ->with([
                    'purchaseOrder.vendor',
                    'mvp',
                    'catatanDokumen',
                    'pembayaran',
                ])
                ->get()
                ->map(fn (Invoice $invoice) => [
                    'invoice' => $invoice,
                    'hasil' => StatusJadwalBayar::dariInvoice(
                        $invoice,
                        $acuan,
                        $ambang
                    ),
                ]);

            $belumBayar = $baris->filter(
                fn ($b) => $b['hasil']['status'] !== StatusJadwalBayar::DIBAYAR
            );

            $ringkasan = [
                'hari_ini' => $belumBayar->filter(
                    fn ($b) => $b['hasil']['sisa_hari'] === 0
                )->count(),

                'tujuh_hari' => $belumBayar->filter(
                    fn ($b) => $b['hasil']['sisa_hari'] >= 0
                        && $b['hasil']['sisa_hari'] <= 7
                )->count(),

                'terlambat' => $belumBayar->filter(
                    fn ($b) => $b['hasil']['sisa_hari'] < 0
                )->count(),

                'peringatan' => $baris->filter(
                    fn ($b) => in_array(
                        StatusJadwalBayar::LABEL_SELISIH,
                        $b['hasil']['label'],
                        true
                    )
                )->count(),
            ];

            // Invoice yang sudah lewat jatuh tempo atau jatuh tempo hari ini.
            $perluTindakan = $belumBayar
                ->filter(fn ($b) => $b['hasil']['sisa_hari'] <= 0)
                ->sortBy(fn ($b) => $b['hasil']['sisa_hari'])
                ->values();

            // Menyiapkan tanggal untuk filter jadwal pembayaran.
           $tanggal = [
            'hari_ini' => $acuan->format('Y-m-d'),
            'tujuh_hari' => Carbon::parse($acuan)->addDays(7)->format('Y-m-d'),
            'kemarin' => Carbon::parse($acuan)->subDay()->format('Y-m-d'),
        ];
        }

        return view('dashboard', [
            'kartuTahap' => $kartuTahap,
            'ringkasan' => $ringkasan,
            'perluTindakan' => $perluTindakan,
            'tanggal' => $tanggal,

            // Variabel ini diperlukan oleh bagian dashboard pengguna umum.
            'nomor' => '',
            'pelacakan' => null,
        ]);
    }
}
