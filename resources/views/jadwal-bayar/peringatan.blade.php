<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Peringatan selisih data</h2>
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
            <p class="text-sm text-gray-600">
                Invoice yang jatuh tempo atau status bank garansinya berbeda antara SAP dan Mitraku.
                Koreksi dilakukan di aplikasi sumber, lalu data diimpor ulang.
            </p>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Vendor dan invoice</th>
                            <th class="px-4 py-3">Jenis selisih</th>
                            <th class="px-4 py-3">Jatuh tempo SAP</th>
                            <th class="px-4 py-3">Jatuh tempo Mitraku</th>
                            <th class="px-4 py-3">Bank garansi SAP</th>
                            <th class="px-4 py-3">Bank garansi Mitraku</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($baris as $b)
                            @php
                                $inv = $b['invoice'];
                                $bedaTgl = ! $inv->jatuh_tempo_sap->isSameDay($inv->jatuh_tempo_mitraku);
                                $bedaBg = strtolower(trim((string) $inv->status_bg_sap)) !== strtolower(trim((string) $inv->status_bg_mitraku));
                                $jenis = array_filter([$bedaTgl ? 'Jatuh tempo' : null, $bedaBg ? 'Status bank garansi' : null]);
                            @endphp
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="{{ route('jadwal-bayar.show', $inv) }}" class="text-blue-700 hover:underline">{{ $b['vendor']->nama }}</a>
                                    <div class="text-xs text-gray-500">{{ $inv->no_invoice }} · {{ $inv->mvp->no_mvp }}</div>
                                </td>
                                <td class="px-4 py-3">{{ implode(' dan ', $jenis) }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $inv->jatuh_tempo_sap->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap {{ $bedaTgl ? 'text-purple-700 font-medium' : '' }}">
                                    {{ $inv->jatuh_tempo_mitraku->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-4 py-3">{{ $inv->status_bg_sap ?? '-' }}</td>
                                <td class="px-4 py-3 {{ $bedaBg ? 'text-purple-700 font-medium' : '' }}">{{ $inv->status_bg_mitraku ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-block rounded px-2 py-0.5 text-xs {{ $warnaStatus[$b['hasil']['status']] }}">{{ $b['hasil']['status'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">Tidak ada selisih data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-gray-500">Data per {{ $dataPer ?? '-' }}. Data contoh, bukan data nyata.</p>
        </div>
    </div>
</x-app-layout>