<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    @php
        $warnaStatus = [
            'Siap bayar' => 'bg-green-100 text-green-800',
            'Menunggu tanda tangan' => 'bg-blue-100 text-blue-800',
            'Tertahan' => 'bg-yellow-100 text-yellow-800',
            'Dibayar' => 'bg-gray-100 text-gray-700',
        ];
        $warnaLabel = [
            'Terlambat' => 'bg-red-100 text-red-800',
            'Mendekati jatuh tempo' => 'bg-orange-100 text-orange-800',
            'Selisih data' => 'bg-purple-100 text-purple-800',
        ];
    @endphp

<div class="py-8">

    @if (auth()->user()->peran === 'pengguna_umum')

        {{-- DASHBOARD PENGGUNA UMUM --}}
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-xl font-semibold text-gray-800">
                    Lacak Pesanan Anda
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Masukkan nomor PR atau PO untuk melihat perkembangan pesanan Anda.
                </p>

                <form method="GET" action="{{ route('dashboard') }}"
                      class="mt-5 flex flex-col sm:flex-row gap-3">

                    <input
                        type="text"
                        name="q"
                        value="{{ $nomor }}"
                        placeholder="Contoh: PR-260001 atau PO-4500100001"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        required
                    >

                    <button
                        type="submit"
                        class="shrink-0 px-6 py-2 rounded-md text-white text-sm font-medium"
                        style="background-color: #003B5C;"
                    >
                        Lacak Pesanan
                    </button>

                    @if ($nomor !== '')
                        <a
                            href="{{ route('dashboard') }}"
                            class="shrink-0 px-5 py-2 rounded-md border border-gray-300 text-gray-700 text-sm text-center hover:bg-gray-50"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                @error('q')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if ($nomor !== '')

                @if ($pelacakan)

                    {{-- RINGKASAN PESANAN --}}
                    <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">
                                    Informasi Pesanan
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Berikut perkembangan transaksi yang Anda cari.
                                </p>
                            </div>

                            @if ($pelacakan['selesai'])
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Pesanan selesai
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    Sedang berjalan
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

                            <div>
                                <p class="text-gray-500">Nomor PR</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $pelacakan['no_pr'] }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Nomor PO</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $pelacakan['no_po'] }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Jenis PR</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $pelacakan['jenis'] }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Vendor</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $pelacakan['vendor'] }}
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- STATUS PESANAN --}}
                    <div class="bg-white rounded-lg shadow-sm p-6">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Riwayat Perjalanan Pesanan
                        </h3>

                        <p class="text-sm text-gray-500 mt-1 mb-6">
                            Posisi pesanan saat ini:
                            <span class="font-semibold text-blue-800">
                                {{ $pelacakan['saat_ini'] }}
                            </span>
                        </p>

                        <div class="space-y-0">

                            @foreach ($pelacakan['garis'] as $t)

                                <div class="flex gap-4">

                                    {{-- PENANDA TIMELINE --}}
                                    <div class="flex flex-col items-center">

                                        @if ($t['status'] === 'Selesai')
                                            <div class="w-8 h-8 rounded-full bg-green-100 text-green-700 flex items-center justify-center">
                                                ✓
                                            </div>
                                        @elseif ($t['status'] === 'Berjalan')
                                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                                                {{ $t['no'] }}
                                            </div>
                                        @else
                                            <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center">
                                                {{ $t['no'] }}
                                            </div>
                                        @endif

                                        @if (!$loop->last)
                                            <div class="w-0.5 h-12 bg-gray-200"></div>
                                        @endif

                                    </div>

                                    {{-- INFORMASI TAHAP --}}
                                    <div class="flex-1 pb-8">

                                        <div class="flex flex-wrap items-center justify-between gap-2">

                                            <h4 class="font-semibold text-gray-800">
                                                {{ $t['nama'] }}
                                            </h4>

                                            @if ($t['status'] === 'Selesai')
                                                <span class="text-xs px-2 py-1 rounded bg-green-100 text-green-800">
                                                    Selesai
                                                </span>
                                            @elseif ($t['status'] === 'Berjalan')
                                                <span class="text-xs px-2 py-1 rounded bg-blue-100 text-blue-800">
                                                    Sedang diproses
                                                </span>
                                            @else
                                                <span class="text-xs px-2 py-1 rounded bg-gray-100 text-gray-500">
                                                    Menunggu
                                                </span>
                                            @endif

                                        </div>

                                        <div class="mt-1 text-sm text-gray-500">
                                            @if ($t['tanggal'])
                                                Tanggal: {{ $t['tanggal'] }}
                                            @else
                                                Belum ada tanggal aktivitas.
                                            @endif
                                        </div>

                                        @if ($t['dokumen'])
                                            <div class="mt-1 text-xs text-gray-400">
                                                Nomor dokumen: {{ $t['dokumen'] }}
                                            </div>
                                        @endif

                                    </div>

                                </div>

                            @endforeach

                        </div>
                    </div>

                @else

                    <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                        <div class="text-gray-400 text-4xl mb-3">
                            <span aria-hidden="true">⌕</span>
                        </div>

                        <h3 class="font-semibold text-gray-800">
                            Pesanan tidak ditemukan
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Nomor PR atau PO yang Anda masukkan tidak ditemukan.
                            Periksa kembali nomor pesanan Anda.
                        </p>
                    </div>

                @endif

            @else

                <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                    <div class="text-4xl mb-3">📦</div>

                    <h3 class="font-semibold text-gray-800">
                        Siap melacak pesanan?
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Masukkan nomor PR atau PO pada kolom di atas untuk melihat
                        posisi dan perkembangan pesanan Anda.
                    </p>
                </div>

            @endif

            <p class="text-xs text-gray-500">
                Informasi status mengikuti data transaksi yang tercatat dalam sistem.
            </p>

        </div>

    @else

        {{-- DASHBOARD LAMA ADMIN DAN STAF KEUANGAN --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <section>
                <h3 class="text-sm font-semibold text-gray-600 mb-3">PO yang sedang berjalan, per tahap</h3>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @foreach ($kartuTahap as $kartu)
                        <a href="{{ route('lacak-status.index', ['tahap' => $kartu['nama']]) }}"
                           class="bg-white shadow-sm sm:rounded-lg p-4 hover:ring-2 hover:ring-blue-300">
                            <div class="text-sm text-gray-500">{{ $kartu['nama'] }}</div>
                            <div class="text-2xl font-semibold">{{ $kartu['jumlah'] }}</div>
                        </a>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-gray-500">
                    Nama tahap adalah tahap yang sedang berjalan. Contoh: "PO terbit" berarti PR sudah disetujui dan PO belum terbit.
                </p>
            </section>

            @if ($ringkasan)
                <section>
                    <h3 class="text-sm font-semibold text-gray-600 mb-3">Jadwal pembayaran</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="{{ route('jadwal-bayar.index', ['dari' => $tanggal['hari_ini'], 'sampai' => $tanggal['hari_ini']]) }}"
                           class="bg-white shadow-sm sm:rounded-lg p-4 hover:ring-2 hover:ring-blue-300">
                            <div class="text-sm text-gray-500">Jatuh tempo hari ini</div>
                            <div class="text-2xl font-semibold">{{ $ringkasan['hari_ini'] }}</div>
                        </a>
                        <a href="{{ route('jadwal-bayar.index', ['dari' => $tanggal['hari_ini'], 'sampai' => $tanggal['tujuh_hari']]) }}"
                           class="bg-white shadow-sm sm:rounded-lg p-4 hover:ring-2 hover:ring-blue-300">
                            <div class="text-sm text-gray-500">Dalam 7 hari (termasuk hari ini)</div>
                            <div class="text-2xl font-semibold">{{ $ringkasan['tujuh_hari'] }}</div>
                        </a>
                        <a href="{{ route('jadwal-bayar.index', ['sampai' => $tanggal['kemarin']]) }}"
                           class="bg-white shadow-sm sm:rounded-lg p-4 hover:ring-2 hover:ring-blue-300">
                            <div class="text-sm text-gray-500">Terlambat</div>
                            <div class="text-2xl font-semibold text-red-700">{{ $ringkasan['terlambat'] }}</div>
                        </a>
                        <a href="{{ route('jadwal-bayar.peringatan') }}"
                           class="bg-white shadow-sm sm:rounded-lg p-4 hover:ring-2 hover:ring-blue-300">
                            <div class="text-sm text-gray-500">Peringatan selisih data</div>
                            <div class="text-2xl font-semibold text-purple-700">{{ $ringkasan['peringatan'] }}</div>
                            <div class="text-xs text-gray-400">Lihat daftar selisih</div>
                        </a>
                    </div>
                </section>

                <section>
                    <h3 class="text-sm font-semibold text-gray-600 mb-3">Perlu tindakan hari ini</h3>
                    <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-left text-gray-600">
                                <tr>
                                    <th class="px-4 py-3">Jatuh tempo</th>
                                    <th class="px-4 py-3">Vendor dan MVP</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($perluTindakan as $b)
                                    <tr>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            {{ $b['invoice']->jatuh_tempo_sap->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ $b['invoice']->purchaseOrder->vendor->nama }}
                                            <div class="text-xs text-gray-500">{{ $b['invoice']->mvp->no_mvp }}</div>
                                        </td>
                                        <td class="px-4 py-3 space-y-1">
                                            <span class="inline-block rounded px-2 py-0.5 text-xs {{ $warnaStatus[$b['hasil']['status']] }}">{{ $b['hasil']['status'] }}</span>
                                            @foreach ($b['hasil']['label'] as $label)
                                                <span class="inline-block rounded px-2 py-0.5 text-xs {{ $warnaLabel[$label] }}">{{ $label }}</span>
                                            @endforeach
                                        </td>
                                        <td class="px-4 py-3">
                                            <a href="{{ route('jadwal-bayar.show', $b['invoice']) }}" class="text-blue-700 hover:underline">Buka</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                            Tidak ada invoice yang terlambat atau jatuh tempo hari ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            <p class="text-xs text-gray-500">Data contoh, bukan data nyata.</p>
        </div>
        @endif
    </div>
</x-app-layout>