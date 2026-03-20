<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Arsip Surat Masuk Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('surat-masuk.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-bold mb-1">Asal / Pengirim Surat</label>
                            <input type="text" name="asal_surat" class="w-full border rounded px-3 py-2" placeholder="Contoh: Kantor Kecamatan Ponjong" required>
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Nomor Surat</label>
                            <input type="text" name="nomor_surat" class="w-full border rounded px-3 py-2" placeholder="Nomor yang tertera di surat" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-bold mb-1">Tanggal Surat</label>
                            <input type="date" name="tanggal_surat" class="w-full border rounded px-3 py-2" required>
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Perihal</label>
                            <input type="text" name="perihal" class="w-full border rounded px-3 py-2" placeholder="Contoh: Undangan Rapat Koordinasi" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1">Upload Scan Surat (PDF/JPG)</label>
                        <input type="file" name="file_surat" class="w-full border p-2 rounded bg-gray-50" accept=".pdf,.jpg,.jpeg,.png" required>
                        <p class="text-xs text-gray-500 mt-1">*Maksimal 2MB.</p>
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold mb-1">Keterangan Tambahan (Opsional)</label>
                        <textarea name="keterangan" class="w-full border rounded px-3 py-2" rows="2"></textarea>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700">Simpan Arsip</button>
                        <a href="{{ route('surat-masuk.index') }}" class="text-gray-600 px-4 py-2">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>