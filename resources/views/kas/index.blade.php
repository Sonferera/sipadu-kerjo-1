<x-app-layout>
    <x-slot name="head">
        {{-- LOAD SWEETALERT --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buku Kas Dusun') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- NOTIFIKASI SUKSES (ALERT) --}}
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex justify-between items-center" role="alert">
                    <div>
                        <p class="font-bold">Berhasil!</p>
                        <p>{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.style.display='none'" class="text-green-700 font-bold text-xl">&times;</button>
                </div>
            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm" role="alert">
                    <p class="font-bold">Terjadi Kesalahan!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                {{-- KARTU SALDO --}}
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl p-6 text-white shadow-lg transform transition hover:scale-105 duration-300">
                    <h3 class="font-medium text-blue-100 text-sm uppercase tracking-wider mb-1">Saldo Kas Saat Ini</h3>
                    <div class="text-3xl font-bold tracking-tight">
                        @php $saldoAkhir = $transaksi->last()->saldo_akhir ?? $saldoAwal; @endphp
                        Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                    </div>
                    <div class="mt-4 pt-4 border-t border-blue-400/30 flex items-center justify-between text-xs text-blue-100">
                        <span>Periode:</span>
                        <span class="font-bold bg-blue-700 px-2 py-1 rounded">{{ \Carbon\Carbon::create(null, $bulan)->isoFormat('MMMM') }} {{ $tahun }}</span>
                    </div>
                </div>

                {{-- PANEL FILTER & AKSI --}}
                <div class="md:col-span-2 bg-white rounded-xl p-6 shadow-md border border-gray-100">
                    <div class="flex flex-col h-full justify-center">
                        <form method="GET" action="{{ route('kas.index') }}" class="flex flex-wrap gap-4 items-end">
                            <div class="w-32">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Bulan</label>
                                <select name="bulan" class="w-full border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-200">
                                    @for($i=1; $i<=12; $i++)
                                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="w-24">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tahun</label>
                                <select name="tahun" class="w-full border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-200">
                                    @for($y=date('Y'); $y>=2024; $y--)
                                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                            
                            <button class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow transition">
                                Tampilkan
                            </button>

                            @if(auth()->user()->role != 'rt')
                                <a href="{{ route('kas.cetak', ['bulan'=>$bulan, 'tahun'=>$tahun]) }}" target="_blank" class="ml-auto bg-red-50 text-red-600 border border-red-200 px-4 py-2.5 rounded-lg text-sm font-bold flex items-center gap-2 hover:bg-red-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                                    Cetak PDF
                                </a>
                            @endif
                        </form>

                        {{-- TOMBOL PENGESAHAN --}}
                        @php $isFinal = $transaksi->first() && $transaksi->first()->status == 'final'; @endphp

                        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'rw') {{-- Admin=Dukuh --}}
                            
                            @if(!$isFinal && $transaksi->count() > 0)
                                <form id="form-tutup-buku" action="{{ route('kas.tutup-buku') }}" method="POST" class="mt-5 pt-5 border-t border-gray-100">
                                    @csrf
                                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                                    
                                    <button type="button" onclick="konfirmasiSahkan()" class="w-full bg-green-50 text-green-700 border border-green-200 py-2.5 rounded-lg font-bold hover:bg-green-100 shadow-sm flex justify-center items-center gap-2 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                        SAHKAN & KUNCI LAPORAN
                                    </button>
                                </form>

                            @elseif($isFinal && auth()->user()->role == 'admin')
                                <form id="form-buka-buku" action="{{ route('kas.buka-buku') }}" method="POST" class="mt-5 pt-5 border-t border-gray-100">
                                    @csrf
                                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                                    
                                    <button type="button" onclick="konfirmasiBuka()" class="w-full bg-orange-50 text-orange-700 border border-orange-200 py-2.5 rounded-lg font-bold hover:bg-orange-100 shadow-sm flex justify-center items-center gap-2 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" /></svg>
                                        BATALKAN PENGESAHAN (BUKA KUNCI)
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            @php $isFinal = $transaksi->first() && $transaksi->first()->status == 'final'; @endphp

            {{-- FORM INPUT TRANSAKSI --}}
            @if(auth()->user()->role != 'rt' && !$isFinal)
                <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6 mb-8 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
                    <h3 class="font-bold text-lg text-gray-800 mb-6 flex items-center gap-2">
                        <span class="bg-blue-100 text-blue-600 p-1.5 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                        </span>
                        Catat Transaksi Baru
                    </h3>
                    
                    <form action="{{ route('kas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Tanggal</label>
                                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-200" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Jenis</label>
                                <select name="jenis" class="w-full border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-200" required>
                                    <option value="masuk">📥 Masuk (Debet)</option>
                                    <option value="keluar">📤 Keluar (Kredit)</option>
                                </select>
                            </div>
                            {{-- LOGIKA KATEGORI LAINNYA --}}
                            <div class="md:col-span-2" x-data="{ kat: 'lainnya' }">
                                <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Kategori</label>
                                
                                {{-- Select Dropdown --}}
                                <select name="kategori" x-model="kat" class="w-full border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-200">
                                    <option value="operasional">Operasional</option>
                                    <option value="pembangunan">Pembangunan</option>
                                    <option value="sosial">Sosial</option>
                                    <option value="lainnya">Lainnya...</option>
                                </select>

                                {{-- Input Text Muncul jika 'Lainnya' dipilih --}}
                                <div x-show="kat === 'lainnya'" x-transition class="mt-2">
                                    <input type="text" name="kategori_lainnya" class="w-full border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-200 bg-blue-50" placeholder="Tulis nama kategori...">
                                </div>
                            </div>
                            
                            <div class="md:col-span-4">
                                <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Uraian Transaksi</label>
                                <input type="text" name="uraian" class="w-full border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-200" placeholder="Contoh: Iuran Warga RT 01..." required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Nominal (Rp)</label>
                                <input type="number" name="nominal" class="w-full border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-200" placeholder="0" required>
                            </div>
                            
                            <div class="md:col-span-10">
                                <label class="text-xs font-bold text-gray-500 uppercase mb-1 block">Foto Bukti (Opsional)</label>
                                <input type="file" name="bukti_transaksi" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                            
                            <div class="md:col-span-2 flex items-end">
                                <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-bold shadow-md text-sm transition">
                                    + Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            
            @elseif($isFinal)
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-8 flex items-center gap-4 text-yellow-800">
                    <div class="bg-yellow-100 p-2 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    </div>
                    <div>
                        <p class="font-bold text-lg">Buku Kas Terkunci</p>
                        <p class="text-sm opacity-90">Laporan bulan ini telah disahkan. Data tidak dapat diubah kecuali kunci dibuka oleh Kepala Dukuh.</p>
                    </div>
                </div>
            @endif

            {{-- TABEL DATA --}}
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-1/3">Uraian</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Masuk</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Keluar</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Saldo</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Bukti</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            {{-- SALDO AWAL --}}
                            <tr class="bg-blue-50/50">
                                <td colspan="4" class="px-6 py-3 text-right text-sm font-semibold text-gray-600">Saldo Awal Bulan Ini:</td>
                                <td class="px-6 py-3 text-right text-sm font-bold text-gray-800">{{ number_format($saldoAwal, 0, ',', '.') }}</td>
                                <td colspan="2"></td>
                            </tr>

                            @foreach($transaksi as $t)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }}
                                </td>
                                
                                <td class="px-6 py-4 text-sm">
                                    <div class="font-bold text-gray-800">{{ $t->uraian }}</div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-800 capitalize mt-1">
                                        {{ $t->kategori }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-mono {{ $t->jenis == 'masuk' ? 'text-green-600 font-bold bg-green-50/30' : 'text-gray-300' }}">
                                    {{ $t->jenis == 'masuk' ? number_format($t->nominal, 0, ',', '.') : '-' }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-mono {{ $t->jenis == 'keluar' ? 'text-red-600 font-bold bg-red-50/30' : 'text-gray-300' }}">
                                    {{ $t->jenis == 'keluar' ? number_format($t->nominal, 0, ',', '.') : '-' }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-mono font-bold text-gray-800">
                                    {{ number_format($t->saldo_akhir, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if($t->bukti_transaksi)
                                        <a href="{{ asset('storage/'.$t->bukti_transaksi) }}" target="_blank" class="text-blue-500 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 p-1.5 rounded-full inline-flex items-center justify-center transition" title="Lihat Bukti">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        </a>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if($t->status == 'draft' && auth()->user()->role == 'rt')
                                        <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded border border-gray-200">VIEW ONLY</span>
                                    @elseif(in_array(auth()->user()->role, ['admin', 'rw', 'bendahara']) || $t->status == 'draft')
                                        <div class="flex justify-center items-center gap-2">
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('kas.edit', $t->id) }}" class="text-yellow-600 hover:text-white hover:bg-yellow-500 border border-yellow-500 p-1.5 rounded transition" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                            </a>
                                            
                                            {{-- Tombol Hapus --}}
                                            <form id="form-hapus-kas-{{ $t->id }}" action="{{ route('kas.destroy', $t->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                    onclick="konfirmasihapus(
                                                        {{ $t->id }}, 
                                                        '{{ \Carbon\Carbon::create(null, $bulan)->isoFormat('MMMM') }}', 
                                                        '{{ $tahun }}', 
                                                        '{{ addslashes($t->uraian) }}', 
                                                        'Rp {{ number_format($t->nominal, 0, ',', '.') }}'
                                                    )" 
                                                    class="text-red-600 hover:text-white hover:bg-red-600 border border-red-500 p-1.5 rounded transition" title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-1 rounded border border-gray-200 uppercase flex items-center justify-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" /></svg>
                                            Terkunci
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT --}}
    <script>
        function konfirmasihapus(id, bulan, tahun, uraian, nominal) {
            Swal.fire({
                title: 'Hapus Kas?',
                html: `<div class="text-left text-sm bg-gray-50 p-4 rounded border border-gray-200">
                        <p><strong>Uraian:</strong> ${uraian}</p>
                        <p><strong>Nominal:</strong> ${nominal}</p>
                        <p><strong>Periode:</strong> ${bulan} ${tahun}</p>
                       </div>
                       <p class="mt-3 text-red-600 font-medium">Data yang dihapus tidak bisa dikembalikan.</p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus Data!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-hapus-kas-' + id).submit();
                }
            })
        }

        function konfirmasiSahkan() {
            Swal.fire({
                title: 'Sahkan Laporan?',
                text: "Laporan bulan ini akan dikunci. RW tidak bisa lagi mengubah data.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10B981', 
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Sahkan & Kunci!',
                cancelButtonText: 'Cek Kembali'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-tutup-buku').submit();
                }
            })
        }

        function konfirmasiBuka() {
            Swal.fire({
                title: 'Buka Kunci?',
                text: "Status laporan akan kembali menjadi DRAFT. RW/Bendahara dapat mengedit data kembali.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F59E0B', 
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Buka Kunci!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-buka-buku').submit();
                }
            })
        }
    </script>
</x-app-layout>