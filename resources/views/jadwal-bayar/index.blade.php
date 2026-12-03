
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jadwal bayar</h2>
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
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Jatuh tempo hari ini</div>
                    <div class="text-2xl font-semibold">{{ $ringkasan['hari_ini'] }} invoice</div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Siap bayar</div>
                    <div class="text-2xl font-semibold">{{ $ringkasan['siap_bayar'] }}</div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Perlu tindakan</div>
                    <div class="text-2xl font-semibold">{{ $ringkasan['perlu_tindakan'] }}</div>
                </div>
            </div>

            {{-- Toggle Filter --}}
            <div>
                <input
                    type="checkbox"
                    id="toggle-filter-jadwal"
                    class="peer sr-only"
                    @if(request()->hasAny(['dari', 'sampai', 'bank', 'status', 'cari'])) checked @endif
                >

                <label
                    for="toggle-filter-jadwal"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-semibold text-gray-700 hover:bg-gray-50 cursor-pointer transition"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 text-[#003B5C]"
                        fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6h16M7 12h10m-7 6h4" />
                    </svg>

                    Filter

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4 ml-1 transition-transform duration-300"
                        fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m19 9-7 7-7-7" />
                    </svg>
                </label>

                {{-- Panel Filter dengan animasi --}}
                <div class="grid grid-rows-[0fr] opacity-0 peer-checked:grid-rows-[1fr] peer-checked:opacity-100 transition-all duration-500 ease-in-out">
                    <div class="overflow-hidden">
                        <div class="pt-4">

                            <form method="GET" action="{{ route('jadwal-bayar.index') }}"
                                class="bg-white shadow-sm sm:rounded-lg p-5 space-y-5">

                                <div>
                                    <h3 class="text-base font-semibold text-gray-800">
                                        Filter Jadwal Bayar
                                    </h3>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Cari jadwal pembayaran berdasarkan tanggal jatuh tempo, bank, status, atau informasi invoice.
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">
                                            Jatuh tempo dari
                                        </label>
                                        <input type="date" name="dari"
                                            value="{{ $filter['dari'] }}"
                                            class="mt-1.5 w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">
                                            Sampai tanggal
                                        </label>
                                        <input type="date" name="sampai"
                                            value="{{ $filter['sampai'] }}"
                                            class="mt-1.5 w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">
                                            Bank
                                        </label>
                                        <select name="bank"
                                            class="mt-1.5 w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="">Semua bank</option>
                                            @foreach ($daftarBank as $b)
                                                <option value="{{ $b }}" @selected($filter['bank'] === $b)>
                                                    {{ $b }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">
                                            Status
                                        </label>
                                        <select name="status"
                                            class="mt-1.5 w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="belum_dibayar" @selected($filter['status'] === 'belum_dibayar')>
                                                Belum dibayar
                                            </option>
                                            @foreach ($daftarStatus as $s)
                                                <option value="{{ $s }}" @selected($filter['status'] === $s)>
                                                    {{ $s }}
                                                </option>
                                            @endforeach
                                            <option value="semua" @selected($filter['status'] === 'semua')>
                                                Semua
                                            </option>
                                        </select>
                                    </div>

                                    <div class="md:col-span-2 xl:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">
                                            Cari
                                        </label>
                                        <input type="text" name="cari"
                                            value="{{ $filter['cari'] }}"
                                            placeholder="Vendor, invoice, MVP, lokasi"
                                            class="mt-1.5 w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                </div>

                                <div class="flex flex-wrap justify-between items-center gap-3 pt-3 border-t border-gray-100">

                                    <a href="{{ route('jadwal-bayar.ekspor', request()->query()) }}"
                                        class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                                        Ekspor CSV
                                    </a>

                                    <div class="flex flex-wrap gap-2">

                                        <a href="{{ route('jadwal-bayar.index') }}"
                                            class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                                            Atur Ulang
                                        </a>

                                        <button type="submit"
                                            class="inline-flex items-center justify-center px-5 py-2 bg-[#003B5C] text-white rounded-lg text-sm font-medium hover:bg-[#002D46] transition">
                                            Terapkan Filter
                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full table-fixed divide-y divide-gray-200 text-sm">

                        <thead class="bg-gray-50 text-left text-gray-600">
                            <tr>
                                <th class="w-[13%] px-4 py-4 font-semibold">Jatuh Tempo</th>
                                <th class="w-[21%] px-4 py-4 font-semibold">Vendor dan MVP</th>
                                <th class="w-[10%] px-4 py-4 font-semibold">Bank</th>
                                <th class="w-[12%] px-4 py-4 font-semibold">Kelengkapan</th>
                                <th class="w-[29%] px-4 py-4 font-semibold">Status</th>
                                <th class="w-[15%] px-4 py-4 font-semibold">Lokasi Arsip</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($baris as $b)
                                @php
                                    $inv = $b['invoice'];
                                    $h = $b['hasil'];
                                @endphp

                                <tr class="hover:bg-gray-50/70 transition-colors">

                                    <td class="px-4 py-4 align-top whitespace-nowrap text-gray-700">
                                        {{ $inv->jatuh_tempo_sap->translatedFormat('d M Y') }}
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <a href="{{ route('jadwal-bayar.show', $inv) }}"
                                            class="font-medium text-blue-700 hover:text-blue-900 hover:underline">
                                            {{ $b['vendor']->nama }}
                                        </a>

                                        <div class="mt-1 text-xs text-gray-500 leading-relaxed">
                                            {{ $inv->no_invoice }}
                                            <span class="text-gray-300">·</span>
                                            {{ $inv->mvp->no_mvp }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 align-top text-gray-700">
                                        {{ $b['vendor']->bank_penerima }}
                                    </td>

                                    <td class="px-4 py-4 align-top whitespace-nowrap text-gray-700">
                                        {{ $h['kelengkapan'] }} dari 4
                                    </td>

                                    <td class="px-4 py-4 align-top">
                                        <div class="flex flex-wrap items-center gap-1.5">

                                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium {{ $warnaStatus[$h['status']] }}">
                                                {{ $h['status'] }}
                                            </span>

                                            @foreach ($h['label'] as $label)
                                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium {{ $warnaLabel[$label] }}">
                                                    {{ $label }}
                                                </span>
                                            @endforeach

                                        </div>

                                        @if ($h['status'] === 'Tertahan')
                                            <div class="mt-2 text-xs text-gray-500 leading-relaxed">
                                                Belum ada: {{ implode(', ', $h['kurang']) }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 align-top text-gray-700 break-words">
                                        {{ $inv->catatanDokumen?->lokasi_arsip ?? '-' }}
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                        Tidak ada invoice yang cocok dengan filter.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            <p class="text-xs text-gray-500">Data per {{ $dataPer ?? '-' }}. Data contoh, bukan data nyata.</p>
        </div>
    </div>
</x-app-layout>
