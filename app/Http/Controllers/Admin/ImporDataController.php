<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Services\ImporCsv;
use App\Services\ImporData;
use Database\Seeders\DataDummySeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ImporDataController extends Controller
{
    public function index()
    {
        return view('admin.impor.index', $this->dasar());
    }

    public function pratinjau(Request $request)
    {
        $request->validate([
            'entitas' => ['required', Rule::in(array_keys(ImporCsv::SPEK))],
            'berkas' => ['required', 'file', 'max:2048'],
        ], [
            'entitas.required' => 'Pilih jenis data yang diimpor.',
            'entitas.in' => 'Jenis data tidak valid.',
            'berkas.required' => 'Pilih berkas CSV.',
            'berkas.file' => 'Berkas tidak valid.',
            'berkas.max' => 'Ukuran berkas maksimal 2 MB.',
        ]);

        $file = $request->file('berkas');
        if (! in_array(strtolower($file->getClientOriginalExtension()), ['csv', 'txt'], true)) {
            return back()->withErrors(['berkas' => 'Berkas harus berformat .csv'])->withInput();
        }

        $this->hapusSementara($request);

        $entitas = $request->input('entitas');
        $hasil = ImporData::periksa($entitas, (string) file_get_contents($file->getRealPath()));
        $nama = mb_substr($file->getClientOriginalName(), 0, 100);

        if ($hasil['galat'] === []) {
            $request->session()->put('impor', [
                'entitas' => $entitas,
                'jalur' => $file->store('impor-temp'),
                'nama' => $nama,
            ]);
        }

        
        return view('admin.impor.index', array_merge($this->dasar(), [
            'entitasTerpilih' => $entitas,
            'namaBerkas' => $nama,
            'hasil' => [
                'galat' => $hasil['galat'],
                'jumlah_galat' => $hasil['jumlah_galat'],
                'jumlah' => count($hasil['baris']),
                'contoh' => array_slice($hasil['baris'], 0, 10),
                'baru' => $hasil['baru'],
                'diperbarui' => $hasil['diperbarui'],
            ],
        ]));

    }

    public function simpan(Request $request)
    {
        $sesi = $request->session()->get('impor');
        if (! $sesi || ! Storage::exists($sesi['jalur'])) {
            return redirect()->route('admin.impor.index')
                ->withErrors(['berkas' => 'Berkas pratinjau tidak ditemukan. Unggah ulang berkasnya.']);
        }

        // Periksa ulang, karena data bisa berubah sejak pratinjau
        $hasil = ImporData::periksa($sesi['entitas'], Storage::get($sesi['jalur']));
        if ($hasil['galat'] !== []) {
            $this->hapusSementara($request);

            return redirect()->route('admin.impor.index')
                ->withErrors(['berkas' => 'Data berubah sejak pratinjau dan kini tidak valid. Unggah ulang berkasnya.']);
        }

        $ringkas = ImporData::simpan($sesi['entitas'], $hasil['baris'], $hasil['konteks']);
        $judul = ImporCsv::SPEK[$sesi['entitas']]['judul'];

        Pengaturan::updateOrCreate(['kunci' => 'data_per'], ['nilai' => date('Y-m-d')]);
        LogAktivitas::create([
            'user_id' => $request->user()->id,
            'aksi' => 'impor_data',
            'rincian' => "{$judul}: {$ringkas['baru']} baru, {$ringkas['diperbarui']} diperbarui (berkas {$sesi['nama']})",
        ]);

        $this->hapusSementara($request);

        return redirect()->route('admin.impor.index')->with(
            'sukses',
            "Impor {$judul} selesai: {$ringkas['baru']} baris baru, {$ringkas['diperbarui']} diperbarui."
        );
    }

    public function templat(string $entitas)
    {
        abort_unless(array_key_exists($entitas, ImporCsv::SPEK), 404);

        return response()->streamDownload(
            function () use ($entitas) {
                echo ImporCsv::templat($entitas);
            },
            "templat_{$entitas}.csv",
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }

    public function reset(Request $request)
    {
        $request->validate([
            'konfirmasi' => ['required', 'in:RESET'],
        ], [
            'konfirmasi.required' => 'Ketik RESET untuk mengonfirmasi.',
            'konfirmasi.in' => 'Ketik RESET (huruf besar) untuk mengonfirmasi.',
        ]);

        // Tabel dikosongkan dari yang paling bergantung. Pengguna, pengaturan, dan log tidak disentuh.
        Schema::disableForeignKeyConstraints();
        foreach ([
            'riwayat_catatans', 'catatan_dokumens', 'pembayarans', 'mvps', 'invoices',
            'goods_receipts', 'purchase_orders', 'purchase_requisitions', 'vendors',
        ] as $tabel) {
            DB::table($tabel)->truncate();
        }
        Schema::enableForeignKeyConstraints();

        (new DataDummySeeder())->run();

        Pengaturan::updateOrCreate(['kunci' => 'data_per'], ['nilai' => date('Y-m-d')]);
        LogAktivitas::create([
            'user_id' => $request->user()->id,
            'aksi' => 'reset_data',
            'rincian' => 'Data demo dikembalikan ke kumpulan awal',
        ]);

        $this->hapusSementara($request);

        return redirect()->route('admin.impor.index')
            ->with('sukses', 'Data demo dikembalikan ke kumpulan awal (20 vendor dan 60 rantai transaksi).');
    }

    private function dasar(): array
    {
        return [
            'spek' => ImporCsv::SPEK,
            'dataPer' => Pengaturan::find('data_per')?->nilai,
            'hasil' => null,
            'entitasTerpilih' => null,
            'namaBerkas' => null,
        ];
    }

    private function hapusSementara(Request $request): void
    {
        $sesi = $request->session()->pull('impor');
        if ($sesi && Storage::exists($sesi['jalur'])) {
            Storage::delete($sesi['jalur']);
        }
    }
}