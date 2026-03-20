{{-- OVERLAY BACKGROUND (MOBILE ONLY) --}}
<div :class="sidebarOpen ? 'block' : 'hidden'" @click="sidebarOpen = false" class="fixed z-20 inset-0 bg-black opacity-50 transition-opacity lg:hidden"></div>

{{-- SIDEBAR CONTAINER --}}
{{-- Perubahan: Menghapus lg:static agar selalu fixed, dan memastikan z-index tinggi --}}
<div :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'" 
     class="fixed z-30 inset-y-0 left-0 w-64 transition duration-300 transform bg-white border-r border-gray-200 overflow-y-auto lg:translate-x-0">
    
    {{-- LOGO AREA --}}
    <div class="flex items-center justify-center mt-8 border-b border-gray-100 pb-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('dashboard') }}">
    {{-- Ganti 'logo_desa.png' sesuai nama file Anda --}}
    <img src="{{ asset('img/logogk.png') }}" alt="Logo Desa" class="w-10 h-10 object-contain">
</a>
            <span class="text-gray-800 text-2xl font-bold uppercase tracking-wide">SIPADU</span>
        </div>
    </div>

    {{-- MENU LINKS --}}
    <nav class="mt-6 px-4 space-y-2 mb-10">
        
        {{-- Dashboard --}}
        @if(auth()->user()->role != 'bendahara')
        <x-nav-link-sidebar :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            Dashboard
        </x-nav-link-sidebar>

        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-5 mb-2">Master Data</p>

        <x-nav-link-sidebar :href="route('penduduk.index')" :active="request()->routeIs('penduduk.*')">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            Data Penduduk
        </x-nav-link-sidebar>

        @if(auth()->user()->role == 'admin')
        <x-nav-link-sidebar :href="route('pejabat.index')" :active="request()->routeIs('pejabat.*')">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            Data Pejabat
        </x-nav-link-sidebar>
        @endif

        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-5 mb-2">Administrasi</p>

        <x-nav-link-sidebar :href="route('surat.index')" :active="request()->routeIs('surat.*')">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            Layanan Surat
        </x-nav-link-sidebar>

        @if(auth()->user()->role != 'rt')
        <x-nav-link-sidebar :href="route('surat-masuk.index')" :active="request()->routeIs('surat-masuk.*')">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            Surat Masuk
        </x-nav-link-sidebar>
        @endif

        <x-nav-link-sidebar :href="route('ekspedisi.index')" :active="request()->routeIs('ekspedisi.*')">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Ekspedisi Surat
        </x-nav-link-sidebar>

        @if(auth()->user()->role != 'rt')
            <x-nav-link-sidebar :href="route('rapat.index')" :active="request()->routeIs('rapat.*')">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Adm. Rapat
            </x-nav-link-sidebar>
        @endif

            @endif

            @if(auth()->user()->role != 'null')
            <x-nav-link-sidebar :href="route('kas.index')" :active="request()->routeIs('kas.*')">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Buku Kas
            </x-nav-link-sidebar>
            @endif
            
        @if(auth()->user()->role != 'bendahara')
            <x-nav-link-sidebar :href="route('tamu.index')" :active="request()->routeIs('tamu.*')">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buku Tamu
            </x-nav-link-sidebar>
        @endif

            @if(auth()->user()->role != 'rt' && auth()->user()->role != 'bendahara')

            <x-nav-link-sidebar :href="route('inventaris.index')" :active="request()->routeIs('inventaris.*')">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                Inventaris
            </x-nav-link-sidebar>
        @endif
    </nav>
</div>