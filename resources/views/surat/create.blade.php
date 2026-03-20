<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Surat Baru') }}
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

                <form method="POST" action="{{ route('surat.store') }}" autocomplete="off">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Warga (Pemohon)</label>
                        <select name="penduduk_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 select2" required>
                            <option value="">- Cari Nama / NIK -</option>
                            @foreach($warga as $w)
                                <option value="{{ $w->id }}">{{ $w->nama }} ({{ $w->nik }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Surat</label>
                        <select name="jenis_surat" id="jenis_surat" class="shadow border rounded w-full py-2 px-3 text-gray-700 bg-gray-50 font-bold" required onchange="gantiForm()">
                            <option value="">- Pilih Jenis Surat -</option>
                            <option value="surat_pengantar">✉️ Surat Pengantar Umum (KTP/KK)</option>
                            <option value="surat_keterangan_domisili">🏠 Surat Keterangan Domisili</option>
                            <option value="surat_keterangan_usaha">shop Surat Keterangan Usaha</option>
                            <option value="surat_keterangan_tidak_mampu">💰 Surat Keterangan Tidak Mampu (SKTM)</option>
                            <option value="surat_keterangan_kelahiran">👶 Surat Keterangan Kelahiran</option>
                            <option value="surat_keterangan_kematian">⚰️ Surat Keterangan Kematian</option>
                            <option value="surat_keterangan_pindah">🚚 Surat Keterangan Pindah</option>
                        </select>
                    </div>

                    <div class="border p-4 rounded bg-gray-50 mb-4" autocomplete="off">
                        <h3 class="font-bold text-gray-700 border-b pb-2 mb-3">Detail Data Surat</h3>

                        <div id="form-umum" class="form-group">
                            <label class="block text-sm font-bold mb-1">Keperluan / Keterangan</label>
                            <textarea name="keterangan_umum" class="w-full border rounded p-2" placeholder="Contoh: Pengurusan BPJS, Persyaratan Sekolah, dll"></textarea>
                        </div>

                        <div id="form-usaha" class="form-group hidden" autocomplete="off">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1">Nama Usaha</label>
                                    <input type="text" name="nama_usaha" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Jenis Usaha</label>
                                    <input type="text" name="jenis_usaha" class="w-full border rounded p-2" placeholder="Cth: Kelontong, Pertanian">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-sm font-bold mb-1">Alamat/Lokasi Usaha</label>
                                    <input type="text" name="alamat_usaha" class="w-full border rounded p-2" placeholder="Jika berbeda dengan alamat rumah">
                                </div>
                            </div>
                        </div>

                        <div id="form-kelahiran" class="form-group hidden" autocomplete="off">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1">Nama Bayi</label>
                                    <input type="text" name="nama_bayi" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Jenis Kelamin Bayi</label>
                                    <select name="jk_bayi" class="w-full border rounded p-2">
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir_bayi" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Tanggal & Jam Lahir</label>
                                    <input type="datetime-local" name="tgl_lahir_bayi" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Nama Ayah</label>
                                    <input type="text" name="nama_ayah" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Nama Ibu</label>
                                    <input type="text" name="nama_ibu" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Anak Ke-</label>
                                    <input type="number" name="anak_ke" class="w-full border rounded p-2">
                                </div>
                            </div>
                        </div>

                        <div id="form-kematian" class="form-group hidden" autocomplete="off">
                            <div class="bg-yellow-50 p-2 text-xs text-yellow-800 mb-2 rounded border border-yellow-200">
                                *Pilih data penduduk yang meninggal di kolom "Pilih Warga" diatas.
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1">Hari & Tanggal Meninggal</label>
                                    <input type="date" name="tgl_meninggal" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Jam Meninggal (Opsional)</label>
                                    <input type="time" name="jam_meninggal" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Tempat Meninggal</label>
                                    <input type="text" name="tempat_meninggal" class="w-full border rounded p-2" placeholder="Cth: RSUD Wonosari / Rumah">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-1">Penyebab (Opsional)</label>
                                    <input type="text" name="penyebab_meninggal" class="w-full border rounded p-2" placeholder="Cth: Sakit Tua">
                                </div>
                            </div>
                        </div>

                        <div id="form-pindah" class="form-group hidden" autocomplete="off">
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1">Alamat Tujuan Pindah</label>
                                    <textarea name="alamat_pindah" class="w-full border rounded p-2" rows="2" placeholder="Dusun, Desa, Kecamatan, Kab, Prov"></textarea>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold mb-1">Alasan Pindah</label>
                                        <input type="text" name="alasan_pindah" class="w-full border rounded p-2">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold mb-1">Jumlah Pengikut</label>
                                        <input type="number" name="jumlah_pengikut" class="w-full border rounded p-2" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('surat.index') }}" class="text-gray-600 hover:underline">Batal</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                            Simpan Draft Surat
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
    </script>
</x-app-layout>