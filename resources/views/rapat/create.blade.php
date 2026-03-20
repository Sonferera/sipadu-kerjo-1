<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Agenda Rapat Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('rapat.store') }}" method="POST" autocomplete="off">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-bold text-sm mb-1">Agenda Utama / Judul Rapat</label>
                        <input type="text" name="judul_rapat" class="w-full border-gray-300 rounded-md shadow-sm" required placeholder="Contoh: Rapat Persiapan 17 Agustus">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-bold text-sm mb-1">Tanggal</label>
                            <input type="date" name="tanggal" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                        <div>
                            <label class="block font-bold text-sm mb-1">Waktu Mulai</label>
                            <input type="time" name="waktu_mulai" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-sm mb-1">Tempat Pelaksanaan</label>
                        <input type="text" name="tempat" class="w-full border-gray-300 rounded-md shadow-sm" required placeholder="Contoh: Balai Dusun Genjahan">
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div>
                            <label class="block font-bold text-sm mb-1">Jenis Rapat</label>
                            <select name="jenis_rapat" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>Rutin</option>
                                <option>Insidentil</option>
                                <option>Musyawarah Dusun</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-sm mb-1">Pimpinan Rapat</label>
                            <input type="text" name="pimpinan_rapat" class="w-full border-gray-300 rounded-md shadow-sm" required placeholder="Nama Pimpinan">
                        </div>
                        <div>
                            <label class="block font-bold text-sm mb-1">Notulis</label>
                            <input type="text" name="notulis" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ Auth::user()->name }}">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-6 rounded hover:bg-blue-700 shadow-lg">
                            Buat Draft & Lanjut Isi Notulen &rarr;
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>