
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Selisih Data
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Pemantauan perbedaan informasi transaksi antara SAP dan MitraKu.
            </p>
        </div>
    </x-slot>

    @php
        $warnaStatus = [
            'Siap bayar' => 'bg-green-100 text-green-800',
            'Menunggu tanda tangan' => 'bg-blue-100 text-blue-800',
            'Tertahan' => 'bg-yellow-100 text-yellow-800',
            'Dibayar' => 'bg-gray-100 text-gray-700',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Pengantar halaman --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-base font-semibold text-gray-800">
                    Pemantauan Selisih Data
                </h3>

                <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                    Halaman ini menampilkan transaksi yang memiliki perbedaan
                    informasi antara SAP dan MitraKu. Periksa nilai dari kedua
                    sumber sebelum melakukan tindak lanjut.
                </p>

                <div class="mt-3 flex items-start gap-2 text-sm text-blue-800 bg-blue-50 border border-blue-100 rounded-lg p-3">
                    <span class="font-semibold">Informasi:</span>
                    <span>
                        Data yang ditampilkan merupakan hasil impor. Sistem
                        tidak mengubah data secara langsung pada SAP maupun MitraKu.
                    </span>
                </div>
            </div>

            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">
                        Total transaksi berselisih
                    </p>

                    <div class="flex items-center justify-between mt-3">
                        <h3 class="text-3xl font-bold text-gray-800">
                            {{ $ringkasan['total'] }}
                        </h3>

                        <div class="w-11 h-11 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-gray-500 mt-2">
                        Jumlah transaksi dengan minimal satu perbedaan.
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">
                        Perbedaan tanggal jatuh tempo
                    </p>

                    <div class="flex items-center justify-between mt-3">
                        <h3 class="text-3xl font-bold text-gray-800">
                            {{ $ringkasan['jatuh_tempo'] }}
                        </h3>

                        <div class="w-11 h-11 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-gray-500 mt-2">
                        Tanggal SAP dan MitraKu tidak sama.
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <p class="text-sm text-gray-500">
                        Perbedaan status bank garansi
                    </p>

                    <div class="flex items-center justify-between mt-3">
                        <h3 class="text-3xl font-bold text-gray-800">
                            {{ $ringkasan['bank_garansi'] }}
                        </h3>

                        <div class="w-11 h-11 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-6 h-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2"
                                    d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-gray-500 mt-2">
                        Status bank garansi dari kedua sumber berbeda.
                    </p>
                </div>

            </div>

            {{-- Daftar transaksi --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="p-5 border-b border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-gray-800 text-lg">
                                Transaksi yang Perlu Diperiksa
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Periksa detail perbedaan informasi pada setiap transaksi.
                            </p>
                        </div>

                        <span class="text-sm text-gray-500">
                            {{ $baris->count() }} transaksi ditampilkan
                        </span>
                    </div>

                    {{-- Pencarian dan filter --}}
                    <form method="GET"
                        action="{{ route('jadwal-bayar.peringatan') }}"
                        class="mt-5 flex flex-col md:flex-row gap-3">

                        <div class="flex-1">
                            <label for="cari"
                                class="block text-xs font-medium text-gray-600 mb-1">
                                Cari transaksi
                            </label>

                            <input
                                type="text"
                                id="cari"
                                name="cari"
                                value="{{ $cari }}"
                                placeholder="Vendor, nomor invoice, atau nomor MVP..."
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="w-full md:w-64">
                            <label for="jenis"
                                class="block text-xs font-medium text-gray-600 mb-1">
                                Jenis selisih
                            </label>

                            <select
                                id="jenis"
                                name="jenis"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                                <option value="semua"
                                    @selected($jenisFilter === 'semua')>
                                    Semua jenis selisih
                                </option>

                                <option value="jatuh_tempo"
                                    @selected($jenisFilter === 'jatuh_tempo')>
                                    Tanggal jatuh tempo
                                </option>

                                <option value="bank_garansi"
                                    @selected($jenisFilter === 'bank_garansi')>
                                    Status bank garansi
                                </option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit"
                                class="px-5 py-2.5 rounded-lg bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium">
                                Terapkan
                            </button>

                            <a href="{{ route('jadwal-bayar.peringatan') }}"
                                class="px-4 py-2.5 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 text-sm">
                                Atur ulang
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Tabel transaksi --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200 text-sm">

                        <thead class="bg-gray-50">
                            <tr class="text-left text-gray-600">
                                <th class="px-5 py-3 font-semibold">
                                    Vendor dan Invoice
                                </th>

                                <th class="px-5 py-3 font-semibold">
                                    Jenis Selisih
                                </th>

                                <th class="px-5 py-3 font-semibold">
                                    Perbandingan Data
                                </th>

                                <th class="px-5 py-3 font-semibold">
                                    Status Invoice
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($baris as $b)

                                @php
                                    $inv = $b['invoice'];

                                    $status = $b['hasil']['status'];

                                    $tanggalSap = $inv->jatuh_tempo_sap;
                                    $tanggalMitraku = $inv->jatuh_tempo_mitraku;

                                    $bgSap = $inv->status_bg_sap;
                                    $bgMitraku = $inv->status_bg_mitraku;
                                @endphp

                                <tr class="hover:bg-gray-50 align-top">

                                    {{-- Vendor --}}
                                    <td class="px-5 py-4 min-w-52">
                                        <p class="font-semibold text-gray-800">
                                            {{ $b['vendor']->nama }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1">
                                            Invoice: {{ $inv->no_invoice }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            MVP: {{ $inv->mvp->no_mvp }}
                                        </p>
                                    </td>

                                    {{-- Jenis selisih --}}
                                    <td class="px-5 py-4 min-w-48">
                                        <div class="space-y-2">

                                            @if ($b['beda_tgl'])
                                                <span class="inline-flex rounded-full bg-orange-50 text-orange-700 px-2.5 py-1 text-xs font-medium">
                                                    Tanggal jatuh tempo
                                                </span>
                                            @endif

                                            @if ($b['beda_bg'])
                                                <span class="inline-flex rounded-full bg-purple-50 text-purple-700 px-2.5 py-1 text-xs font-medium">
                                                    Bank garansi
                                                </span>
                                            @endif

                                        </div>
                                    </td>

                                    {{-- Perbandingan data --}}
                                    <td class="px-5 py-4 min-w-72">
                                        <div class="space-y-3">

                                            @if ($b['beda_tgl'])
                                                <div>
                                                    <p class="text-xs font-semibold text-gray-700 mb-2">
                                                        Tanggal jatuh tempo
                                                    </p>

                                                    <div class="grid grid-cols-2 gap-2">

                                                        <div class="bg-gray-50 rounded-lg p-2">
                                                            <p class="text-xs text-gray-500">
                                                                SAP
                                                            </p>

                                                            <p class="font-medium text-gray-800 mt-1">
                                                                {{ $tanggalSap?->translatedFormat('d M Y') ?? 'Tidak tersedia' }}
                                                            </p>
                                                        </div>

                                                        <div class="bg-orange-50 rounded-lg p-2">
                                                            <p class="text-xs text-gray-500">
                                                                MitraKu
                                                            </p>

                                                            <p class="font-semibold text-orange-700 mt-1">
                                                                {{ $tanggalMitraku?->translatedFormat('d M Y') ?? 'Tidak tersedia' }}
                                                            </p>
                                                        </div>

                                                    </div>

                                                    @if ($b['selisih_hari'] !== null)
                                                        <p class="text-xs text-orange-700 mt-2">
                                                            Perbedaan: {{ $b['selisih_hari'] }} hari.
                                                        </p>
                                                    @else
                                                        <p class="text-xs text-orange-700 mt-2">
                                                            Salah satu sumber belum memiliki tanggal.
                                                        </p>
                                                    @endif
                                                </div>
                                            @endif

                                            @if ($b['beda_bg'])
                                                <div>
                                                    <p class="text-xs font-semibold text-gray-700 mb-2">
                                                        Status bank garansi
                                                    </p>

                                                    <div class="grid grid-cols-2 gap-2">

                                                        <div class="bg-gray-50 rounded-lg p-2">
                                                            <p class="text-xs text-gray-500">
                                                                SAP
                                                            </p>

                                                            <p class="font-medium text-gray-800 mt-1">
                                                                {{ $bgSap ?: 'Tidak tersedia' }}
                                                            </p>
                                                        </div>

                                                        <div class="bg-purple-50 rounded-lg p-2">
                                                            <p class="text-xs text-gray-500">
                                                                MitraKu
                                                            </p>

                                                            <p class="font-semibold text-purple-700 mt-1">
                                                                {{ $bgMitraku ?: 'Tidak tersedia' }}
                                                            </p>
                                                        </div>

                                                    </div>
                                                </div>
                                            @endif

                                        </div>
                                    </td>

                                    {{-- Status invoice --}}
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $warnaStatus[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $status }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center">

                                        <div class="flex flex-col items-center">
                                            <div class="w-12 h-12 rounded-full bg-green-50 text-green-600 flex items-center justify-center mb-3">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="w-6 h-6" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </div>

                                            <p class="font-semibold text-gray-800">
                                                Tidak ada selisih data ditemukan
                                            </p>

                                            <p class="text-sm text-gray-500 mt-1">
                                                Tidak ditemukan transaksi yang sesuai dengan pencarian atau filter.
                                            </p>
                                        </div>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Petunjuk pemeriksaan --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">

                <h3 class="font-semibold text-gray-800">
                    Apa yang perlu dilakukan?
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Ikuti langkah berikut apabila menemukan perbedaan informasi.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">

                    <div class="flex gap-3">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center font-semibold text-sm">
                            1
                        </div>

                        <div>
                            <p class="font-medium text-gray-800 text-sm">
                                Periksa informasi
                            </p>

                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                Bandingkan nilai transaksi pada SAP dan MitraKu
                                dengan informasi dokumen pendukung.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center font-semibold text-sm">
                            2
                        </div>

                        <div>
                            <p class="font-medium text-gray-800 text-sm">
                                Lakukan pemeriksaan
                            </p>

                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                Pastikan informasi yang benar dan lakukan
                                koreksi melalui aplikasi sumber yang sesuai.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-50 text-blue-700 flex items-center justify-center font-semibold text-sm">
                            3
                        </div>

                        <div>
                            <p class="font-medium text-gray-800 text-sm">
                                Perbarui data
                            </p>

                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                Impor ulang data agar hasil perbandingan
                                mencerminkan informasi terbaru.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Informasi tanggal data --}}
            <div class="flex flex-col sm:flex-row sm:justify-between gap-2 text-xs text-gray-500">
                <p>
                    Data per {{ $dataPer ?? '-' }}.
                    Data contoh untuk keperluan demonstrasi.
                </p>

                <p>
                    Sumber perbandingan: SAP dan MitraKu.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
