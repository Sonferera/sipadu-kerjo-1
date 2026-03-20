<x-app-layout>
    {{-- CDN SWEETALERT2 --}}
    <x-slot name="head">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🏢 Master Data Pejabat & Akun Login
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- ================= FORM TAMBAH (KIRI - 1 Bagian) ================= --}}
                <div class="md:col-span-1">
                    <div class="sticky top-6">
                        <div class="bg-white shadow-lg rounded-xl overflow-hidden border-t-4 border-blue-600">
                            <div class="bg-blue-50 px-6 py-4 border-b border-blue-100 flex items-center gap-3">
                                <div class="bg-blue-600 text-white p-1.5 rounded-lg shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>
                                <h3 class="font-bold text-gray-800">Form Tambah Baru</h3>
                            </div>

                            <div class="p-6">
                                <form action="{{ route('pejabat.store') }}" method="POST" autocomplete="off">
                                    @csrf

                                    {{-- NAMA --}}
                                    <div class="mb-4">
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Lengkap</label>
                                        <input type="text" name="nama" class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm" required placeholder="Contoh: Budi Santoso">
                                    </div>

                                    {{-- NIP --}}
                                    <div class="mb-4">
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">NIP / NIAP</label>
                                        <input type="text" name="nip" class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm" placeholder="Kosongkan jika tidak ada">
                                    </div>

                                    {{-- JABATAN --}}
                                    <div class="mb-4">
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Jabatan</label>
                                        <select name="jabatan" id="jabatan_select" class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm bg-white" required onchange="toggleWilayah()">
                                            <option value="">-- Pilih Jabatan --</option>
                                            
                                            <optgroup label="Wilayah">
                                                <option value="Ketua RT">Ketua RT</option>
                                                <option value="Ketua RW">Ketua RW</option>
                                            </optgroup>

                                            <optgroup label="Perangkat Dusun">
                                                <option value="Kepala Dukuh">Kepala Dukuh</option>
                                                <option value="Bendahara">Bendahara</option>
                                                <option value="Sekretaris">Sekretaris</option>
                                                <option value="Seksi Pembangunan">Seksi Pembangunan</option>
                                                <option value="Seksi Keamanan">Seksi Keamanan</option>
                                            </optgroup>
                                        </select>
                                    </div>

                                    {{-- WILAYAH RT/RW --}}
                                    <div class="grid grid-cols-2 gap-3 mb-5 p-3 bg-gray-50 rounded-lg border border-dashed border-gray-300" id="wilayah_container">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 mb-1">No RT</label>
                                            <input type="text" name="no_rt" id="input_rt" class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-200 text-sm text-center" placeholder="01">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 mb-1">No RW</label>
                                            <input type="text" name="no_rw" id="input_rw" class="w-full border-gray-300 rounded focus:border-blue-500 focus:ring-blue-200 text-sm text-center" placeholder="01">
                                        </div>
                                    </div>

                                    <div class="relative flex py-2 items-center mb-2">
                                        <div class="flex-grow border-t border-gray-200"></div>
                                        <span class="flex-shrink-0 mx-2 text-gray-400 text-[10px] font-bold uppercase tracking-wider">Akun Login</span>
                                        <div class="flex-grow border-t border-gray-200"></div>
                                    </div>

                                    {{-- USERNAME & EMAIL --}}
                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Username</label>
                                            <div class="relative">
                                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                                </span>
                                                <input type="text" name="username" class="w-full pl-9 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm bg-gray-50" required placeholder="cth: rt01">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email</label>
                                            <input type="email" name="email" class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm" required placeholder="email@contoh.com">
                                        </div>

                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password</label>
                                            <div class="relative">
                                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                                </span>
                                                <input type="password" name="password" class="w-full pl-9 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition text-sm bg-gray-50" required placeholder="********">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- CHECKBOX AKTIF --}}
                                    <div class="mt-4 mb-6">
                                        <label class="inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="status_aktif" value="1" checked class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 w-4 h-4">
                                            <span class="ml-2 text-sm text-gray-600">Set Status <b>Aktif</b></span>
                                        </label>
                                    </div>

                                    <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg font-bold hover:bg-blue-700 transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5 text-sm flex justify-center items-center gap-2">
                                        <span>Simpan Data</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= TABEL DAFTAR (KANAN - 2 Bagian) ================= --}}
                <div class="md:col-span-2">
                    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-lg text-gray-800">Daftar Pejabat</h3>
                                <p class="text-xs text-gray-500">Kelola data pejabat desa dan akses sistem.</p>
                            </div>
                            <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full border border-blue-200">
                                Total: {{ $pejabats->count() }}
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama & NIP</th>
                                        {{-- KOLOM BARU KHUSUS USERNAME --}}
                                        <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Username</th>
                                        <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jabatan & Wilayah</th>
                                        <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($pejabats as $p)
                                    <tr class="hover:bg-blue-50 transition duration-150">
                                        {{-- KOLOM 1: NAMA & NIP --}}
                                        <td class="px-5 py-4 align-top">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 font-bold text-lg border border-gray-300">
                                                    {{ substr($p->nama, 0, 1) }}
                                                </div>
                                                <div class="ml-3">
                                                    <div class="text-sm font-bold text-gray-900">{{ $p->nama }}</div>
                                                    <div class="text-xs text-gray-500 font-mono">NIP: {{ $p->nip ?? '-' }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- KOLOM 2: USERNAME (KOLOM BARU) --}}
                                        <td class="px-5 py-4 align-top">
                                            <div class="flex items-center bg-gray-100 px-3 py-1.5 rounded-lg border border-gray-200 w-max">
                                                <svg class="w-3.5 h-3.5 text-gray-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                <span class="text-sm font-medium text-gray-700 font-mono">
                                                    {{ $p->user->username ?? 'Deleted' }}
                                                </span>
                                            </div>
                                        </td>

                                        {{-- KOLOM 3: JABATAN --}}
                                        <td class="px-5 py-4 align-top">
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-md bg-blue-100 text-blue-800 mb-1">
                                                {{ $p->jabatan }}
                                            </span>
                                            <div class="text-sm text-gray-600 mt-1 font-medium">
                                                @if($p->jabatan == 'Kepala Dukuh')
                                                    Satu Pedukuhan
                                                @elseif($p->jabatan == 'Ketua RW')
                                                    Wilayah RW {{ $p->user->no_rw ?? '-' }}
                                                @elseif($p->jabatan == 'Ketua RT')
                                                    RT {{ $p->user->no_rt ?? '-' }} / RW {{ $p->user->no_rw ?? '-' }}
                                                @endif
                                            </div>
                                        </td>

                                        {{-- KOLOM 4: STATUS --}}
                                        <td class="px-5 py-4 whitespace-nowrap text-center align-middle">
                                            @if($p->status_aktif)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        {{-- KOLOM 5: AKSI --}}
                                        <td class="px-5 py-4 whitespace-nowrap text-center text-sm font-medium align-middle">
                                            <form id="delete-form-{{ $p->id }}" action="{{ route('pejabat.destroy', $p->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete({{ $p->id }}, '{{ $p->nama }}')" class="text-red-500 hover:text-white hover:bg-red-500 border border-red-200 hover:border-red-500 p-2 rounded-lg transition duration-200" title="Hapus Permanen">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 bg-gray-50 italic">
                                            Belum ada data pejabat.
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
    </div>

    {{-- SCRIPTS --}}
    <script>
        // 1. POPUP ALERT
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000,
                toast: true,
                position: 'top-end'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                html: '<ul class="text-left text-sm">@foreach($errors->all() as $error)<li>• {{ $error }}</li>@endforeach</ul>',
            });
        @endif

        // 2. CONFIRM DELETE
        function confirmDelete(id, nama) {
            Swal.fire({
                title: 'Hapus data ini?',
                text: "Anda akan menghapus " + nama + " beserta akun loginnya.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }

        // 3. LOGIKA FORM WILAYAH
        function toggleWilayah() {
        let jabatan = document.getElementById('jabatan_select').value;
        let rtInput = document.getElementById('input_rt');
        let rwInput = document.getElementById('input_rw');
        let container = document.getElementById('wilayah_container');

        // Daftar jabatan yang TIDAK butuh RT/RW (Tingkat Dusun)
        const jabatanDusun = ['Kepala Dukuh', 'Bendahara', 'Sekretaris', 'Seksi Pembangunan', 'Seksi Keamanan'];

        // Reset dulu ke kondisi aktif
        rtInput.disabled = false;
        rwInput.disabled = false;
        rtInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
        rwInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
        container.classList.remove('opacity-50');
        rtInput.placeholder = '01';
        rwInput.placeholder = '01';

        // Logika Pengecekan
        if (jabatan === 'Ketua RW') {
            // RW hanya butuh No RW, RT dimatikan
            rtInput.value = '';
            rtInput.disabled = true;
            rtInput.classList.add('bg-gray-100', 'cursor-not-allowed');
            rtInput.placeholder = '-';
        } 
        else if (jabatanDusun.includes(jabatan)) {
            // Perangkat Dusun tidak butuh RT maupun RW
            rtInput.value = '';
            rwInput.value = '';
            rtInput.disabled = true;
            rwInput.disabled = true;
            container.classList.add('opacity-50');
            rtInput.placeholder = '-';
            rwInput.placeholder = '-';
        }
    }
    </script>
</x-app-layout>