<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Kas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Tombol Kembali --}}
            <div class="mb-4">
                <a href="{{ route('kas.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-1 font-semibold">
                    &larr; Kembali ke Buku Kas
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Pesan Error Validasi --}}
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <strong class="font-bold">Gagal Menyimpan:</strong>
                            <ul class="mt-1 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form Edit Kas --}}
                    <form action="{{ route('kas.update', $kas->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                            
                            {{-- Tanggal --}}
                            <div>
                                <label class="text-xs font-bold block mb-1">Tanggal</label>
                                <input type="date" name="tanggal" value="{{ old('tanggal', $kas->tanggal) }}" class="w-full border rounded p-2 text-sm" required>
                            </div>

                            {{-- Jenis (Masuk/Keluar) --}}
                            <div>
                                <label class="text-xs font-bold block mb-1">Jenis</label>
                                <select name="jenis" class="w-full border rounded p-2 text-sm" required>
                                    <option value="masuk" {{ old('jenis', $kas->jenis) == 'masuk' ? 'selected' : '' }}>Masuk (Debet)</option>
                                    <option value="keluar" {{ old('jenis', $kas->jenis) == 'keluar' ? 'selected' : '' }}>Keluar (Kredit)</option>
                                </select>
                            </div>

                            {{-- LOGIKA KATEGORI EDIT --}}
                            @php
                                // Daftar kategori standar sistem
                                $stdKategori = ['operasional', 'pembangunan', 'sosial'];
                                
                                // Ambil kategori dari database atau old input
                                $dbKategori = old('kategori', $kas->kategori);
                                
                                // Cek apakah kategori ini termasuk "Lainnya"?
                                // Jika TIDAK ada di array standar, berarti dia Lainnya.
                                $isLainnya = !in_array($dbKategori, $stdKategori);

                                // Tentukan nilai awal untuk Select Dropdown
                                // Jika Lainnya, paksa select ke 'lainnya'. Jika standar, pakai nilainya.
                                $initSelect = $isLainnya ? 'lainnya' : $dbKategori;
                                
                                // Tentukan nilai awal untuk Text Input
                                // Jika Lainnya, isi dengan nilai asli dari DB. Jika standar, kosongkan.
                                $initText = $isLainnya ? $dbKategori : '';
                            @endphp

                            <div class="md:col-span-2" x-data="{ kat: '{{ $initSelect }}' }">
                                <label class="text-xs font-bold block mb-1">Kategori</label>
                                
                                {{-- SELECT DROPDOWN --}}
                                <select name="kategori" x-model="kat" class="w-full border rounded p-2 text-sm">
                                    <option value="operasional">Operasional</option>
                                    <option value="pembangunan">Pembangunan</option>
                                    <option value="sosial">Sosial</option>
                                    <option value="lainnya">Lainnya...</option>
                                </select>

                                {{-- INPUT TEXT (Muncul jika pilih Lainnya) --}}
                                <div x-show="kat === 'lainnya'" x-transition class="mt-2">
                                    <input type="text" 
                                           name="kategori_lainnya" 
                                           value="{{ old('kategori_lainnya', $initText) }}" 
                                           class="w-full border rounded p-2 text-sm bg-gray-50" 
                                           placeholder="Sebutkan kategori..."
                                           {{-- Tambahkan :required agar validasi browser jalan saat mode Lainnya --}}
                                           :required="kat === 'lainnya'">   
                                </div>
                            </div>

                            {{-- Uraian --}}
                            <div class="md:col-span-3"> 
                                <label class="text-xs font-bold block mb-1">Uraian Transaksi</label>
                                <input type="text" name="uraian" value="{{ old('uraian', $kas->uraian) }}" class="w-full border rounded p-2 text-sm" placeholder="Contoh: Beli Snack Rapat..." required>
                            </div>

                            {{-- Nominal --}}
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold block mb-1">Nominal (Rp)</label>
                                <input type="number" name="nominal" value="{{ old('nominal', $kas->nominal) }}" class="w-full border rounded p-2 text-sm" placeholder="0" required>
                            </div>

                            {{-- Bukti Transaksi (Opsional) --}}
                            <div class="md:col-span-4">
                                <label class="text-xs font-bold block mb-1">Foto Bukti (Upload Ulang jika ingin mengganti)</label>
                                <input type="file" name="bukti_transaksi" class="w-full text-xs bg-gray-50 border rounded p-1">
                                
                                @if($kas->bukti_transaksi)
                                    <div class="mt-2">
                                        <p class="text-xs text-gray-500 mb-1">Bukti saat ini:</p>
                                        <a href="{{ asset('storage/'.$kas->bukti_transaksi) }}" target="_blank" class="text-blue-600 underline text-xs">
                                            Lihat Bukti Lama
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-2">
                            <a href="{{ route('kas.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded font-bold hover:bg-gray-600 text-sm">
                                Batal
                            </a>
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700 text-sm">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>