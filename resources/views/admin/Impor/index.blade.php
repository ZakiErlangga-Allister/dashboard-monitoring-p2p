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

                
<div class="border-t border-gray-100 pt-5 space-y-3">

    <div>
        <h4 class="text-sm font-semibold text-gray-800">
            Unduh Templat CSV
        </h4>
        <p class="text-xs text-gray-500 mt-1">
            Gunakan templat sesuai jenis data yang ingin diimpor.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">

        @foreach ($spek as $kunci => $s)
            <div class="flex items-center justify-between gap-3 border border-gray-200 rounded-lg p-3 hover:border-blue-300 hover:bg-blue-50/40 transition">

                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 text-blue-700"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 16V4m0 12-4-4m4 4 4-4M4 20h16" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">
                            {{ $s['judul'] }}
                        </p>
                        <p class="text-xs text-gray-500">
                            Format CSV
                        </p>
                    </div>
                </div>

                <a href="{{ route('admin.impor.templat', $kunci) }}"
                    class="flex-shrink-0 inline-flex items-center gap-1 text-xs font-semibold text-blue-700 hover:text-blue-900">
                    Unduh
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4"
                        fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M7 17 17 7M7 7h10v10" />
                    </svg>
                </a>

            </div>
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