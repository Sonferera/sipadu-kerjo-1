<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIPADU') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @if (isset($head))
            {{ $head }}
        @endif
    </head>
    <body class="font-sans antialiased bg-gray-100">
        
        {{-- WRAPPER UTAMA --}}
        <div x-data="{ sidebarOpen: false }" class="bg-gray-100 min-h-screen">
            
            {{-- 1. SIDEBAR (Melayang di Kiri) --}}
            @include('layouts.navigation')

            {{-- 2. KONTEN UTAMA --}}
            {{-- PERBAIKAN: lg:ml-64 memberi jarak kiri agar tidak ketabrak sidebar --}}
            <div class="flex flex-col min-h-screen transition-all duration-300 lg:ml-64">
                
                {{-- HEADER ATAS --}}
                <header class="flex justify-between items-center py-4 px-6 bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
                    <div class="flex items-center">
                        <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        
                        @if (isset($header))
                            <div class="font-semibold text-xl text-gray-800 leading-tight">
                                {{ $header }}
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none transition duration-150 ease-in-out">
                                    <div class="text-right hidden sm:block mr-2">
                                        <div class="font-bold text-gray-700">{{ Auth::user()->name }}</div>
                                        <div class="text-xs text-gray-400">{{ Auth::user()->email }}</div>
                                    </div>
                                    <div class="bg-gray-200 p-2 rounded-full">
                                        <svg class="fill-current h-4 w-4 text-gray-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                {{-- ISI KONTEN --}}
                <main class="flex-1 p-6">
                    {{ $slot }}
                </main>

                {{-- FOOTER (Opsional) --}}
                <footer class="bg-white border-t border-gray-200 p-4 text-center text-xs text-gray-400">
                    &copy; {{ date('Y') }} Sistem Informasi SIPADU - KKN Desa Genjahan
                </footer>
            </div>
        </div>
    </body>
</html>