<x-app-layout>
    {{-- 1. PASTIKAN SWEETALERT2 DIMUAT --}}
    <x-slot name="head">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Penduduk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- TOMBOL TAMBAH & EXPORT --}}
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                        <a href="{{ route('penduduk.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow-sm flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Tambah Data
                        </a>

                        <div class="flex gap-2">
                            <a href="{{ route('penduduk.export.excel') }}" class="bg-green-600 text-white font-bold py-2 px-4 rounded hover:bg-green-700 flex items-center gap-2 shadow-sm">
                                📊 Excel
                            </a>
                            <a href="{{ route('penduduk.export.pdf') }}" target="_blank" class="bg-red-600 text-white font-bold py-2 px-4 rounded hover:bg-red-700 flex items-center gap-2 shadow-sm">
                                🖨️ PDF
                            </a>
                        </div>
                    </div>

                    {{-- FILTER PENCARIAN --}}
                    <form method="GET" action="{{ route('penduduk.index') }}" class="flex flex-wrap gap-2 w-full md:w-auto mb-6" autocomplete="off">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama / NIK / No KK..." class="border-gray-300 rounded-md text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 w-full md:w-48">
                        
                        <div class="flex items-center gap-2 ml-auto md:ml-2">
                            <a href="{{ request()->fullUrlWithQuery(['tampilkan_kk' => request('tampilkan_kk') == 'ya' ? null : 'ya']) }}" 
                                class="px-4 py-2 rounded-md text-sm font-bold shadow-sm transition flex items-center gap-2 {{ request('tampilkan_kk') == 'ya' ? 'bg-purple-600 text-white hover:bg-purple-700' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50' }}">
                                @if(request('tampilkan_kk') == 'ya')
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                                    Mode KK Aktif
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 5.472m0 0a9.09 9.09 0 00-3.279 3.298m.944-5.414a5.971 5.971 0 00-.944-3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                                    Tampilkan per KK
                                @endif
                            </a>
                        </div>

                        <select name="filter_status" class="border-gray-300 rounded-md text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 cursor-pointer bg-white">
                            <option value="">- Semua Status -</option>
                            <optgroup label="Kelompok">
                                <option value="menunggu_validasi" {{ request('filter_status') == 'menunggu_validasi' ? 'selected' : '' }}>⏳ Menunggu Validasi</option>
                                <option value="aktif" {{ request('filter_status') == 'aktif' ? 'selected' : '' }}>🟢 Penduduk Aktif</option>
                                <option value="arsip" {{ request('filter_status') == 'arsip' ? 'selected' : '' }}>🗄️ Arsip</option>
                                <option value="ditolak" {{ request('filter_status') == 'ditolak' ? 'selected' : '' }}>⛔ Ditolak</option>
                            </optgroup>
                            <optgroup label="Spesifik">
                                <option value="tetap" {{ request('filter_status') == 'tetap' ? 'selected' : '' }}>Tetap</option>
                                <option value="sementara" {{ request('filter_status') == 'sementara' ? 'selected' : '' }}>Sementara</option>
                                <option value="pindah" {{ request('filter_status') == 'pindah' ? 'selected' : '' }}>Pindah</option>
                                <option value="meninggal" {{ request('filter_status') == 'meninggal' ? 'selected' : '' }}>Meninggal</option>
                            </optgroup>
                        </select>

                        @if(auth()->user()->role == 'dukuh')
                            <select name="filter_rw" class="border-gray-300 rounded-md text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 cursor-pointer bg-white">
                                <option value="">- Semua RW -</option>
                                @foreach($list_rw as $rw)
                                    <option value="{{ $rw }}" {{ request('filter_rw') == $rw ? 'selected' : '' }}>RW {{ $rw }}</option>
                                @endforeach
                            </select>
                        @endif

                        @if(auth()->user()->role != 'rt')
                            <select name="filter_rt" class="border-gray-300 rounded-md text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 cursor-pointer bg-white">
                                <option value="">- Semua RT -</option>
                                @foreach($list_rt as $rt)
                                    <option value="{{ $rt }}" {{ request('filter_rt') == $rt ? 'selected' : '' }}>RT {{ $rt }}</option>
                                @endforeach
                            </select>
                        @endif

                        <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                            Cari
                        </button>
                        @if(request()->hasAny(['search', 'filter_status', 'filter_rw', 'filter_rt']))
                            <a href="{{ route('penduduk.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-md text-sm font-medium transition border border-gray-300">
                                Reset
                            </a>
                        @endif
                    </form>

                    {{-- PESAN SUKSES --}}
                    @if ($message = Session::get('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                            </svg>
                            {{ $message }}
                        </div>
                    @endif

                    {{-- TABEL DATA --}}
                    <div class="overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK & KK</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama & TTL</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profil</th> 
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat & Wilayah</th> 
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Admin</th>
                                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($penduduks as $p)
                                <tr class="{{ in_array($p->status_penduduk, ['pindah', 'meninggal']) ? 'bg-gray-50 opacity-60' : 'hover:bg-gray-50' }}">
                                    
                                    {{-- NIK --}}
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        <div class="font-mono font-bold">{{ $p->nik }}</div>
                                        @if($p->no_kk)
                                            <div class="text-xs text-purple-600 font-mono mt-1">KK: {{ $p->no_kk }}</div>
                                        @endif
                                    </td>
                                    
                                    {{-- NAMA & TTL --}}
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        <div class="font-bold">{{ $p->nama }}</div>
                                        
                                        <div class="text-xs text-gray-500 mt-0.5 font-semibold">
                                            @php $jk_raw = strtoupper($p->jenis_kelamin ?? ''); @endphp
                                            @if(in_array($jk_raw, ['L', 'LAKI-LAKI', 'LAKI LAKI'])) <span class="text-blue-600">♂️ Laki-laki</span>
                                            @elseif(in_array($jk_raw, ['P', 'PEREMPUAN', 'PR'])) <span class="text-pink-600">♀️ Perempuan</span>
                                            @else <span class="text-gray-400 italic">-</span> @endif
                                        </div>

                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $p->tempat_lahir ? $p->tempat_lahir . ', ' : '' }}
                                            
                                            {{-- PERBAIKAN: Cek dulu apakah ada datanya. Jika NULL, tampilkan '-' --}}
                                            @if($p->tgl_lahir || $p->tanggal_lahir)
                                                {{ \Carbon\Carbon::parse($p->tgl_lahir ?? $p->tanggal_lahir)->format('d M Y') }}
                                            @else
                                                -
                                            @endif
                                         </div>

                                        <div class="mt-1">
                                            @if($p->is_kepala_keluarga) <span class="bg-purple-100 text-purple-700 px-1 rounded text-[10px] font-bold">KEPALA KELUARGA</span>
                                            @else <span class="bg-gray-100 text-gray-500 px-1 rounded text-[10px] font-bold">{{ strtoupper(str_replace('_', ' ', $p->status_dalam_kk ?? 'ANGGOTA')) }}</span> @endif
                                        </div>
                                        
                                        <div class="mt-1">
                                            @if($p->status_penduduk == 'tetap') <span class="text-[10px] font-bold text-indigo-700">TETAP</span>
                                            @elseif($p->status_penduduk == 'sementara') <span class="text-[10px] font-bold text-orange-700">SEMENTARA</span>
                                            @elseif($p->status_penduduk == 'pindah') <span class="text-[10px] font-bold text-slate-600">PINDAH</span>
                                            @elseif($p->status_penduduk == 'meninggal') <span class="text-[10px] font-bold text-gray-900">MENINGGAL</span> @endif
                                        </div>
                                    </td>

                                    {{-- PROFIL --}}
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <div class="text-xs space-y-1">
                                            <div>🕌 {{ $p->agama ?? '-' }}</div>
                                            <div>🎓 {{ $p->pendidikan_terakhir ?? '-' }}</div>
                                            <div>💼 {{ $p->pekerjaan ?? '-' }}</div>
                                            <div>💍 {{ $p->status_perkawinan ?? '-' }}</div>
                                            <div>🌍 {{ $p->kewarganegaraan ?? 'WNI' }}</div>
                                        </div>
                                    </td>

                                    {{-- ALAMAT --}}
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        <div class="font-medium text-gray-800 text-xs mb-1">{{ $p->alamat_lengkap ?? '-' }}</div>
                                        <div class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            RT {{ $p->no_rt }} / RW {{ $p->no_rw }}
                                        </div>
                                        @if($p->tanggal_tinggal)
                                        <div class="text-[10px] text-gray-400 mt-1">Sejak: {{ \Carbon\Carbon::parse($p->tanggal_tinggal)->format('d/m/Y') }}</div>
                                        @endif
                                    </td>
                                    
                                    {{-- STATUS ADMIN --}}
                                    <td class="px-4 py-3 text-sm">
                                        @if($p->status == 'pending')
                                            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-0.5 rounded">Pending</span>
                                        @elseif($p->status == 'valid')
                                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-0.5 rounded">Valid</span>
                                        @elseif($p->status == 'ditolak')
                                            <span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-0.5 rounded">Ditolak</span>
                                            <button type="button" onclick="showReason('{{ $p->keterangan }}', 'Alasan Penolakan')" class="text-blue-600 underline text-[10px] block hover:text-blue-800">Lihat Alasan</button>
                                        @elseif($p->status == 'pengajuan_edit')
                                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-0.5 rounded">Req Edit</span>
                                            <button type="button" onclick="showReason('{{ $p->keterangan }}', 'Catatan Edit')" class="text-blue-600 underline text-[10px] block hover:text-blue-800">Lihat Ket</button>
                                        @elseif($p->status == 'pengajuan_hapus')
                                            <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2 py-0.5 rounded">Req Hapus</span>
                                            <button type="button" onclick="showReason('{{ $p->keterangan }}', 'Alasan Hapus')" class="text-blue-600 underline text-[10px] block hover:text-blue-800">Lihat Alasan</button>
                                        @endif

                                        {{-- TOMBOL VALIDASI (Dukuh/RW) --}}
                                        @if($p->status == 'pending' && auth()->user()->role !== 'rt')
                                            <div class="mt-2 flex gap-1">
                                                <form id="status-form-valid-{{ $p->id }}" action="{{ route('penduduk.updateStatus', $p->id) }}" method="POST">
                                                    @csrf <input type="hidden" name="status" value="valid">
                                                    <button type="button" onclick="konfirmasiStatus({{ $p->id }}, 'valid', '{{ $p->nama }}')" class="bg-green-600 text-white p-1 rounded hover:bg-green-700" title="ACC">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" /></svg>
                                                    </button>
                                                </form>

                                                <form id="status-form-ditolak-{{ $p->id }}" action="{{ route('penduduk.updateStatus', $p->id) }}" method="POST">
                                                    @csrf 
                                                    <input type="hidden" name="status" value="ditolak">
                                                    <input type="hidden" name="keterangan" id="input-alasan-tolak-{{ $p->id }}">
                                                    <button type="button" onclick="modalTolakValidasi({{ $p->id }}, '{{ $p->nama }}')" class="bg-red-600 text-white p-1 rounded hover:bg-red-700" title="Tolak">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" /></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="px-4 py-3 text-center text-sm">
                                        @if($p->is_kepala_keluarga)
                                            <a href="{{ route('penduduk.index', ['search' => $p->no_kk]) }}" class="bg-purple-50 text-purple-600 hover:bg-purple-100 border border-purple-200 text-xs px-2 py-1 rounded block mb-2 w-full text-center font-semibold">
                                                👥 Lihat Anggota
                                            </a>
                                        @endif

                                        @if(auth()->user()->role == 'rt')
                                            {{-- FITUR RT: Hanya mengajukan --}}
                                            <button onclick="modalPengajuan({{ $p->id }}, 'pengajuan_edit', '{{ $p->nama }}')" class="text-blue-600 hover:text-blue-800 text-xs block mb-1 font-bold underline">Ajukan Edit</button>
                                            <button onclick="modalPengajuan({{ $p->id }}, 'pengajuan_hapus', '{{ $p->nama }}')" class="text-red-600 hover:text-red-800 text-xs block font-bold underline">Ajukan Hapus</button>
                                            
                                            <form id="form-ajukan-{{ $p->id }}" action="{{ route('penduduk.ajukan', $p->id) }}" method="POST" class="hidden">
                                                @csrf 
                                                <input type="hidden" name="jenis_pengajuan" id="input-jenis-{{ $p->id }}"> 
                                                <input type="hidden" name="keterangan" id="input-keterangan-{{ $p->id }}"> 
                                            </form>
                                        
                                        @else
                                            {{-- FITUR RW / DUKUH --}}
                                            @if($p->status == 'pending')
                                                <div class="text-xs text-orange-500 italic bg-orange-50 border border-orange-100 rounded py-1">Menunggu Validasi</div>
                                            @elseif($p->status == 'pengajuan_edit')
                                                <div class="flex flex-col gap-1">
                                                    <a href="{{ route('penduduk.edit', $p->id) }}" class="bg-blue-500 text-white text-xs px-2 py-1 rounded hover:bg-blue-600">Proses Edit</a>
                                                    <form id="status-form-tolak-edit-{{ $p->id }}" action="{{ route('penduduk.updateStatus', $p->id) }}" method="POST">
                                                        @csrf <input type="hidden" name="status" value="valid"> 
                                                        <button type="button" onclick="konfirmasiTolakEdit({{ $p->id }}, '{{ $p->nama }}')" class="bg-red-500 text-white text-xs px-2 py-1 rounded w-full hover:bg-red-600">Tolak Req</button>
                                                    </form>
                                                </div>
                                            @elseif($p->status == 'pengajuan_hapus')
                                                <form id="form-setuju-hapus-{{ $p->id }}" action="{{ route('penduduk.destroy', $p->id) }}" method="POST">
                                                    @csrf @method('DELETE') 
                                                    <button type="button" onclick="konfirmasiSetujuHapus({{ $p->id }}, '{{ $p->nama }}')" class="bg-red-600 text-white text-xs px-2 py-1 rounded hover:bg-red-700">✓ Setuju Hapus</button>
                                                </form>
                                            @else
                                                <div class="flex justify-center gap-2">
                                                    <a href="{{ route('penduduk.edit', $p->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                                                    <span class="text-gray-300">|</span>
                                                    <button type="button" onclick="konfirmasiHapus({{ $p->id }}, '{{ $p->nama }}')" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                                </div>
                                                <form id="delete-form-{{ $p->id }}" action="{{ route('penduduk.destroy', $p->id) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500 italic">
                                        Tidak ada data yang cocok dengan filter.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT DI BAGIAN BAWAH BODY AGAR LOAD TERAKHIR --}}
    <script>
        function showReason(reason, title) { 
            Swal.fire({ title: title, text: reason, icon: 'info', confirmButtonText: 'Tutup' }); 
        }
        
        function modalTolakValidasi(id, nama) {
            Swal.fire({
                title: 'Tolak Data Masuk?',
                text: "Berikan alasan kenapa data " + nama + " ditolak:",
                icon: 'warning',
                input: 'textarea',
                inputPlaceholder: 'Contoh: NIK tidak sesuai KK, Salah ejaan nama...',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                confirmButtonText: 'Ya, Tolak Data!',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) return 'Anda wajib menuliskan alasan penolakan!'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('input-alasan-tolak-' + id).value = result.value;
                    document.getElementById('status-form-ditolak-' + id).submit();
                }
            })
        }

        function konfirmasiSetujuHapus(id, nama) { 
            Swal.fire({ 
                title: 'Setujui Penghapusan?', 
                text: "Data milik " + nama + " akan dihapus permanen.", 
                icon: 'warning', 
                showCancelButton: true, 
                confirmButtonColor: '#d33', 
                confirmButtonText: 'Ya, Hapus Data!' 
            }).then((result) => { 
                if (result.isConfirmed) document.getElementById('form-setuju-hapus-' + id).submit(); 
            }) 
        }

        function modalPengajuan(id, jenis, nama) { 
            let title = jenis === 'pengajuan_edit' ? 'Ajukan Perubahan Data' : 'Ajukan Penghapusan'; 
            let placeholder = jenis === 'pengajuan_edit' ? 'Contoh: Nama salah ketik' : 'Contoh: Warga pindah'; 
            
            Swal.fire({ 
                title: title, 
                text: 'Berikan alasan:', 
                input: 'textarea', 
                inputPlaceholder: placeholder, 
                showCancelButton: true, 
                confirmButtonText: 'Kirim', 
                inputValidator: (value) => { 
                    if (!value) return 'Wajib diisi!' 
                } 
            }).then((result) => { 
                if (result.isConfirmed) { 
                    document.getElementById('input-jenis-' + id).value = jenis; 
                    document.getElementById('input-keterangan-' + id).value = result.value; 
                    document.getElementById('form-ajukan-' + id).submit(); 
                } 
            }); 
        }

        function konfirmasiStatus(id, action, nama) { 
            let titleText = action === 'valid' ? 'Validasi Data?' : 'Tolak Data?'; 
            let iconType = action === 'valid' ? 'success' : 'warning'; 
            let confirmBtnColor = action === 'valid' ? '#10B981' : '#EF4444'; 
            
            Swal.fire({ 
                title: titleText, 
                text: "Untuk data: " + nama, 
                icon: iconType, 
                showCancelButton: true, 
                confirmButtonColor: confirmBtnColor, 
                confirmButtonText: 'Ya, Proses!' 
            }).then((result) => { 
                if (result.isConfirmed) document.getElementById('status-form-' + action + '-' + id).submit(); 
            }) 
        }

        function konfirmasiTolakEdit(id, nama) { 
            Swal.fire({ 
                title: 'Tolak Request Edit?', 
                text: "Kembalikan status data " + nama + " menjadi VALID?", 
                icon: 'question', 
                showCancelButton: true, 
                confirmButtonColor: '#d33', 
                confirmButtonText: 'Ya, Tolak!' 
            }).then((result) => { 
                if (result.isConfirmed) document.getElementById('status-form-tolak-edit-' + id).submit(); 
            }) 
        }

        function konfirmasiHapus(id, nama) { 
            Swal.fire({ 
                title: 'Hapus Data?', 
                text: "Data " + nama + " akan dihapus.", 
                icon: 'warning', 
                showCancelButton: true, 
                confirmButtonColor: '#d33', 
                confirmButtonText: 'Ya, Hapus!' 
            }).then((result) => { 
                if (result.isConfirmed) document.getElementById('delete-form-' + id).submit(); 
            }) 
        }
    </script>
</x-app-layout>