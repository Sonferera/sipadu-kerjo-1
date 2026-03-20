<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Surat Pengantar
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                        <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('surat.update', $surat->id) }}" autocomplete="off">
                    @csrf
                    @method('PUT')

                    {{-- 1. PILIH WARGA (Readonly agar tidak tertukar datanya) --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Pemohon (Warga)</label>
                        <input type="text" value="{{ $surat->penduduk->nama }} (NIK: {{ $surat->penduduk->nik }})" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-100" disabled>
                        {{-- Kirim ID Penduduk secara hidden --}}
                        <input type="hidden" name="penduduk_id" value="{{ $surat->penduduk_id }}">
                    </div>

                    {{-- 2. NOMOR SURAT (Bisa diedit manual oleh admin/rt) --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nomor Surat</label>
                        <input type="text" name="no_surat" value="{{ old('no_surat', $surat->no_surat) }}" class="shadow border rounded w-full py-2 px-3 text-gray-700" placeholder="Kosongkan jika ingin auto-generate saat disetujui">
                        <p class="text-xs text-gray-500 mt-1">*Format: 001/RT01/RW02/2025</p>
                    </div>

                    {{-- 3. JENIS SURAT --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Surat</label>
                        <select name="jenis_surat" id="jenis_surat" class="shadow border rounded w-full py-2 px-3 text-gray-700 bg-gray-50 font-bold" required onchange="gantiForm()">
                            <option value="surat_pengantar" {{ $surat->jenis_surat == 'surat_pengantar' ? 'selected' : '' }}>✉️ Surat Pengantar Umum (KTP/KK)</option>
                            <option value="surat_keterangan_domisili" {{ $surat->jenis_surat == 'surat_keterangan_domisili' ? 'selected' : '' }}>🏠 Surat Keterangan Domisili</option>
                            <option value="surat_keterangan_usaha" {{ $surat->jenis_surat == 'surat_keterangan_usaha' ? 'selected' : '' }}>🏪 Surat Keterangan Usaha</option>
                            <option value="surat_keterangan_tidak_mampu" {{ $surat->jenis_surat == 'surat_keterangan_tidak_mampu' ? 'selected' : '' }}>💰 Surat Keterangan Tidak Mampu (SKTM)</option>
                            <option value="surat_keterangan_kelahiran" {{ $surat->jenis_surat == 'surat_keterangan_kelahiran' ? 'selected' : '' }}>👶 Surat Keterangan Kelahiran</option>
                            <option value="surat_keterangan_kematian" {{ $surat->jenis_surat == 'surat_keterangan_kematian' ? 'selected' : '' }}>⚰️ Surat Keterangan Kematian</option>
                            <option value="surat_keterangan_pindah" {{ $surat->jenis_surat == 'surat_keterangan_pindah' ? 'selected' : '' }}>🚚 Surat Keterangan Pindah</option>
                        </select>
                    </div>

                    {{-- 4. FORM DETAIL (DINAMIS) --}}
                    <div class="border p-4 rounded bg-gray-50 mb-4">
                        <h3 class="font-bold text-gray-700 border-b pb-2 mb-3">Detail Data Surat</h3>

                        {{-- A. FORM UMUM / DOMISILI / SKTM --}}
                        <div id="form-umum" class="form-group">
                            <label class="block text-sm font-bold mb-1">Keperluan / Keterangan</label>
                            <textarea name="keterangan_umum" class="w-full border rounded p-2" placeholder="Contoh: Pengurusan BPJS, Persyaratan Sekolah, dll">{{ old('keterangan_umum', $surat->data_tambahan['keperluan'] ?? $surat->keterangan) }}</textarea>
                        </div>

                        {{-- B. FORM USAHA --}}
                        <div id="form-usaha" class="form-group hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1">Nama Usaha</label>
                                    <input type="text" name="nama_usaha" value="{{ old('nama_usaha', $surat->data_tambahan['nama_usaha'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Jenis Usaha</label>
                                    <input type="text" name="jenis_usaha" value="{{ old('jenis_usaha', $surat->data_tambahan['jenis_usaha'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-sm font-bold mb-1">Alamat/Lokasi Usaha</label>
                                    <input type="text" name="alamat_usaha" value="{{ old('alamat_usaha', $surat->data_tambahan['alamat_usaha'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                            </div>
                        </div>

                        {{-- C. FORM KELAHIRAN --}}
                        <div id="form-kelahiran" class="form-group hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1">Nama Bayi</label>
                                    <input type="text" name="nama_bayi" value="{{ old('nama_bayi', $surat->data_tambahan['nama_bayi'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Jenis Kelamin Bayi</label>
                                    <select name="jk_bayi" class="w-full border rounded p-2">
                                        <option value="Laki-laki" {{ ($surat->data_tambahan['jk_bayi'] ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ ($surat->data_tambahan['jk_bayi'] ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir_bayi" value="{{ old('tempat_lahir_bayi', $surat->data_tambahan['tempat_lahir_bayi'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Tanggal & Jam Lahir</label>
                                    <input type="datetime-local" name="tgl_lahir_bayi" value="{{ old('tgl_lahir_bayi', $surat->data_tambahan['tgl_lahir_bayi'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Nama Ayah</label>
                                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $surat->data_tambahan['nama_ayah'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Nama Ibu</label>
                                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $surat->data_tambahan['nama_ibu'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Anak Ke-</label>
                                    <input type="number" name="anak_ke" value="{{ old('anak_ke', $surat->data_tambahan['anak_ke'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                            </div>
                        </div>

                        {{-- D. FORM KEMATIAN --}}
                        <div id="form-kematian" class="form-group hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1">Hari & Tanggal Meninggal</label>
                                    <input type="date" name="tgl_meninggal" value="{{ old('tgl_meninggal', $surat->data_tambahan['tgl_meninggal'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Jam Meninggal (Opsional)</label>
                                    <input type="time" name="jam_meninggal" value="{{ old('jam_meninggal', $surat->data_tambahan['jam_meninggal'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Tempat Meninggal</label>
                                    <input type="text" name="tempat_meninggal" value="{{ old('tempat_meninggal', $surat->data_tambahan['tempat_meninggal'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Penyebab (Opsional)</label>
                                    <input type="text" name="penyebab_meninggal" value="{{ old('penyebab_meninggal', $surat->data_tambahan['penyebab_meninggal'] ?? '') }}" class="w-full border rounded p-2">
                                </div>
                            </div>
                        </div>

                        {{-- E. FORM PINDAH --}}
                        <div id="form-pindah" class="form-group hidden">
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1">Alamat Tujuan Pindah</label>
                                    <textarea name="alamat_pindah" class="w-full border rounded p-2" rows="2">{{ old('alamat_pindah', $surat->data_tambahan['alamat_pindah'] ?? '') }}</textarea>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold mb-1">Alasan Pindah</label>
                                        <input type="text" name="alasan_pindah" value="{{ old('alasan_pindah', $surat->data_tambahan['alasan_pindah'] ?? '') }}" class="w-full border rounded p-2">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold mb-1">Jumlah Pengikut</label>
                                        <input type="number" name="jumlah_pengikut" value="{{ old('jumlah_pengikut', $surat->data_tambahan['jumlah_pengikut'] ?? 0) }}" class="w-full border rounded p-2">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('surat.index') }}" class="text-gray-600 hover:underline">Batal</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function gantiForm() {
            // 1. Sembunyikan SEMUA form dulu
            document.querySelectorAll('.form-group').forEach(el => el.classList.add('hidden'));
            
            // 2. Ambil value dropdown
            let jenis = document.getElementById('jenis_surat').value;

            // 3. Tampilkan form yang sesuai
            if (jenis === 'surat_keterangan_usaha') {
                document.getElementById('form-usaha').classList.remove('hidden');
            } else if (jenis === 'surat_keterangan_kelahiran') {
                document.getElementById('form-kelahiran').classList.remove('hidden');
            } else if (jenis === 'surat_keterangan_kematian') {
                document.getElementById('form-kematian').classList.remove('hidden');
            } else if (jenis === 'surat_keterangan_pindah') {
                document.getElementById('form-pindah').classList.remove('hidden');
            } else {
                // Default (Pengantar, Domisili, SKTM) pakai form umum
                document.getElementById('form-umum').classList.remove('hidden');
            }
        }

        // Jalankan fungsi saat halaman pertama kali dimuat agar inputan yang benar muncul
        document.addEventListener('DOMContentLoaded', function() {
            gantiForm();
        });
    </script>
</x-app-layout>