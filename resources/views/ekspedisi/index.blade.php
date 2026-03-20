<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buku Ekspedisi Surat Keluar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- AREA FILTER & TOMBOL CETAK --}}
                <div class="flex flex-col md:flex-row justify-between items-end mb-6 gap-4">
                    
                    {{-- FORM FILTER --}}
                    {{-- Ubah gap-2 jadi gap-4 agar lebih lega --}}
                    <form method="GET" action="{{ route('ekspedisi.index') }}" class="flex gap-4 items-end w-full md:w-auto">
    
    {{-- FILTER BULAN --}}
    <div class="flex flex-col">
        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">Bulan</label>
        <div class="relative">
            {{-- SELECT: Tambahkan bg-white, cursor-pointer, dan relative z-10 --}}
            <select name="bulan" class="appearance-none border border-gray-300 rounded-lg text-sm pl-4 pr-10 py-2 h-10 w-36 cursor-pointer focus:outline-none focus:ring-2 focus:ring-gray-200 focus:border-gray-500 bg-white text-gray-700 font-medium transition shadow-sm relative z-10">
                @for($i=1; $i<=12; $i++)
                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                    </option>
                @endfor
            </select>
            
            {{-- ICON PANAH: Tambahkan style="pointer-events: none;" agar klik tembus --}}
            <div class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 z-20" style="pointer-events: none;">
                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- FILTER TAHUN --}}
    <div class="flex flex-col">
        <label class="block text-xs font-bold text-gray-500 mb-1 uppercase tracking-wider">Tahun</label>
        <div class="relative">
            {{-- SELECT --}}
            <select name="tahun" class="appearance-none border border-gray-300 rounded-lg text-sm pl-4 pr-10 py-2 h-10 w-28 cursor-pointer focus:outline-none focus:ring-2 focus:ring-gray-200 focus:border-gray-500 bg-white text-gray-700 font-medium transition shadow-sm relative z-10">
                @for($y=date('Y'); $y>=2024; $y--)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            
            {{-- ICON PANAH --}}
            <div class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 z-20" style="pointer-events: none;">
                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- TOMBOL FILTER --}}
    <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-bold hover:bg-gray-700 h-10 transition shadow-md hover:shadow-lg flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
        </svg>
        Filter
    </button>
</form>

                    {{-- TOMBOL CETAK --}}
                    <a href="{{ route('ekspedisi.cetak', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="bg-red-600 text-white px-4 py-2 rounded text-sm font-bold hover:bg-red-700 flex items-center gap-2 h-[38px] shadow-sm transition">
                        <span>🖨️</span> Cetak Buku Ekspedisi
                    </a>
                </div>

                {{-- TABEL --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Tgl Keluar</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">No. Surat</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Perihal / Jenis</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Ditujukan Kepada</th>
                                <th class="px-4 py-3 text-left text-xs font-bold text-gray-600 uppercase">Ket. Wilayah</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 text-sm">
                            @forelse($data as $d)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $d->updated_at->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 font-mono font-bold text-blue-600">
                                    {{ $d->no_surat }}
                                </td>
                                <td class="px-4 py-3 uppercase text-xs font-semibold">
                                    {{ str_replace('_', ' ', $d->jenis_surat) }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-gray-700">
                                        {{ $d->penduduk->nama ?? '⚠️ Penduduk Terhapus' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        NIK: {{ $d->penduduk->nik ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">
                                    RT {{ $d->penduduk->no_rt ?? '-' }} / RW {{ $d->penduduk->no_rw ?? '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-500 italic">
                                    Tidak ada data surat keluar pada periode ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>