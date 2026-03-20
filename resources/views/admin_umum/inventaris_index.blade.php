<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buku Inventaris & Kekayaan Dusun') }}
        </h2>
    </x-slot>

    {{-- Tambahkan CDN SweetAlert2 di sini atau di layout utama (app.blade.php) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white p-6 shadow-sm rounded-lg mb-6">
                <h3 class="font-bold text-lg mb-4 border-b pb-2">➕ Tambah Aset / Barang Baru</h3>
                <form action="{{ route('inventaris.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold mb-1">Nama Barang</label>
                            <input type="text" name="nama_barang" class="w-full border rounded p-2 text-sm" required placeholder="Contoh: Laptop Acer">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Asal Barang</label>
                            <select name="asal_barang" class="w-full border rounded p-2 text-sm">
                                <option>Pembelian Desa</option>
                                <option>Sumbangan/Hibah</option>
                                <option>Swadaya Warga</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Tgl Perolehan</label>
                            <input type="date" name="tanggal_perolehan" value="{{ date('Y-m-d') }}" class="w-full border rounded p-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Jumlah</label>
                            <input type="number" name="jumlah" value="1" class="w-full border rounded p-2 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Kondisi Awal</label>
                            <select name="kondisi" class="w-full border rounded p-2 text-sm">
                                <option>Baik</option>
                                <option>Rusak Ringan</option>
                                <option>Rusak Berat</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4 text-right">
                        <button class="bg-green-600 text-white font-bold py-2 px-6 rounded hover:bg-green-700">Simpan ke Inventaris</button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 shadow-sm rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Nama Barang</th>
                            <th class="px-4 py-2 text-left">Asal & Tahun</th>
                            <th class="px-4 py-2 text-center">Jumlah</th>
                            <th class="px-4 py-2 text-center">Kondisi Saat Ini</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($barangs as $b)
                        <tr>
                            <td class="px-4 py-2">
                                <div class="font-bold">{{ $b->nama_barang }}</div>
                                <div class="text-xs text-gray-500">{{ $b->kode_barang ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-2">
                                <div>{{ $b->asal_barang }}</div>
                                <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($b->tanggal_perolehan)->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-2 text-center font-bold">{{ $b->jumlah }}</td>
                            <td class="px-4 py-2 text-center">
                                <form action="{{ route('inventaris.update', $b->id) }}" method="POST" class="flex items-center justify-center gap-2">
                                    @csrf @method('PUT')
                                    <select name="kondisi" class="text-xs border rounded p-1 {{ $b->kondisi == 'Baik' ? 'text-green-600' : 'text-red-600' }}">
                                        <option {{ $b->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                                        <option {{ $b->kondisi == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                        <option {{ $b->kondisi == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                                    </select>
                                    {{-- Tombol simpan kecil ini opsional bisa diberi notifikasi juga jika mau --}}
                                    <button class="text-blue-600 hover:text-blue-900 font-bold text-xs uppercase tracking-wider border border-blue-600 px-2 py-1 rounded hover:bg-blue-50 transition" title="Simpan Perubahan Kondisi">
                                        SIMPAN
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-2 text-center">
                                {{-- PERUBAHAN: Menghapus onsubmit="return confirm..." dan menambahkan class "form-hapus" --}}
                                <form action="{{ route('inventaris.destroy', $b->id) }}" method="POST" class="form-hapus">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold text-xs uppercase tracking-wider border border-red-600 px-2 py-1 rounded hover:bg-red-50 transition">
                                        HAPUS
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="p-4 text-center text-gray-500">Belum ada data inventaris.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- SCRIPT SWEETALERT --}}
    <script>
        // 1. Cek apakah ada session 'success' dari Controller (untuk notifikasi tambah/edit data)
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif

        // 2. Menangani Tombol Hapus dengan Konfirmasi SweetAlert
        const deleteForms = document.querySelectorAll('.form-hapus');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Mencegah form submit langsung

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data inventaris ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // Submit form manual jika user klik Ya
                    }
                });
            });
        });
    </script>

</x-app-layout>