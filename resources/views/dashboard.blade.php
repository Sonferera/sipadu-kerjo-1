<x-app-layout>
    <x-slot name="header">
        {{-- BAGIAN PESAN SUKSES/ERROR --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Gagal!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center mt-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Dashboard Overview') }}
            </h2>
            <div class="mt-2 md:mt-0 px-4 py-2 bg-white rounded-full shadow-sm text-sm text-gray-600 border border-gray-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                @if(auth()->user()->role == 'rt') 
                    Wilayah RT {{ auth()->user()->no_rt }} / RW {{ auth()->user()->no_rw }}
                @elseif(auth()->user()->role == 'rw')
                    Wilayah RW {{ auth()->user()->no_rw }}
                @elseif(auth()->user()->role == 'dukuh')
                    Admin Dukuh (Full Access)
                @else
                    Administrator
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- 1. GRID ATAS: STATISTIK WARNA-WARNI --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                {{-- Kartu KK --}}
                <div class="relative overflow-hidden bg-gradient-to-br from-purple-600 to-indigo-500 rounded-2xl shadow-xl text-white p-6 transition hover:scale-105 duration-300">
                    <div class="relative z-10">
                        <div class="text-purple-100 text-sm font-medium uppercase tracking-wider">Total Kepala Keluarga</div>
                        <div class="text-5xl font-extrabold mt-2">{{ $total_kk }}</div>
                        <div class="mt-4 flex items-center gap-2 text-purple-100 text-xs bg-purple-700 bg-opacity-30 inline-block px-2 py-1 rounded-lg">
                            <span>Unit Keluarga Aktif</span>
                        </div>
                    </div>
                    <div class="absolute right-0 bottom-0 opacity-10 transform translate-x-2 translate-y-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                </div>
                            
                {{-- Kartu Penduduk --}}
                <div class="relative overflow-hidden bg-gradient-to-br from-blue-600 to-blue-400 rounded-2xl shadow-xl text-white p-6 transition hover:scale-105 duration-300">
                    <div class="relative z-10">
                        <div class="text-blue-100 text-sm font-medium uppercase tracking-wider">Total Penduduk Aktif</div>
                        <div class="text-5xl font-extrabold mt-2">{{ $total_aktif }}</div>
                        <div class="mt-4 flex items-center gap-2 text-blue-100 text-xs bg-blue-500 bg-opacity-30 inline-block px-2 py-1 rounded-lg">
                            <span>Tetap & Sementara</span>
                        </div>
                    </div>
                    <div class="absolute right-0 bottom-0 opacity-10 transform translate-x-2 translate-y-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                        </svg>
                    </div>
                </div>

                {{-- Kartu Laki-laki --}}
                <div class="relative overflow-hidden bg-gradient-to-br from-emerald-600 to-teal-400 rounded-2xl shadow-xl text-white p-6 transition hover:scale-105 duration-300">
                    <div class="relative z-10">
                        <div class="text-emerald-100 text-sm font-medium uppercase tracking-wider">Laki-laki</div>
                        <div class="text-4xl font-bold mt-2">{{ $total_laki }}</div>
                        <div class="mt-1 text-emerald-100 text-sm opacity-80">Jiwa</div>
                    </div>
                    <div class="absolute right-4 top-4 bg-white bg-opacity-20 p-2 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>

                {{-- Kartu Perempuan --}}
                <div class="relative overflow-hidden bg-gradient-to-br from-rose-500 to-pink-400 rounded-2xl shadow-xl text-white p-6 transition hover:scale-105 duration-300 md:col-span-3 lg:col-span-1">
                     <div class="relative z-10">
                        <div class="text-rose-100 text-sm font-medium uppercase tracking-wider">Perempuan</div>
                        <div class="text-4xl font-bold mt-2">{{ $total_perempuan }}</div>
                        <div class="mt-1 text-rose-100 text-sm opacity-80">Jiwa</div>
                    </div>
                    <div class="absolute right-4 top-4 bg-white bg-opacity-20 p-2 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>
            </div>
            
            {{-- 2. KARTU STATISTIK USIA (REQ PAK DUKUH) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 md:col-span-3">
                    <h3 class="text-gray-800 font-bold text-lg mb-6 flex items-center gap-2">
                        <span class="p-1 bg-yellow-100 rounded text-yellow-600">🎂</span>
                        Demografi Berdasarkan Usia
                    </h3>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        {{-- ANAK --}}
                        <div class="p-4 rounded-xl bg-pink-50 border border-pink-100 text-center transition hover:-translate-y-1 duration-300">
                            <div class="bg-pink-200 w-10 h-10 rounded-full flex items-center justify-center mx-auto mb-2 text-xl">🎈</div>
                            <div class="text-2xl font-extrabold text-pink-600">{{ $usia_anak }}</div>
                            <div class="text-xs font-bold text-pink-400 uppercase tracking-wide">Anak-anak</div>
                            <div class="text-[10px] text-pink-300 mt-1">(0-12 Th)</div>
                        </div>

                        {{-- REMAJA --}}
                        <div class="p-4 rounded-xl bg-cyan-50 border border-cyan-100 text-center transition hover:-translate-y-1 duration-300">
                            <div class="bg-cyan-200 w-10 h-10 rounded-full flex items-center justify-center mx-auto mb-2 text-xl">🎧</div>
                            <div class="text-2xl font-extrabold text-cyan-600">{{ $usia_remaja }}</div>
                            <div class="text-xs font-bold text-cyan-400 uppercase tracking-wide">Remaja</div>
                            <div class="text-[10px] text-cyan-300 mt-1">(13-18 Th)</div>
                        </div>

                        {{-- DEWASA --}}
                        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-center transition hover:-translate-y-1 duration-300">
                            <div class="bg-emerald-200 w-10 h-10 rounded-full flex items-center justify-center mx-auto mb-2 text-xl">💼</div>
                            <div class="text-2xl font-extrabold text-emerald-600">{{ $usia_dewasa }}</div>
                            <div class="text-xs font-bold text-emerald-400 uppercase tracking-wide">Dewasa</div>
                            <div class="text-[10px] text-emerald-300 mt-1">(19-59 Th)</div>
                        </div>

                        {{-- LANSIA --}}
                        <div class="p-4 rounded-xl bg-purple-50 border border-purple-100 text-center transition hover:-translate-y-1 duration-300">
                            <div class="bg-purple-200 w-10 h-10 rounded-full flex items-center justify-center mx-auto mb-2 text-xl">👴</div>
                            <div class="text-2xl font-extrabold text-purple-600">{{ $usia_lansia }}</div>
                            <div class="text-xs font-bold text-purple-400 uppercase tracking-wide">Lansia</div>
                            <div class="text-[10px] text-purple-300 mt-1">(60+ Th)</div>
                        </div>
                    </div>

                    {{-- Progress Bar Visual --}}
                    <div class="mt-6">
                        <div class="flex justify-between text-xs text-gray-400 mb-1">
                            <span>Komposisi Usia</span>
                            <span>Total: {{ $total_aktif }} Jiwa</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3 flex overflow-hidden">
                            @php 
                                $p_anak = $total_aktif > 0 ? ($usia_anak / $total_aktif) * 100 : 0;
                                $p_remaja = $total_aktif > 0 ? ($usia_remaja / $total_aktif) * 100 : 0;
                                $p_dewasa = $total_aktif > 0 ? ($usia_dewasa / $total_aktif) * 100 : 0;
                                $p_lansia = $total_aktif > 0 ? ($usia_lansia / $total_aktif) * 100 : 0;
                            @endphp
                            
                            <div class="bg-pink-400 h-3" style="width: {{ $p_anak }}%" title="Anak: {{ number_format($p_anak,1) }}%"></div>
                            <div class="bg-cyan-400 h-3" style="width: {{ $p_remaja }}%" title="Remaja: {{ number_format($p_remaja,1) }}%"></div>
                            <div class="bg-emerald-400 h-3" style="width: {{ $p_dewasa }}%" title="Dewasa: {{ number_format($p_dewasa,1) }}%"></div>
                            <div class="bg-purple-400 h-3" style="width: {{ $p_lansia }}%" title="Lansia: {{ number_format($p_lansia,1) }}%"></div>
                        </div>
                        
                        <div class="flex gap-4 mt-2 justify-center">
                            <div class="flex items-center gap-1 text-[10px] text-gray-500"><div class="w-2 h-2 rounded-full bg-pink-400"></div> Anak</div>
                            <div class="flex items-center gap-1 text-[10px] text-gray-500"><div class="w-2 h-2 rounded-full bg-cyan-400"></div> Remaja</div>
                            <div class="flex items-center gap-1 text-[10px] text-gray-500"><div class="w-2 h-2 rounded-full bg-emerald-400"></div> Dewasa</div>
                            <div class="flex items-center gap-1 text-[10px] text-gray-500"><div class="w-2 h-2 rounded-full bg-purple-400"></div> Lansia</div>
                        </div>
                    </div>
                </div>

                {{-- 3. KARTU GRAFIK / CHART --}}
                <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    {{-- GRAFIK 1: Pertumbuhan Per Bulan --}}
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                        <h3 class="text-gray-800 font-bold text-lg mb-4 flex items-center gap-2">
                            <span class="p-1 bg-blue-100 rounded text-blue-600">📈</span>
                            Data Masuk (Tahun {{ date('Y') }})
                        </h3>
                        <div class="h-64">
                            <canvas id="chartBulanan"></canvas>
                        </div>
                    </div>

                    {{-- GRAFIK 2: Pertumbuhan Per Tahun --}}
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                        <h3 class="text-gray-800 font-bold text-lg mb-4 flex items-center gap-2">
                            <span class="p-1 bg-indigo-100 rounded text-indigo-600">📅</span>
                            Tren Tahunan
                        </h3>
                        <div class="h-64">
                            <canvas id="chartTahunan"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. GRID BAWAH: STATUS & INFO DATABASE (YANG TADI ERROR) --}}
            {{-- Saya pindahkan ke SINI, di DALAM struktur utama, sebelum div penutup --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                
                {{-- KARTU STATUS ADMINISTRATIF --}}
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                    <h3 class="text-gray-800 font-bold text-lg mb-4 flex items-center gap-2">
                        <span class="p-1 bg-gray-100 rounded text-gray-600">📊</span>
                        Status Administratif
                    </h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-indigo-50 border border-indigo-100 flex flex-col items-center justify-center">
                            <span class="text-2xl font-extrabold text-indigo-600">{{ $tetap }}</span>
                            <span class="text-xs font-semibold text-indigo-400 uppercase mt-1">Warga Tetap</span>
                        </div>
                        
                        <div class="p-4 rounded-xl bg-orange-50 border border-orange-100 flex flex-col items-center justify-center">
                            <span class="text-2xl font-extrabold text-orange-600">{{ $sementara }}</span>
                            <span class="text-xs font-semibold text-orange-400 uppercase mt-1">Sementara</span>
                        </div>

                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 flex flex-col items-center justify-center opacity-75">
                            <span class="text-2xl font-extrabold text-gray-600">{{ $pindah }}</span>
                            <span class="text-xs font-semibold text-gray-400 uppercase mt-1">Pindah</span>
                        </div>

                        <div class="p-4 rounded-xl bg-gray-100 border border-gray-300 flex flex-col items-center justify-center opacity-75">
                            <span class="text-2xl font-extrabold text-gray-800">{{ $meninggal }}</span>
                            <span class="text-xs font-semibold text-gray-500 uppercase mt-1">Meninggal</span>
                        </div>
                    </div>
                </div>

                {{-- KARTU INFO DATABASE & BACKUP --}}
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col justify-between">
                    <div>
                        <h3 class="text-gray-800 font-bold text-lg mb-4 flex items-center gap-2">
                            <span class="p-1 bg-gray-100 rounded text-gray-600">ℹ️</span>
                            Info Database
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="text-sm text-gray-600">Total Record Database</div>
                                <div class="font-mono font-bold text-gray-800">{{ $total_data }} Baris</div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="text-sm text-gray-600">Status Sistem</div>
                                <div class="text-xs font-bold text-green-600 bg-green-100 px-2 py-1 rounded">ONLINE</div>
                            </div>

                            {{-- TOMBOL BACKUP MANUAL --}}
                            @if(in_array(auth()->user()->role, ['admin', 'dukuh']))
                                <div class="flex items-center justify-between p-3 bg-blue-50 border border-blue-100 rounded-lg">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-blue-800">Amankan Data</span>
                                        <span class="text-[10px] text-blue-600">Backup Manual ke .SQL</span>
                                    </div>
                                    <a href="{{ route('backup.download') }}" class="flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 px-3 rounded shadow transition transform hover:scale-105">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Download
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                        <p class="text-xs text-gray-400">
                            Data diperbarui secara real-time.<br>
                            SIPADU Kerjo 1 &copy; {{ date('Y') }}
                        </p>
                    </div>
                </div>

            </div>

        </div> {{-- END of max-w-7xl --}}
    </div> {{-- END of py-12 --}}

    {{-- SCRIPT CHART.JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // 1. CHART BULANAN (Bar Chart)
        const ctxBulan = document.getElementById('chartBulanan').getContext('2d');
        new Chart(ctxBulan, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Penduduk Baru Input',
                    data: @json($chart_bulan),
                    backgroundColor: 'rgba(59, 130, 246, 0.6)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                },
                plugins: { legend: { display: false } }
            }
        });

        // 2. CHART TAHUNAN (Line Chart)
        const ctxTahun = document.getElementById('chartTahunan').getContext('2d');
        new Chart(ctxTahun, {
            type: 'line',
            data: {
                labels: @json($chart_tahun_labels),
                datasets: [{
                    label: 'Total Data Masuk',
                    data: @json($chart_tahun_values),
                    borderColor: 'rgba(99, 102, 241, 1)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderWidth: 3,
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: 'rgba(99, 102, 241, 1)',
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 10 } }
                }
            }
        });
    </script>
</x-app-layout> 
{{-- PASTIKAN INI ADALAH BARIS TERAKHIR --}}