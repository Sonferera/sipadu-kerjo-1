<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Agenda Surat Masuk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4">
                    <a href="{{ route('surat-masuk.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow-sm">
                        + Arsipkan Surat Masuk
                    </a>
                </div>

                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Terima</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Info Surat</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Perihal</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">File</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($surats as $s)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm">
                                    {{ \Carbon\Carbon::parse($s->created_at)->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="font-bold text-gray-800">{{ $s->asal_surat }}</div>
                                    <div class="text-xs text-gray-500">No: {{ $s->nomor_surat }}</div>
                                    <div class="text-xs text-gray-400">Tgl Surat: {{ \Carbon\Carbon::parse($s->tanggal_surat)->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="font-semibold">{{ $s->perihal }}</div>
                                    @if($s->keterangan)
                                        <div class="text-xs text-gray-500 italic mt-1">"{{ $s->keterangan }}"</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('surat-masuk.preview', $s->id) }}" target="_blank" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700 inline-flex items-center gap-1" title="Lihat Surat">
                                        Lihat
                                        </a>

                                        <a href="{{ route('surat-masuk.download', $s->id) }}" class="bg-gray-800 text-white px-3 py-1 rounded text-xs hover:bg-gray-900 inline-flex items-center gap-1" title="Unduh File">
                                        Unduh
                                        </a>
                                    </div>
                                </td>

                                
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada surat masuk yang diarsipkan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>