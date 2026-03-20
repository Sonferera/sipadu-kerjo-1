<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Penduduk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-4">
                <a href="{{ route('penduduk.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-1 font-semibold">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- 1. INFO JIKA INI ADALAH PROSES DARI PENGAJUAN EDIT --}}
                    @if($penduduk->status == 'pengajuan_edit')
                        <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 shadow-sm">
                            <p class="font-bold flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                                PERMINTAAN EDIT DARI RT
                            </p>
                            <p class="mt-1 text-sm font-semibold">Catatan RT:</p>
                            <div class="mt-1 bg-white p-2 rounded border border-blue-200 font-mono text-sm text-gray-800 italic">
                                "{{ $penduduk->keterangan }}"
                            </div>
                            <p class="mt-2 text-xs text-blue-500">*Silakan sesuaikan data dibawah. Catatan di atas boleh Anda hapus di kolom 'Keterangan' paling bawah sebelum disimpan.</p>
                        </div>
                    @endif

                    {{-- 2. LOGIKA KUNCI FORM (READ ONLY) --}}
                    @php
                        $is_locked = ($penduduk->status == 'pending' && auth()->user()->role !== 'rt');
                    @endphp

                    @if($is_locked)
                        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
                            <p class="font-bold">Mode Lihat Saja (Read-Only)</p>
                            <p>Data ini statusnya masih <b>PENDING</b>. Menunggu validasi atau edit dari RT.</p>
                        </div>
                    @endif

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

                    <form method="POST" action="{{ route('penduduk.update', $penduduk->id) }}" autocomplete="off">
                        @csrf
                        @method('PUT')

                        <fieldset {{ $is_locked ? 'disabled' : '' }}>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">NIK</label>
                                <input type="number" name="nik" value="{{ old('nik', $penduduk->nik) }}" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline bg-gray-50" required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor Kartu Keluarga (KK)</label>
                                <input type="number" name="no_kk" value="{{ old('no_kk', $penduduk->no_kk) }}" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            </div>

                            {{-- === LOGIKA STATUS HUBUNGAN KELUARGA (ALPINE JS) === --}}
                            @php
                                $statusStd = ['kepala_keluarga', 'istri', 'anak', 'famili_lain'];
                                $dbStatus = old('status_dalam_kk', $penduduk->status_dalam_kk);
                                // Cek apakah nilai DB ada di list standar. Jika tidak, berarti "Lainnya"
                                $isStatusLainnya = !in_array($dbStatus, $statusStd) && !empty($dbStatus);
                                
                                // Nilai awal dropdown
                                $initStatusSelect = $isStatusLainnya ? 'lainnya' : $dbStatus;
                                // Nilai awal text input (jika lainnya)
                                $initStatusText = $isStatusLainnya ? $dbStatus : '';
                            @endphp

                            <div class="mb-4" x-data="{ status: '{{ $initStatusSelect }}' }">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Status Hubungan Dalam Keluarga</label>
                                <select name="status_dalam_kk" x-model="status" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                    <option value="">- Pilih Status -</option>
                                    <option value="kepala_keluarga">🏠 Kepala Keluarga</option>
                                    <option value="istri">👩 Istri</option>
                                    <option value="anak">👶 Anak</option>
                                    <option value="famili_lain">👥 Famili Lain</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>

                                {{-- Input muncul jika status == lainnya --}}
                                <div x-show="status === 'lainnya'" x-transition class="mt-3">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Keterangan Lainnya</label>
                                    <input type="text" 
                                           name="status_lainnya" 
                                           value="{{ old('status_lainnya', $initStatusText) }}"
                                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline bg-gray-50" 
                                           placeholder="Sebutkan hubungan keluarga (Cth: Keponakan)">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                                <input type="text" name="nama" value="{{ old('nama', $penduduk->nama) }}" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $penduduk->tempat_lahir) }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" 
                                    value="{{ old('tanggal_lahir', $penduduk->tgl_lahir) }}" 
                                    class="shadow border rounded w-full py-2 px-3 text-gray-700">
                                </div>
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                                        @php $jk = strtoupper(substr($penduduk->jenis_kelamin ?? '', 0, 1)); @endphp
                                        <option value="L" {{ (old('jenis_kelamin') == 'L' || $jk == 'L') ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ (old('jenis_kelamin') == 'P' || $jk == 'P') ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                {{-- === LOGIKA PENDIDIKAN (ALPINE JS) === --}}
                                @php
                                    $eduStd = ['Tidak/Belum Sekolah', 'SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat','D1', 'D2', 'D3', 'S1', 'S2', 'S3'];
                                    $dbEdu = old('pendidikan_terakhir', $penduduk->pendidikan_terakhir);
                                    
                                    $isEduLainnya = !in_array($dbEdu, $eduStd) && !empty($dbEdu);
                                    
                                    $initEduSelect = $isEduLainnya ? 'lainnya' : $dbEdu;
                                    $initEduText = $isEduLainnya ? $dbEdu : '';
                                @endphp

                                <div x-data="{ pendidikan: '{{ $initEduSelect }}' }">
                                    <label class="block font-bold text-sm mb-1">Pendidikan Terakhir</label>
                                    <select name="pendidikan_terakhir" x-model="pendidikan" class="w-full border rounded p-2">
                                        <option value="">- Pilih -</option>
                                        @foreach($eduStd as $edu)
                                            <option value="{{ $edu }}">{{ $edu }}</option>
                                        @endforeach
                                        <option value="lainnya">Lainnya</option>
                                    </select>

                                    <div x-show="pendidikan === 'lainnya'" x-transition class="mt-2">
                                        <input type="text" 
                                               name="pendidikan_lainnya" 
                                               value="{{ old('pendidikan_lainnya', $initEduText) }}"
                                               class="w-full border rounded p-2 bg-gray-50 text-sm" 
                                               placeholder="Sebutkan pendidikan">
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-bold text-sm mb-1">Agama</label>
                                    <select name="agama" class="w-full border rounded p-2">
                                        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agm)
                                            <option value="{{ $agm }}" {{ old('agama', $penduduk->agama) == $agm ? 'selected' : '' }}>{{ $agm }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label class="block font-bold text-sm mb-1">Pekerjaan</label>
                                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $penduduk->pekerjaan) }}" class="w-full border rounded p-2">
                                </div>
                                <div>
                                    <label class="block font-bold text-sm mb-1">Status Perkawinan</label>
                                    <select name="status_perkawinan" class="w-full border rounded p-2">
                                        @foreach(['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $sk)
                                            <option value="{{ $sk }}" {{ old('status_perkawinan', $penduduk->status_perkawinan) == $sk ? 'selected' : '' }}>{{ $sk }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label class="block font-bold text-sm mb-1">Kewarganegaraan</label>
                                    <select name="kewarganegaraan" class="w-full border rounded p-2">
                                        <option value="WNI" {{ old('kewarganegaraan', $penduduk->kewarganegaraan) == 'WNI' ? 'selected' : '' }}>WNI</option>
                                        <option value="WNA" {{ old('kewarganegaraan', $penduduk->kewarganegaraan) == 'WNA' ? 'selected' : '' }}>WNA</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-sm mb-1">Mulai Tinggal (Opsional)</label>
                                    <input type="date" name="tanggal_tinggal" value="{{ old('tanggal_tinggal', $penduduk->tanggal_tinggal) }}" class="w-full border rounded p-2">
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="block font-bold text-sm mb-1">Alamat Lengkap</label>
                                <input type="text" name="alamat_lengkap" value="{{ old('alamat_lengkap', $penduduk->alamat_lengkap) }}" class="w-full border rounded p-2">
                            </div>

                            <div class="mt-4">
                                <label class="block font-bold text-sm mb-1">
                                    Keterangan / Catatan
                                    
                                </label>
                                <textarea name="keterangan" class="w-full border rounded p-2" rows="2"></textarea>
                            </div>

                            <div class="mb-4 mt-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Status Kependudukan</label>
                                <select name="status_penduduk" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                    <option value="tetap" {{ old('status_penduduk', $penduduk->status_penduduk) == 'tetap' ? 'selected' : '' }}>🏠 Warga Tetap</option>
                                    <option value="sementara" {{ old('status_penduduk', $penduduk->status_penduduk) == 'sementara' ? 'selected' : '' }}>⏳ Warga Sementara</option>
                                    <option value="pindah" {{ old('status_penduduk', $penduduk->status_penduduk) == 'pindah' ? 'selected' : '' }}>🚚 Pindah Keluar</option>
                                    <option value="meninggal" {{ old('status_penduduk', $penduduk->status_penduduk) == 'meninggal' ? 'selected' : '' }}>⚰️ Meninggal Dunia</option>
                                </select>
                            </div>

                            <div class="flex gap-4 mb-4">
                                <div class="w-1/2">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">No RT</label>
                                    <input type="text" name="no_rt" value="{{ old('no_rt', $penduduk->no_rt) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                                </div>
                                <div class="w-1/2">
                                    <label class="block text-gray-700 text-sm font-bold mb-2">No RW</label>
                                    <input type="text" name="no_rw" value="{{ old('no_rw', $penduduk->no_rw) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                                </div>
                            </div>

                        </fieldset>

                        <div class="flex items-center justify-end gap-2 mt-6">
                            <a href="{{ route('penduduk.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                {{ $is_locked ? 'Kembali' : 'Batal' }}
                            </a>
                            
                            @if(!$is_locked)
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline shadow-lg">
                                    Simpan Perubahan
                                </button>
                            @endif
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>