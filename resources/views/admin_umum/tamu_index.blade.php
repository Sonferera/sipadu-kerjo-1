<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buku Tamu Dinas') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-1">
                    <div class="bg-white p-6 shadow-sm rounded-lg">
                        <h3 class="font-bold text-lg mb-4 border-b pb-2">Catat Tamu Baru</h3>
                        <form action="{{ route('tamu.store') }}" method="POST" autocomplete="off">
                            @csrf
                            <div class="mb-3">
                                <label class="block text-xs font-bold mb-1">Tanggal & Jam</label>
                                <div class="flex gap-2">
                                    {{-- PERUBAHAN 1: Lebar input disesuaikan agar tidak terpotong --}}
                                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-3/5 border rounded p-2 text-sm" required>
                                    {{-- PERUBAHAN 2: Lebar input jam disesuaikan & format jam 24 jam --}}
                                    <input type="time" name="jam" value="{{ date('H:i') }}" class="w-2/5 border rounded p-2 text-sm" step="60">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="block text-xs font-bold mb-1">Nama Lengkap</label>
                                <input type="text" name="nama" class="w-full border rounded p-2 text-sm" required placeholder="Nama Tamu">
                            </div>
                            <div class="mb-3">
                                <label class="block text-xs font-bold mb-1">Instansi / Asal</label>
                                <input type="text" name="instansi" class="w-full border rounded p-2 text-sm" placeholder="Contoh: Polsek / Kec. Ponjong">
                            </div>
                            <div class="mb-3">
                                <label class="block text-xs font-bold mb-1">Jabatan</label>
                                <input type="text" name="jabatan" class="w-full border rounded p-2 text-sm" placeholder="Contoh: Babinsa">
                            </div>
                            <div class="mb-3">
                                <label class="block text-xs font-bold mb-1">Keperluan</label>
                                <textarea name="keperluan" class="w-full border rounded p-2 text-sm" rows="3" required placeholder="Tujuan kedatangan..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="block text-xs font-bold mb-1">Ditemui Oleh (Perangkat)</label>
                                <input type="text" name="penerima" value="{{ Auth::user()->name }}" class="w-full border rounded p-2 text-sm" required>
                            </div>
                            <button class="w-full bg-blue-600 text-white font-bold py-2 rounded hover:bg-blue-700">Simpan Data Tamu</button>
                        </form>
                    </div>
                </div>

                {{-- Tabel Riwayat --}}
                <div class="md:col-span-2">
                    <div class="bg-white p-6 shadow-sm rounded-lg overflow-x-auto">
                        <h3 class="font-bold text-lg mb-4">Riwayat Kunjungan</h3>
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Waktu</th>
                                    <th class="px-4 py-2 text-left">Tamu</th>
                                    <th class="px-4 py-2 text-left">Keperluan</th>
                                    <th class="px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($tamus as $t)
                                <tr>
                                    <td class="px-4 py-2 whitespace-nowrap">
                                        <div class="font-bold">{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $t->jam }} WIB</div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="font-bold">{{ $t->nama }}</div>
                                        <div class="text-xs text-gray-500">{{ $t->jabatan }} {{ $t->instansi ? '('.$t->instansi.')' : '' }}</div>
                                    </td>
                                    <td class="px-4 py-2">
                                        {{ $t->keperluan }}
                                        <div class="text-xs text-gray-400 mt-1">Penerima: {{ $t->penerima }}</div>
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        <form action="{{ route('tamu.destroy', $t->id) }}" method="POST" class="form-hapus">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold text-xs uppercase tracking-wider border border-red-600 px-2 py-1 rounded hover:bg-red-50 transition">
                                                HAPUS
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada data tamu.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        const deleteForms = document.querySelectorAll('.form-hapus');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Hapus Data Tamu?',
                    text: "Data kunjungan ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif
    </script>
</x-app-layout>