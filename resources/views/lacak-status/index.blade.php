
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Lacak status PO</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Toggle Filter --}}
            <div>
                <input
                    type="checkbox"
                    id="toggle-filter-lacak"
                    class="peer sr-only"
                    @if(request()->hasAny(['q', 'tahap', 'vendor', 'dari', 'sampai', 'urut'])) checked @endif
                >

                <label
                    for="toggle-filter-lacak"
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

                            <form method="GET" action="{{ route('lacak-status.index') }}"
                                class="bg-white border border-gray-200 shadow-sm rounded-xl p-5 space-y-5">

                                {{-- Judul filter --}}
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <div>
                                        <h3 class="text-base font-semibold text-gray-800">
                                            Filter Lacak Status PO
                                        </h3>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Cari dan sesuaikan data berdasarkan nomor dokumen, vendor, tahap, atau tanggal aktivitas.
                                        </p>
                                    </div>
                                </div>

                                <div class="border-t border-gray-100"></div>

                                {{-- Pencarian --}}
                                <div>
                                    <label for="q" class="block text-sm font-medium text-gray-700">
                                        Pencarian
                                    </label>
                                    <input
                                        type="text"
                                        id="q"
                                        name="q"
                                        value="{{ $filter['q'] }}"
                                        placeholder="Masukkan nomor PR, nomor PO, atau nama vendor"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                    >
                                </div>

                                {{-- Filter utama --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                                    <div>
                                        <label for="tahap" class="block text-sm font-medium text-gray-700">
                                            Tahap proses
                                        </label>
                                        <select
                                            id="tahap"
                                            name="tahap"
                                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                        >
                                            <option value="berjalan" @selected($filter['tahap'] === 'berjalan')>
                                                Semua yang berjalan
                                            </option>

                                            @foreach ($daftarTahap as $nama)
                                                <option value="{{ $nama }}" @selected($filter['tahap'] === $nama)>
                                                    {{ $nama }}
                                                </option>
                                            @endforeach

                                            <option value="selesai" @selected($filter['tahap'] === 'selesai')>
                                                Selesai
                                            </option>

                                            <option value="semua" @selected($filter['tahap'] === 'semua')>
                                                Semua tahap
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="vendor" class="block text-sm font-medium text-gray-700">
                                            Vendor
                                        </label>
                                        <select
                                            id="vendor"
                                            name="vendor"
                                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                        >
                                            <option value="">Semua vendor</option>

                                            @foreach ($daftarVendor as $v)
                                                <option value="{{ $v->id }}" @selected((string) $filter['vendor'] === (string) $v->id)>
                                                    {{ $v->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label for="dari" class="block text-sm font-medium text-gray-700">
                                            Tanggal aktivitas dari
                                        </label>
                                        <input
                                            type="date"
                                            id="dari"
                                            name="dari"
                                            value="{{ $filter['dari'] }}"
                                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                        >
                                    </div>

                                    <div>
                                        <label for="sampai" class="block text-sm font-medium text-gray-700">
                                            Sampai tanggal
                                        </label>
                                        <input
                                            type="date"
                                            id="sampai"
                                            name="sampai"
                                            value="{{ $filter['sampai'] }}"
                                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                        >
                                    </div>

                                </div>

                                {{-- Pengurutan dan tombol --}}
                                <div class="border-t border-gray-100 pt-4 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">

                                    <div class="w-full sm:w-56">
                                        <label for="urut" class="block text-sm font-medium text-gray-700">
                                            Urutkan berdasarkan
                                        </label>
                                        <select
                                            id="urut"
                                            name="urut"
                                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                        >
                                            <option value="terbaru" @selected($filter['urut'] === 'terbaru')>
                                                Aktivitas terbaru
                                            </option>
                                            <option value="terlama" @selected($filter['urut'] === 'terlama')>
                                                Aktivitas terlama
                                            </option>
                                        </select>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <a
                                            href="{{ route('lacak-status.index') }}"
                                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                                        >
                                            Atur ulang
                                        </a>

                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#003B5C] text-white text-sm font-medium hover:bg-[#002D46] transition"
                                        >
                                            Terapkan Filter
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-3 text-sm text-red-800">
                    Periksa kembali isian tanggal.
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">No. PR</th>
                            <th class="px-4 py-3">No. PO</th>
                            <th class="px-4 py-3">Vendor</th>
                            <th class="px-4 py-3">Sedang di tahap</th>
                            <th class="px-4 py-3">Tanggal tahap terakhir</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($paginasi as $b)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $b['pr']->no_pr }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $b['po']?->no_po ?? 'Belum terbit' }}</td>
                                <td class="px-4 py-3">{{ $b['vendor']?->nama ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if ($b['selesai'])
                                        <span class="inline-block rounded px-2 py-0.5 text-xs bg-gray-100 text-gray-700">Selesai</span>
                                    @else
                                        <span class="inline-block rounded px-2 py-0.5 text-xs bg-blue-100 text-blue-800">{{ $b['saat_ini'] }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $b['terakhir']?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('lacak-status.show', $b['pr']) }}" class="text-blue-700 hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                    Tidak ada hasil yang cocok dengan pencarian atau filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $paginasi->links() }}

            <p class="text-xs text-gray-500">Data per {{ $dataPer ?? '-' }}. Data contoh, bukan data nyata.</p>
        </div>
    </div>
</x-app-layout>
