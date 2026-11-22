<?php

namespace App\Services;

use App\Models\GoodsReceipt;
use App\Models\Invoice;
use App\Models\Mvp;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequisition;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;

/** Bagian impor yang menyentuh basis data. Aturan validasi ada di ImporCsv. */
final class ImporData
{
    private const MODEL = [
        'vendors' => Vendor::class,
        'purchase_requisitions' => PurchaseRequisition::class,
        'purchase_orders' => PurchaseOrder::class,
        'goods_receipts' => GoodsReceipt::class,
        'invoices' => Invoice::class,
        'mvps' => Mvp::class,
        'pembayarans' => Pembayaran::class,
    ];

    /** Memeriksa berkas tanpa mengubah data apa pun. */
    public static function periksa(string $entitas, string $isi): array
    {
        $konteks = self::konteks($entitas);
        $hasil = ImporCsv::proses($entitas, $isi, $konteks);

        $baru = 0;
        $diperbarui = 0;
        if ($hasil['galat'] === []) {
            $kunci = ImporCsv::SPEK[$entitas]['kunci'];
            foreach ($hasil['baris'] as $r) {
                isset($konteks['sendiri'][$r[$kunci]]) ? $diperbarui++ : $baru++;
            }
        }

        return $hasil + ['baru' => $baru, 'diperbarui' => $diperbarui, 'konteks' => $konteks];
    }

    /** Menyimpan semua baris dalam satu transaksi: gagal satu, batal semua. */
    public static function simpan(string $entitas, array $baris, array $konteks): array
    {
        $model = self::MODEL[$entitas];
        $baru = 0;
        $diperbarui = 0;

        DB::transaction(function () use ($entitas, $baris, $konteks, $model, &$baru, &$diperbarui) {
            foreach ($baris as $r) {
                [$cari, $isi] = self::petakan($entitas, $r, $konteks['ada']);
                $rekaman = $model::updateOrCreate($cari, $isi);
                $rekaman->wasRecentlyCreated ? $baru++ : $diperbarui++;
            }
        });

        return ['baru' => $baru, 'diperbarui' => $diperbarui];
    }

    private static function konteks(string $entitas): array
    {
        $bank = collect(explode(',', Pengaturan::find('daftar_bank')?->nilai ?? ''))
            ->map(fn ($b) => trim($b))
            ->filter()
            ->values()
            ->all();
        if ($bank === []) {
            $bank = ['BRI', 'Mandiri', 'BNI', 'BCA'];
        }

        $ada = [];
        foreach (ImporCsv::SPEK[$entitas]['kolom'] as $k) {
            if ($k['tipe'] === 'rujuk') {
                $ada[$k['tabel']] = self::kunciTabel($k['tabel']);
            }
        }

        $terpakai = [];
        if ($entitas === 'purchase_orders') {
            $terpakai = PurchaseOrder::with('purchaseRequisition:id,no_pr')->get()
                ->mapWithKeys(fn ($p) => [$p->purchaseRequisition->no_pr => $p->no_po])
                ->all();
        } elseif ($entitas === 'mvps') {
            $terpakai = Mvp::with('invoice:id,no_invoice')->get()
                ->mapWithKeys(fn ($m) => [$m->invoice->no_invoice => $m->no_mvp])
                ->all();
        }

        return [
            'bank' => $bank,
            'ada' => $ada,
            'terpakai' => $terpakai,
            'sendiri' => self::kunciTabel($entitas),
        ];
    }

    /** Peta kunci bisnis ke id untuk satu tabel. */
    private static function kunciTabel(string $tabel): array
    {
        return match ($tabel) {
            'vendors' => Vendor::pluck('id', 'nama')->all(),
            'purchase_requisitions' => PurchaseRequisition::pluck('id', 'no_pr')->all(),
            'purchase_orders' => PurchaseOrder::pluck('id', 'no_po')->all(),
            'goods_receipts' => GoodsReceipt::pluck('id', 'no_gr')->all(),
            'invoices' => Invoice::pluck('id', 'no_invoice')->all(),
            'mvps' => Mvp::pluck('id', 'no_mvp')->all(),
            'pembayarans' => Pembayaran::with('invoice:id,no_invoice')->get()
                ->mapWithKeys(fn ($p) => [$p->invoice->no_invoice => $p->id])
                ->all(),
        };
    }

    /** Mengubah satu baris CSV menjadi [kolom pencarian, kolom isi] untuk updateOrCreate. */
    private static function petakan(string $entitas, array $r, array $ada): array
    {
        return match ($entitas) {
            'vendors' => [
                ['nama' => $r['nama']],
                ['bank_penerima' => $r['bank_penerima'], 'no_rekening' => $r['no_rekening']],
            ],
            'purchase_requisitions' => [
                ['no_pr' => $r['no_pr']],
                ['jenis' => $r['jenis'], 'tgl_disetujui' => $r['tgl_disetujui']],
            ],
            'purchase_orders' => [
                ['no_po' => $r['no_po']],
                [
                    'purchase_requisition_id' => $ada['purchase_requisitions'][$r['no_pr']],
                    'vendor_id' => $ada['vendors'][$r['nama_vendor']],
                    'tgl_terbit' => $r['tgl_terbit'],
                    'nilai' => $r['nilai'],
                ],
            ],
            'goods_receipts' => [
                ['no_gr' => $r['no_gr']],
                [
                    'purchase_order_id' => $ada['purchase_orders'][$r['no_po']],
                    'tgl_gr' => $r['tgl_gr'],
                ],
            ],
            'invoices' => [
                ['no_invoice' => $r['no_invoice']],
                [
                    'purchase_order_id' => $ada['purchase_orders'][$r['no_po']],
                    'tgl_terima_kasir' => $r['tgl_terima_kasir'],
                    'tenor_hari' => $r['tenor_hari'],
                    'jatuh_tempo_sap' => $r['jatuh_tempo_sap'],
                    'jatuh_tempo_mitraku' => $r['jatuh_tempo_mitraku'],
                    'status_bg_sap' => $r['status_bg_sap'],
                    'status_bg_mitraku' => $r['status_bg_mitraku'],
                    'nilai' => $r['nilai'],
                ],
            ],
            'mvps' => [
                ['no_mvp' => $r['no_mvp']],
                [
                    'invoice_id' => $ada['invoices'][$r['no_invoice']],
                    'tgl_terbit' => $r['tgl_terbit'],
                    'tgl_disetujui' => $r['tgl_disetujui'],
                    'tgl_serah_keuangan' => $r['tgl_serah_keuangan'],
                ],
            ],
            'pembayarans' => [
                ['invoice_id' => $ada['invoices'][$r['no_invoice']]],
                ['bank_penerima' => $r['bank_penerima'], 'tgl_bayar' => $r['tgl_bayar']],
            ],
        };
    }
}