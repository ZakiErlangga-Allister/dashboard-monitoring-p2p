<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Log aktivitas</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            
<form method="GET" action="{{ route('admin.log.index') }}"
    class="bg-white shadow-sm sm:rounded-lg p-5 space-y-5">

    <div>
        <h3 class="text-base font-semibold text-gray-800">
            Filter Log Aktivitas
        </h3>
        <p class="text-sm text-gray-500 mt-1">
            Cari catatan aktivitas berdasarkan aksi, pengguna, dan rentang tanggal.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Aksi
            </label>
            <select name="aksi"
                class="mt-1.5 w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Semua aksi</option>
                @foreach ($daftarAksi as $a)
                    <option value="{{ $a }}" @selected(($filter['aksi'] ?? '') === $a)>
                        {{ $a }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Pengguna
            </label>
            <select name="user"
                class="mt-1.5 w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Semua pengguna</option>
                @foreach ($daftarUser as $u)
                    <option value="{{ $u->id }}"
                        @selected((string) ($filter['user'] ?? '') === (string) $u->id)>
                        {{ $u->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Dari tanggal
            </label>
            <input type="date" name="dari"
                value="{{ $filter['dari'] ?? '' }}"
                class="mt-1.5 w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Sampai tanggal
            </label>
            <input type="date" name="sampai"
                value="{{ $filter['sampai'] ?? '' }}"
                class="mt-1.5 w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

    </div>

    <div class="flex flex-wrap justify-end gap-2 pt-3 border-t border-gray-100">

        <a href="{{ route('admin.log.index') }}"
            class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
            Atur Ulang
        </a>

        <button type="submit"
            class="inline-flex items-center justify-center px-5 py-2 bg-[#003B5C] text-white rounded-lg text-sm font-medium hover:bg-[#002D46] transition">
            Terapkan Filter
        </button>

    </div>

</form>


            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-3 text-sm text-red-800">Periksa kembali isian tanggal.</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Aksi</th>
                            <th class="px-4 py-3">Rincian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($log as $l)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $l->created_at->translatedFormat('d M Y H:i') }}</td>
                                <td class="px-4 py-3">{{ $l->user?->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-block rounded px-2 py-0.5 text-xs {{ $l->aksi === 'login_gagal' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-700' }}">{{ $l->aksi }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $l->rincian }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Tidak ada catatan yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $log->links() }}
        </div>
    </div>
</x-app-layout>