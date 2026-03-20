<x-app-layout>
    {{-- 1. LOAD SWEETALERT --}}
    <x-slot name="head">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Notulen Rapat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- TOMBOL KEMBALI --}}
            <div class="mb-4">
                <a href="{{ route('rapat.index') }}" class="text-blue-600 hover:text-blue-800 font-bold">&larr; Kembali ke Daftar Rapat</a>
            </div>

            {{-- ALERT SUKSES --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- KOLOM KIRI: INFO DASAR RAPAT --}}
                <div class="md:col-span-1 space-y-6">
                    <div class="bg-white p-6 shadow-sm rounded-lg border-l-4 border-blue-500">
                        <h3 class="font-bold text-lg mb-2">{{ $rapat->agenda_utama }}</h3>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p>📅 {{ \Carbon\Carbon::parse($rapat->tanggal)->format('d F Y') }}</p>
                            <p>⏰ {{ $rapat->waktu_mulai }} WIB</p>
                            <p>📍 {{ $rapat->tempat }}</p>
                            <p>🎤 {{ $rapat->pimpinan_rapat }}</p>
                        </div>
                        <div class="mt-4 pt-4 border-t">
                            <span class="px-2 py-1 rounded text-xs font-bold {{ $rapat->status == 'final' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                STATUS: {{ strtoupper($rapat->status) }}
                            </span>
                        </div>
                    </div>

                    {{-- FORM TAMBAH PESERTA --}}
                    <div class="bg-white p-6 shadow-sm rounded-lg">
                        <h4 class="font-bold border-b pb-2 mb-4">👥 Daftar Hadir</h4>
                        
                        {{-- Form Tambah Peserta (Tetap Biasa) --}}
                        @if($rapat->status != 'final')
                        <form action="{{ route('rapat.peserta.store', $rapat->id) }}" method="POST" class="mb-4">
                            @csrf
                            <div class="flex gap-2">
                                <input type="text" name="nama" class="w-full border rounded text-sm p-2" placeholder="Nama Peserta..." required>
                                <button class="bg-blue-600 text-white px-3 py-2 rounded text-sm font-bold">+</button>
                            </div>
                        </form>
                        @endif

                        <ul class="divide-y text-sm max-h-60 overflow-y-auto">
                            @forelse($rapat->pesertas as $p)
                                <li class="py-2 flex justify-between items-center">
                                    <span>{{ $p->nama }}</span>
                                    
                                    @if($rapat->status != 'final')
                                        {{-- FORM HAPUS PESERTA DENGAN SWEETALERT --}}
                                        <form id="form-hapus-peserta-{{ $p->id }}" action="{{ route('rapat.peserta.delete', $p->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            {{-- Ubah button jadi type="button" dan panggil fungsi JS --}}
                                            <button type="button" onclick="konfirmasiHapusPeserta({{ $p->id }}, '{{ $p->nama }}')" class="text-red-500 hover:text-red-700 text-xs font-bold">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </li>
                            @empty
                                <li class="text-gray-400 text-center italic py-2">Belum ada peserta</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                {{-- KOLOM KANAN: ISI NOTULEN & KEPUTUSAN --}}
                <div class="md:col-span-2 space-y-6">
                    
                    {{-- 1. EDITOR NOTULEN --}}
                    <div class="bg-white p-6 shadow-sm rounded-lg">
                        <h4 class="font-bold border-b pb-2 mb-4">📝 Jalannya Rapat (Pembahasan)</h4>
                        <form action="{{ route('rapat.update', $rapat->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <textarea name="isi_pembahasan" rows="10" class="w-full border-gray-300 rounded shadow-sm" {{ $rapat->status == 'final' ? 'disabled' : '' }}>{{ $rapat->isi_pembahasan }}</textarea>
                            
                            @if($rapat->status != 'final')
                            <div class="mt-2 text-right">
                                <button class="bg-gray-800 text-white px-4 py-2 rounded text-sm font-bold hover:bg-gray-700">Simpan Notulen</button>
                            </div>
                            @endif
                        </form>
                    </div>

                    {{-- 2. KEPUTUSAN / KESIMPULAN --}}
                    <div class="bg-white p-6 shadow-sm rounded-lg">
                        <h4 class="font-bold border-b pb-2 mb-4">🔨 Keputusan / Kesepakatan</h4>
                        
                        @if($rapat->status != 'final')
                        <form action="{{ route('rapat.keputusan.store', $rapat->id) }}" method="POST" class="mb-6 flex gap-2">
                            @csrf
                            <input type="text" name="isi_keputusan" class="w-full border rounded p-2" placeholder="Tulis poin keputusan..." required>
                            <button class="bg-green-600 text-white px-4 py-2 rounded font-bold hover:bg-green-700">Tambah</button>
                        </form>
                        @endif

                        <table class="min-w-full border text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 border text-left w-10">No</th>
                                    <th class="px-4 py-2 border text-left">Isi Keputusan</th>
                                    @if($rapat->status != 'final') <th class="px-4 py-2 border text-center w-20">Aksi</th> @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rapat->keputusans as $index => $k)
                                <tr>
                                    <td class="px-4 py-2 border text-center">{{ $index + 1 }}</td>
                                    <td class="px-4 py-2 border">{{ $k->isi_keputusan }}</td>
                                    
                                    @if($rapat->status != 'final')
                                    <td class="px-4 py-2 border text-center">
                                        {{-- FORM HAPUS KEPUTUSAN DENGAN SWEETALERT --}}
                                        <form id="form-hapus-keputusan-{{ $k->id }}" action="{{ route('rapat.keputusan.delete', $k->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="konfirmasiHapusKeputusan({{ $k->id }})" class="text-red-600 hover:text-red-800 font-bold text-xs">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-gray-400 italic">Belum ada keputusan yang dicatat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- 3. AKSI FINAL --}}
                    <div class="flex justify-between items-center">
                        {{-- Tombol Cetak PDF --}}
                        <a href="{{ route('rapat.cetak', $rapat->uuid) }}" target="_blank" class="bg-red-600 text-white px-4 py-2 rounded font-bold hover:bg-red-700 flex items-center gap-2">
                            📄 Cetak PDF
                        </a>

                        {{-- Tombol Finalize (Hanya jika belum final) --}}
                        @if($rapat->status != 'final')
                            <form id="form-finalize-{{ $rapat->id }}" action="{{ route('rapat.finalize', $rapat->id) }}" method="POST">
                                @csrf
                                {{-- Button type="button" agar tidak submit otomatis --}}
                                <button type="button" onclick="konfirmasiFinalize({{ $rapat->id }})" class="bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700 shadow-lg flex items-center gap-2">
                                    <span>🔒</span> Sahkan & Kunci Rapat
                                </button>
                            </form>
                        @else
                            <div class="text-sm font-bold text-green-600 border border-green-200 bg-green-50 px-4 py-2 rounded flex items-center gap-2">
                                <span>✅</span> Dokumen Telah Disahkan
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT SWEETALERT2 --}}
    <script>
        // 1. Konfirmasi Hapus Peserta
        function konfirmasiHapusPeserta(id, nama) {
            Swal.fire({
                title: 'Hapus Peserta?',
                text: "Hapus " + nama + " dari daftar hadir?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-hapus-peserta-' + id).submit();
                }
            })
        }

        // 2. Konfirmasi Hapus Keputusan
        function konfirmasiHapusKeputusan(id) {
            Swal.fire({
                title: 'Hapus Poin Keputusan?',
                text: "Data yang dihapus tidak bisa dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-hapus-keputusan-' + id).submit();
                }
            })
        }

        // 3. Konfirmasi Sahkan Rapat (Finalize)
        function konfirmasiFinalize(id) {
            Swal.fire({
                title: 'Sahkan & Kunci Rapat?',
                text: "PERINGATAN: Setelah disahkan, notulen, peserta, dan keputusan TIDAK BISA DIEDIT atau DIHAPUS lagi. Pastikan semua data sudah benar.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10B981', // Warna hijau
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Sahkan Sekarang!',
                cancelButtonText: 'Cek Dulu'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-finalize-' + id).submit();
                }
            })
        }
    </script>

</x-app-layout>