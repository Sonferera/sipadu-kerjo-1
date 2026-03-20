<x-app-layout>
    {{-- 1. TAMBAHKAN CDN SWEETALERT2 DI SINI AGAR POPUP MUNCUL --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Layanan Surat Pengantar') }}
        </h2>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Bagian Filter & Tombol Tambah (TIDAK ADA PERUBAHAN) --}}
                <div class="flex flex-col md:flex-row justify-between mb-4 gap-4">
                    @if(in_array(auth()->user()->role, ['rt', 'rw', 'dukuh', 'admin']))
                        <a href="{{ route('surat.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow-sm">
                            + Buat Pengantar Baru
                        </a>
                    @else
                        <div></div> 
                    @endif

                    <form method="GET" action="{{ route('surat.index') }}" class="flex gap-2">
                        <select name="filter_status" class="border-gray-300 rounded text-sm cursor-pointer" onchange="this.form.submit()">
                            <option value="">- Semua Surat Aktif -</option>
                            <option value="pending" {{ request('filter_status') == 'pending' ? 'selected' : '' }}>⏳ Menunggu Validasi</option>
                            <option value="disetujui" {{ request('filter_status') == 'disetujui' ? 'selected' : '' }}>✅ Disetujui</option>
                            <option value="ditolak" {{ request('filter_status') == 'ditolak' ? 'selected' : '' }}>⛔ Ditolak</option>
                            <option value="arsip" {{ request('filter_status') == 'arsip' ? 'selected' : '' }}>🗄️ Arsip / Sampah</option>
                        </select>
                    </form>
                </div>

                {{-- Tabel Data --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl & Jenis</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemohon</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-1/4">Keterangan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-1/5">Usulan / Catatan RT</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($surats as $s)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm align-top">
                                    <div class="font-bold text-gray-800">{{ $s->created_at->format('d/m/Y') }}</div>
                                    <div class="text-xs text-gray-500 uppercase mt-1">{{ str_replace('_', ' ', $s->jenis_surat) }}</div>
                                    @if($s->no_surat)
                                        <div class="text-xs bg-green-100 text-green-800 px-1 rounded inline-block mt-1 font-mono">{{ $s->no_surat }}</div>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-sm">
                                    <div class="font-bold text-gray-700">
                                        {{ $s->penduduk->nama ?? '⚠️ Penduduk Terhapus' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        NIK: {{ $s->penduduk->nik ?? '-' }}
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-sm align-top">
                                    @if($s->status == 'pending')
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs font-bold">Pending</span>
                                    @elseif($s->status == 'disetujui')
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">Disetujui</span>
                                    @else
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">Ditolak</span>
                                        {{-- Gunakan tanda petik agar string aman --}}
                                        <button onclick="showReason('{{ addslashes($s->alasan_penolakan) }}')" class="text-blue-600 underline text-xs block mt-1 hover:text-blue-800 cursor-pointer">
                                            Lihat Alasan
                                        </button>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-sm text-gray-600 align-top italic">
                                    "{{ $s->keterangan }}"
                                </td>

                                <td class="px-4 py-3 text-sm align-top">
                                    @if($s->usulan_perubahan)
                                        <div class="bg-blue-50 border border-blue-200 p-2 rounded text-xs text-blue-700">
                                            <div class="font-bold mb-1">🔔 Catatan RT:</div>
                                            {{ $s->usulan_perubahan }}
                                        </div>
                                    @else
                                        <span class="text-gray-300 text-xs">-</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center text-sm align-top">
                                    @if(request('filter_status') == 'arsip')
                                        @if(auth()->user()->role != 'rt')
                                            {{-- PERBAIKAN: Gunakan Route Langsung di Onclick untuk efisiensi --}}
                                            <button onclick="modalRestore('{{ route('surat.restore', $s->id) }}')" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600">Kembalikan</button>
                                        @else
                                            <span class="text-gray-400 text-xs italic cursor-not-allowed">Hanya Lihat</span>
                                        @endif
                                    @else
                                        <div class="flex flex-col gap-2">
                                            
                                            {{-- TOMBOL ACC / TOLAK --}}
                                            @if($s->status == 'pending' && auth()->user()->role != 'rt')
                                                <div class="flex gap-1 justify-center">
                                                    {{-- PERBAIKAN: Kirim URL Route ke JavaScript, bukan ID --}}
                                                    <button onclick="modalACC('{{ route('surat.updateStatus', $s->id) }}')" class="bg-green-600 text-white px-2 py-1 rounded text-xs hover:bg-green-700">ACC</button>
                                                    <button onclick="modalTolak('{{ route('surat.updateStatus', $s->id) }}')" class="bg-red-600 text-white px-2 py-1 rounded text-xs hover:bg-red-700">Tolak</button>
                                                </div>
                                            @endif

                                            <a href="{{ route('surat.cetakDraft', $s->id) }}" target="_blank" class="bg-gray-200 text-gray-700 border border-gray-400 hover:bg-gray-300 text-xs py-1 px-2 rounded flex items-center justify-center gap-1 w-full">
                                                🖨️ Cetak Draft
                                            </a>

                                            @if(auth()->user()->role != 'rt' && $s->status == 'disetujui')
                                                <a href="{{ route('surat.cetakPDF', $s->id) }}" target="_blank" class="bg-green-600 text-white hover:bg-green-700 text-xs py-1 px-2 rounded flex items-center justify-center gap-1 font-bold shadow-sm w-full">
                                                    ✅ Cetak Sah
                                                </a>
                                            @endif

                                            @if(auth()->user()->role != 'rt')
                                                <div class="flex justify-center gap-2 mt-1">
                                                    <a href="{{ route('surat.edit', $s->id) }}" class="text-blue-600 text-xs hover:underline">Edit</a>
                                                    <span class="text-gray-300">|</span>
                                                    <button onclick="modalArsip('{{ route('surat.destroy', $s->id) }}')" class="text-red-600 text-xs hover:underline">Arsip</button>
                                                </div>
                                            @endif

                                            @if(auth()->user()->role == 'rt' && $s->status != 'disetujui')
                                                <button onclick="modalUsulan('{{ route('surat.simpanUsulan', $s->id) }}', '{{ addslashes($s->usulan_perubahan) }}')" class="text-blue-600 text-xs border border-blue-600 px-2 py-1 rounded hover:bg-blue-50 mt-1 mx-auto block w-full">
                                                    {{ $s->usulan_perubahan ? 'Edit Usulan' : 'Beri Usulan' }}
                                                </button>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada data surat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. JAVASCRIPT YANG SUDAH DIPERBAIKI (MENGGUNAKAN DYNAMIC FORM) --}}
    <script>
        // Fungsi menampilkan alasan penolakan
        function showReason(reason) { 
            Swal.fire({ title: 'Alasan Penolakan', text: reason, icon: 'info', confirmButtonText: 'Tutup' }); 
        }
        
        // Fungsi Modal Tolak (Dinamis)
        function modalTolak(url) {
            Swal.fire({
                title: 'Tolak Surat?', 
                input: 'textarea', 
                inputPlaceholder: 'Tulis alasan penolakan...', 
                icon: 'warning',
                showCancelButton: true, 
                confirmButtonColor: '#d33', 
                confirmButtonText: 'Tolak Surat',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) { return 'Anda harus menulis alasan penolakan!' }
                }
            }).then((res) => { 
                if (res.isConfirmed && res.value) { 
                    // Isi form dinamis
                    let form = document.getElementById('form-dinamis-tolak');
                    form.action = url; // Set URL tujuan sesuai tombol yg diklik
                    document.getElementById('input-alasan-penolakan').value = res.value;
                    form.submit(); 
                }
            });
        }

        // Fungsi Modal ACC (Dinamis)
        function modalACC(url) {
            Swal.fire({
                title: 'Setujui Surat?', 
                text: 'Nomor surat akan digenerate otomatis. Lanjutkan?', 
                icon: 'question', 
                showCancelButton: true, 
                confirmButtonColor: '#10B981', 
                confirmButtonText: 'Ya, ACC',
                cancelButtonText: 'Batal'
            }).then((res) => { 
                if (res.isConfirmed) { 
                    let form = document.getElementById('form-dinamis-acc');
                    form.action = url;
                    form.submit(); 
                }
            });
        }

        // Fungsi Modal Usulan (Dinamis)
        function modalUsulan(url, val) {
            Swal.fire({ 
                title: 'Usulan / Catatan RT', 
                input: 'textarea', 
                inputValue: val, 
                inputPlaceholder: 'Tulis usulan perbaikan data...',
                showCancelButton: true, 
                confirmButtonText: 'Simpan Catatan',
                cancelButtonText: 'Batal'
            }).then((res) => { 
                if (res.isConfirmed) { 
                    let form = document.getElementById('form-dinamis-usulan');
                    form.action = url;
                    document.getElementById('input-usulan-rt').value = res.value;
                    form.submit(); 
                }
            });
        }

        // Fungsi Modal Arsip/Hapus (Dinamis)
        function modalArsip(url) {
            Swal.fire({
                title: 'Arsipkan Surat?', 
                text: "Data akan dipindahkan ke tab Arsip (Sampah).", 
                icon: 'warning', 
                showCancelButton: true, 
                confirmButtonColor: '#d33', 
                confirmButtonText: 'Ya, Arsipkan!',
                cancelButtonText: 'Batal'
            }).then((result) => { 
                if (result.isConfirmed) { 
                    let form = document.getElementById('form-dinamis-delete');
                    form.action = url;
                    form.submit(); 
                } 
            })
        }

        // Fungsi Restore (Dinamis)
        function modalRestore(url) {
            let form = document.getElementById('form-dinamis-restore');
            form.action = url;
            form.submit();
        }
    </script>
    
    {{-- 3. FORM DINAMIS (HANYA PERLU 1 SET FORM UNTUK SEMUA BARIS) --}}
    {{-- Ini lebih ringan daripada meloop form sebanyak data --}}
    
    <form id="form-dinamis-acc" method="POST" style="display: none;"> 
        @csrf 
        <input type="hidden" name="status" value="disetujui"> 
    </form>

    <form id="form-dinamis-tolak" method="POST" style="display: none;"> 
        @csrf 
        <input type="hidden" name="status" value="ditolak"> 
        <input type="hidden" name="alasan_penolakan" id="input-alasan-penolakan"> 
    </form>

    <form id="form-dinamis-usulan" method="POST" style="display: none;"> 
        @csrf 
        <input type="hidden" name="usulan_perubahan" id="input-usulan-rt"> 
    </form>

    <form id="form-dinamis-delete" method="POST" style="display: none;"> 
        @csrf 
        @method('DELETE') 
    </form>

    <form id="form-dinamis-restore" method="POST" style="display: none;"> 
        @csrf 
    </form>

</x-app-layout>