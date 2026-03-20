<x-app-layout>
    {{-- LOAD SWEETALERT --}}
    <x-slot name="head">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Penduduk Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Tombol Kembali --}}
            <div class="mb-4">
                <a href="{{ route('penduduk.index') }}" class="text-blue-600 hover:text-blue-800 font-bold flex items-center gap-1">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-100">
                
                {{-- Header Form --}}
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700">Formulir Data Kependudukan</h3>
                    
                    {{-- TOMBOL RESET --}}
                    <button type="button" onclick="konfirmasiReset()" class="text-xs text-red-500 hover:text-red-700 flex items-center gap-1 bg-white border border-red-200 px-3 py-1.5 rounded hover:bg-red-50 transition shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Bersihkan Form
                    </button>
                </div>

                <div class="p-8">
                    
                    {{-- ALERT GLOBAL --}}
                    @if ($errors->any())
                        <div class="mb-8 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm" role="alert">
                            <div class="flex">
                                <div class="py-1"><svg class="fill-current h-6 w-6 text-red-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/></svg></div>
                                <div>
                                    <p class="font-bold">Terjadi Kesalahan Input!</p>
                                    <p class="text-sm">Silakan periksa kembali kolom yang bertanda merah di bawah ini.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                                
                    <form id="formPenduduk" action="{{ route('penduduk.store') }}" method="POST" autocomplete="off">
                        @csrf 

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            {{-- NIK --}}
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">NIK <span class="text-red-500">*</span></label>
                                <input type="number" name="nik" id="nik" value="{{ old('nik') }}" class="auto-save w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-200 text-sm shadow-sm @error('nik') border-red-500 bg-red-50 @enderror" required placeholder="16 Digit NIK">
                                @error('nik') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                            </div>

                            {{-- NO KK --}}
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Nomor Kartu Keluarga (KK) <span class="text-red-500">*</span></label>
                                <input type="number" name="no_kk" id="no_kk" value="{{ old('no_kk') }}" class="auto-save w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-200 text-sm shadow-sm @error('no_kk') border-red-500 bg-red-50 @enderror" required placeholder="16 Digit No KK">
                                @error('no_kk') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- STATUS HUBUNGAN (Alpine JS) --}}
                        <div class="mb-6" x-data="{ status: '{{ old('status_dalam_kk') }}' || localStorage.getItem('draft_status_kk') || '' }" x-init="$watch('status', val => localStorage.setItem('draft_status_kk', val))">
                            <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Status Hubungan Dalam Keluarga <span class="text-red-500">*</span></label>
                            
                            <select name="status_dalam_kk" x-model="status" class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-200 text-sm shadow-sm @error('status_dalam_kk') border-red-500 bg-red-50 @enderror">
                                <option value="">- Pilih Status -</option>
                                <option value="kepala_keluarga">🏠 Kepala Keluarga</option>
                                <option value="istri">👩 Istri</option>
                                <option value="anak">👶 Anak</option>
                                <option value="famili_lain">👥 Famili Lain</option>
                                <option value="lainnya">Lainnya</option> 
                            </select>
                            @error('status_dalam_kk') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror

                            <div x-show="status === 'lainnya'" x-transition class="mt-3">
                                <input type="text" name="status_lainnya" id="status_lainnya" value="{{ old('status_lainnya') }}" class="auto-save w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-200 text-sm bg-gray-50" placeholder="Sebutkan hubungan keluarga (Cth: Keponakan)">
                            </div>
                        </div>

                        {{-- NAMA LENGKAP --}}
                        <div class="mb-6">
                            <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="auto-save w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-200 text-sm shadow-sm uppercase @error('nama') border-red-500 bg-red-50 @enderror" required placeholder="Sesuai KTP">
                            @error('nama') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                        </div>

                        {{-- TTL & JK --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir', '-') }}" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm @error('jenis_kelamin') border-red-500 bg-red-50 @enderror">
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- PENDIDIKAN & AGAMA --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div x-data="{ pendidikan: '{{ old('pendidikan_terakhir') }}' || localStorage.getItem('draft_pendidikan') || '' }" x-init="$watch('pendidikan', val => localStorage.setItem('draft_pendidikan', val))">
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Pendidikan Terakhir</label>
                                <select name="pendidikan_terakhir" x-model="pendidikan" class="w-full border-gray-300 rounded-lg text-sm shadow-sm">
                                    <option value="">- Pilih Pendidikan -</option>
                                    @foreach(['Tidak/Belum Sekolah', 'SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat','D1', 'D2', 'D3', 'S1', 'S2', 'S3'] as $edu)
                                        <option value="{{ $edu }}">{{ $edu }}</option>
                                    @endforeach
                                    <option value="lainnya">Lainnya</option>
                                </select>
                                <div x-show="pendidikan === 'lainnya'" x-transition class="mt-3">
                                    <input type="text" name="pendidikan_lainnya" id="pendidikan_lainnya" value="{{ old('pendidikan_lainnya') }}" class="auto-save w-full border-gray-300 bg-gray-50 rounded-lg text-sm" placeholder="Sebutkan pendidikan">
                                </div>
                            </div>
                    
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Agama</label>
                                <select name="agama" id="agama" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm">
                                    @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agm)
                                        <option value="{{ $agm }}" {{ old('agama') == $agm ? 'selected' : '' }}>{{ $agm }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- PEKERJAAN & PERKAWINAN --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            {{-- PEKERJAAN --}}
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Pekerjaan</label>
                                <input type="text" name="pekerjaan" id="pekerjaan" value="{{ old('pekerjaan') }}" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm" placeholder="Contoh: Petani / Guru">
                            </div>
                            
                            {{-- STATUS PERKAWINAN (DIKEMBALIKAN KE STANDAR) --}}
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Status Perkawinan</label>
                                <select name="status_perkawinan" id="status_perkawinan" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm focus:border-blue-500 focus:ring-blue-200">
                                    <option value="">- Pilih Status -</option>
                                    @foreach(['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $sk)
                                        <option value="{{ $sk }}" {{ old('status_perkawinan') == $sk ? 'selected' : '' }}>{{ $sk }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- KEWARGANEGARAAN & TINGGAL --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Kewarganegaraan</label>
                                <select name="kewarganegaraan" id="kewarganegaraan" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm">
                                    <option value="WNI" {{ old('kewarganegaraan') == 'WNI' ? 'selected' : '' }}>WNI (Indonesia)</option>
                                    <option value="WNA" {{ old('kewarganegaraan') == 'WNA' ? 'selected' : '' }}>WNA (Asing)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Mulai Tinggal (Opsional)</label>
                                <input type="date" name="tanggal_tinggal" id="tanggal_tinggal" value="{{ old('tanggal_tinggal') }}" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm">
                                <span class="text-[10px] text-gray-400">*Kosongkan jika penduduk asli/lahir disini</span>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Alamat Lengkap</label>
                            <input type="text" name="alamat_lengkap" id="alamat_lengkap" value="{{ old('alamat_lengkap') }}" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm" placeholder="Cth: Jl. Kenanga No. 12, Dusun Genjahan">
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Keterangan / Catatan</label>
                            <textarea name="keterangan" id="keterangan" class="auto-save w-full border-gray-300 rounded-lg text-sm shadow-sm" rows="2">{{ old('keterangan') }}</textarea>
                        </div>

                        {{-- STATUS KEPENDUDUKAN & RT/RW --}}
                        <div class="bg-blue-50 p-6 rounded-xl border border-blue-100 mb-6 shadow-sm">
                            <h4 class="text-blue-800 font-bold text-sm mb-4 border-b border-blue-200 pb-2">Informasi Domisili</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-gray-600 text-xs font-bold uppercase mb-2">Status Kependudukan <span class="text-red-500">*</span></label>
                                    <select name="status_penduduk" id="status_penduduk" class="auto-save w-full border-blue-300 rounded-lg text-sm shadow-sm bg-white focus:border-blue-500 @error('status_penduduk') border-red-500 bg-red-50 @enderror">
                                        <option value="tetap" {{ old('status_penduduk') == 'tetap' ? 'selected' : '' }}>🏠 Warga Tetap (Asli/Pindah Masuk)</option>
                                        <option value="sementara" {{ old('status_penduduk') == 'sementara' ? 'selected' : '' }}>⏳ Warga Sementara (Kost/Kontrak)</option>
                                    </select>
                                    @error('status_penduduk') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                                </div>

                                <div class="flex gap-4">
                                    <div class="w-1/2">
                                        <label class="block text-gray-600 text-xs font-bold uppercase mb-2">No RT</label>
                                        <input type="text" name="no_rt" id="no_rt" value="{{ old('no_rt') }}" class="auto-save w-full border-blue-300 rounded-lg text-sm shadow-sm text-center font-bold focus:border-blue-500 @error('no_rt') border-red-500 bg-red-50 @enderror" required placeholder="00">
                                        @error('no_rt') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="w-1/2">
                                        <label class="block text-gray-600 text-xs font-bold uppercase mb-2">No RW</label>
                                        <input type="text" name="no_rw" id="no_rw" value="{{ old('no_rw') }}" class="auto-save w-full border-blue-300 rounded-lg text-sm shadow-sm text-center font-bold focus:border-blue-500 @error('no_rw') border-red-500 bg-red-50 @enderror" required placeholder="00">
                                        @error('no_rw') <p class="text-red-500 text-xs mt-1 font-bold italic">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                            <a href="{{ route('penduduk.index') }}" class="px-5 py-2.5 bg-gray-200 text-gray-700 font-bold rounded-lg text-sm hover:bg-gray-300 transition">
                                Batal
                            </a>
                            <button type="submit" onclick="clearStorageOnSubmit()" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-lg text-sm hover:bg-blue-700 shadow-md hover:shadow-lg transition transform hover:-translate-y-0.5">
                                Simpan Data
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT: AUTO-SAVE & CLEAR CACHE --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const inputs = document.querySelectorAll('.auto-save');
            inputs.forEach(input => {
                const key = 'penduduk_draft_' + input.name;
                const storedValue = localStorage.getItem(key);
                if (storedValue && input.value === '') input.value = storedValue;
                
                input.addEventListener('input', function() { localStorage.setItem(key, this.value); });
                input.addEventListener('change', function() { localStorage.setItem(key, this.value); });
            });
        });

        // 2. FUNGSI RESET DENGAN SWEETALERT
        function konfirmasiReset() {
            Swal.fire({
                title: 'Bersihkan Form?',
                text: "Semua isian yang tersimpan sementara akan dihapus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Bersihkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    localStorage.clear();
                    document.getElementById('formPenduduk').reset();
                    location.reload();
                }
            })
        }

        function clearStorageOnSubmit() {
            localStorage.clear(); 
        }
    </script>

</x-app-layout>