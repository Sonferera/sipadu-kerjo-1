<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Administrasi Rapat & Keputusan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <a href="{{ route('rapat.create') }}" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700">+ Buat Notulen Baru</a>
                </div>

                <table class="min-w-full divide-y divide-gray-200 border">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-bold uppercase">Tanggal</th>
                            <th class="px-4 py-2 text-left text-xs font-bold uppercase">Agenda / Jenis</th>
                            <th class="px-4 py-2 text-left text-xs font-bold uppercase">Status</th>
                            <th class="px-4 py-2 text-center text-xs font-bold uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($rapats as $r)
                        <tr>
                            <td class="px-4 py-3">{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="font-bold">{{ $r->agenda_utama }}</div>
                                <div class="text-xs text-gray-500">{{ $r->jenis_rapat }} | Pimpinan: {{ $r->pimpinan_rapat }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @if($r->status == 'final')
                                    <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded">FINAL 🔒</span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded">DRAFT 📝</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center flex justify-center gap-2">
                                <a href="{{ route('rapat.edit', $r->id) }}" class="text-blue-600 hover:underline text-sm">Kelola</a>
                                @if($r->status == 'final')
                                    <a href="{{ route('rapat.cetak', $r->uuid) }}" target="_blank" class="text-red-600 hover:underline text-sm">🖨️ PDF</a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada data rapat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>