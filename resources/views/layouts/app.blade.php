
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Monitoring P2P') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div
        x-data="{ sidebarOpen: true, mobileSidebarOpen: false }"
        class="min-h-screen bg-gray-100"
    >

        @include('layouts.navigation')

        <!-- Area Konten -->
        <div
            class="min-h-screen transition-all duration-300"
            :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-20'"
        >

            <!-- Header Atas -->
            <header class="sticky top-0 z-30 bg-white border-b border-gray-200 shadow-sm">
                <div class="h-16 px-4 sm:px-6 flex items-center justify-between">

                    <div class="flex items-center gap-4">

                        <!-- Tombol Sidebar Desktop -->
                        <button
                            type="button"
                            @click="sidebarOpen = !sidebarOpen"
                            class="hidden lg:inline-flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition"
                            title="Buka/tutup sidebar"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <!-- Tombol Sidebar Mobile -->
                        <button
                            type="button"
                            @click="mobileSidebarOpen = !mobileSidebarOpen"
                            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 transition"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <div class="font-bold tracking-wide text-[#102D4A]">
                        P2P <span class="text-[#C69A3D]">MONITOR</span>
                    </div>
                    </div>

                    <!-- Informasi Pengguna -->
                    <div class="text-right">
                        <div class="text-sm font-medium text-gray-800">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ auth()->user()->peran === 'pengguna_umum' ? 'Pengguna Umum' : (auth()->user()->peran === 'staf_keuangan' ? 'Staf Keuangan' : 'Administrator') }}
                        </div>
                    </div>

                </div>
            </header>

            <!-- Judul Halaman -->
            @isset($header)
                <div class="bg-white border-b border-gray-200 px-4 sm:px-6 py-5">
                    <div class="text-xl font-semibold text-gray-800">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            <!-- Isi Halaman -->
            <main>
                {{ $slot }}
            </main>

        </div>
    </div>

</body>
</html>
