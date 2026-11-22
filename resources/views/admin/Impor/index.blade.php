<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Impor data</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('sukses'))
                <div class="rounded-md bg-green-50 p-3 text-sm text-green-800">{{ session('sukses') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-3 text-sm text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $pesan)
                            <li>{{ $pesan }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <h3 class="font-semibold text-gray-800">Impor berkas CSV</h3>
                <p class="text-sm text-gray-500">
                    Data per {{ $dataPer ?? '-' }}. Jika data masih kosong, impor berurutan: Vendor, PR, PO, GR, Invoice, MVP, Pembayaran.
                </p>

                <form method="POST" action="{{ route('admin.impor.pratinjau') }}" enctype="multipart/form-data"
                      class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                    @csrf
                    <div>
                        <label class="block text-sm text-gray-600">Jenis data</label>
                        <select name="entitas" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            @foreach ($spek as $kunci => $s)
                                <option value="{{ $kunci }}" @selected(($entitasTerpilih ?? old('entitas')) === $kunci)>{{ $s['judul'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm text-gray-600">Berkas CSV (maks. 2 MB)</label>
                        <input type="file" name="berkas" accept=".csv,.txt" class="mt-1 w-full text-sm">
                    </div>
                    <div>
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Periksa berkas</button>
                    </div>
                </form>

                <div class="text-sm">
                    <div class="text-gray-600 mb-1">Unduh templat:</div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1">
                        @foreach ($spek as $kunci => $s)
                            <a href="{{ route('admin.impor.templat', $kunci) }}" class="text-blue-700 hover:underline">{{ $s['judul'] }}</a>
                        @endforeach
                    </div>
                </div>
            </div>

            @if ($hasil)
                @if ($hasil['jumlah_galat'] > 0)
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                        <div class="rounded-md bg-red-50 p-3 text-sm text-red-800">
                            Berkas "{{ $namaBerkas }}" memiliki {{ $hasil['jumlah_galat'] }} kesalahan. Tidak ada data yang diubah.
                            @if ($hasil['jumlah_galat'] > count($hasil['galat']))
                                (Ditampilkan {{ count($hasil['galat']) }} yang pertama.)
                            @endif
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm divide-y divide-gray-200">
                                <thead class="text-left text-gray-600">
                                    <tr>
                                        <th class="py-2 pr-4">Baris</th>
                                        <th class="py-2 pr-4">Kolom</th>
                                        <th class="py-2">Pesan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($hasil['galat'] as $g)
                                        <tr>
                                            <td class="py-2 pr-4">{{ $g['baris'] }}</td>
                                            <td class="py-2 pr-4">{{ $g['kolom'] ?? '-' }}</td>
                                            <td class="py-2">{{ $g['pesan'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="text-xs text-gray-500">Nomor baris dihitung dari baris judul = 1. Perbaiki berkas, lalu unggah ulang.</p>
                    </div>
                @else
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                        <div class="rounded-md bg-green-50 p-3 text-sm text-green-800">
                            Berkas "{{ $namaBerkas }}" valid: {{ $hasil['jumlah'] }} baris
                            ({{ $hasil['baru'] }} baru, {{ $hasil['diperbarui'] }} diperbarui).
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm divide-y divide-gray-200">
                                <thead class="text-left text-gray-600">
                                    <tr>
                                        @foreach (array_keys($spek[$entitasTerpilih]['kolom']) as $kolom)
                                            <th class="py-2 pr-4">{{ $kolom }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($hasil['contoh'] as $baris)
                                        <tr>
                                            @foreach ($baris as $nilai)
                                                <td class="py-2 pr-4">{{ $nilai ?? '-' }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($hasil['jumlah'] > 10)
                            <p class="text-xs text-gray-500">Menampilkan 10 baris pertama dari {{ $hasil['jumlah'] }}.</p>
                        @endif
                        <form method="POST" action="{{ route('admin.impor.simpan') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-green-700 text-white rounded-md text-sm">Simpan ke basis data</button>
                        </form>
                    </div>
                @endif
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3">
                <h3 class="font-semibold text-gray-800">Reset data demo</h3>
                <p class="text-sm text-gray-600">
                    Mengembalikan vendor dan transaksi ke data awal (20 vendor, 60 rantai transaksi) dengan tanggal yang dihitung dari hari ini.
                    Catatan dokumen dan riwayatnya ikut dihapus. Pengguna, pengaturan, dan log tidak berubah.
                </p>
                <form method="POST" action="{{ route('admin.impor.reset') }}" class="flex flex-wrap items-end gap-3">
                    @csrf
                    <div>
                        <label class="block text-sm text-gray-600">Ketik RESET untuk mengonfirmasi</label>
                        <input type="text" name="konfirmasi" autocomplete="off" class="mt-1 border-gray-300 rounded-md shadow-sm">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-red-700 text-white rounded-md text-sm">Reset data demo</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>