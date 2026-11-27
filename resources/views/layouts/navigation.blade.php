
@php
    $peran = auth()->user()->peran;
@endphp

<!-- Background gelap ketika sidebar dibuka di HP -->
<div
    x-show="mobileSidebarOpen"
    x-transition.opacity
    @click="mobileSidebarOpen = false"
    class="fixed inset-0 bg-black/50 z-40 lg:hidden"
></div>

<!-- Sidebar -->
<aside
    class="fixed inset-y-0 left-0 z-50 flex flex-col bg-[#102D4A] text-white transition-all duration-300 w-64 -translate-x-full lg:translate-x-0"
    :class="{
        'translate-x-0': mobileSidebarOpen,
        '-translate-x-full': !mobileSidebarOpen,
        'lg:w-64': sidebarOpen,
        'lg:w-20': !sidebarOpen
    }"
>


<!-- Logo dan Nama Aplikasi -->
<div class="h-20 flex items-center px-5 border-b border-white/10">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">

        <!-- Logo P2P Monitor -->
        <div class="w-10 h-10 shrink-0 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center">

            <svg viewBox="0 0 64 64" class="w-8 h-8" fill="none">
                <path d="M15 19H42L34 11M42 19L34 27"
                      stroke="#E5B85C"
                      stroke-width="4"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>

                <path d="M49 45H22L30 37M22 45L30 53"
                      stroke="#FFFFFF"
                      stroke-width="4"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>

                <circle cx="15" cy="19" r="5" fill="#E5B85C"/>
                <circle cx="49" cy="45" r="5" fill="#FFFFFF"/>
            </svg>

        </div>

        <!-- Nama Aplikasi -->
        <div x-show="sidebarOpen" class="overflow-hidden">
            <div class="font-extrabold text-sm tracking-wide whitespace-nowrap">
                P2P <span class="text-[#E5B85C]">MONITOR</span>
            </div>

            <div class="text-[10px] text-white/60 tracking-wider whitespace-nowrap mt-1">
                PROCUREMENT TO PAYMENT
            </div>
        </div>

    </a>
</div>


    <!-- Daftar Menu -->
    <nav class="flex-1 px-3 py-5 space-y-2 overflow-y-auto">

        <!-- Dashboard -->
        <a
            href="{{ route('dashboard') }}"
            title="Dashboard"
            @class([
                'flex items-center gap-3 px-3 py-3 rounded-lg transition',
                'bg-white/15 text-white font-semibold' => request()->routeIs('dashboard'),
                'text-white/80 hover:bg-white/10 hover:text-white' => !request()->routeIs('dashboard'),
            ])
        >
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 10.5L12 4l9 6.5M5 9.5V20h14V9.5M9 20v-6h6v6"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                {{ $peran === 'pengguna_umum' ? 'Lacak Pesanan' : 'Dashboard' }}
            </span>
        </a>

        @if ($peran !== 'pengguna_umum')

            <!-- Lacak Status -->
            <a
                href="{{ route('lacak-status.index') }}"
                title="Lacak Status PO"
                @class([
                    'flex items-center gap-3 px-3 py-3 rounded-lg transition',
                    'bg-white/15 text-white font-semibold' => request()->routeIs('lacak-status.*'),
                    'text-white/80 hover:bg-white/10 hover:text-white' => !request()->routeIs('lacak-status.*'),
                ])
            >
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-5.5-5.5M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z"/>
                </svg>
                <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                    Lacak Status PO
                </span>
            </a>

        @endif

        @if (in_array($peran, ['staf_keuangan', 'admin']))

            <!-- Jadwal Bayar -->
            <a
                href="{{ route('jadwal-bayar.index') }}"
                title="Jadwal Bayar"
                @class([
                    'flex items-center gap-3 px-3 py-3 rounded-lg transition',
                    'bg-white/15 text-white font-semibold' => request()->routeIs('jadwal-bayar.index'),
                    'text-white/80 hover:bg-white/10 hover:text-white' => !request()->routeIs('jadwal-bayar.index'),
                ])
            >
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                </svg>
                <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                    Jadwal Bayar
                </span>
            </a>

            <!-- Selisih Data -->
            <a
                href="{{ route('jadwal-bayar.peringatan') }}"
                title="Selisih Data"
                @class([
                    'flex items-center gap-3 px-3 py-3 rounded-lg transition',
                    'bg-white/15 text-white font-semibold' => request()->routeIs('jadwal-bayar.peringatan'),
                    'text-white/80 hover:bg-white/10 hover:text-white' => !request()->routeIs('jadwal-bayar.peringatan'),
                ])
            >
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v4m0 4h.01M10.3 3.8L2.7 17a2 2 0 001.7 3h15.2a2 2 0 001.7-3L13.7 3.8a2 2 0 00-3.4 0z"/>
                </svg>
                <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                    Selisih Data
                </span>
            </a>

            @if ($peran === 'admin')

                            <!-- Log Aktivitas -->
                <a
                    href="{{ route('admin.log.index') }}"
                    title="Log Aktivitas"
                    @class([
                        'flex items-center gap-3 px-3 py-3 rounded-lg transition',
                        'bg-white/15 text-white font-semibold' => request()->routeIs('admin.log.*'),
                        'text-white/80 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.log.*'),
                    ])
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                        Log Aktivitas
                    </span>
                </a>

                <!-- Impor Data -->
                <a
                    href="{{ route('admin.impor.index') }}"
                    title="Impor Data"
                    @class([
                        'flex items-center gap-3 px-3 py-3 rounded-lg transition',
                        'bg-white/15 text-white font-semibold' => request()->routeIs('admin.impor.*'),
                        'text-white/80 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.impor.*'),
                    ])
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 16V4m0 0L7 9m5-5l5 5M4 16v4h16v-4"/>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                        Impor Data
                    </span>
                </a>

                <!-- Pengguna -->
                <a
                    href="{{ route('admin.pengguna.index') }}"
                    title="Pengguna"
                    @class([
                        'flex items-center gap-3 px-3 py-3 rounded-lg transition',
                        'bg-white/15 text-white font-semibold' => request()->routeIs('admin.pengguna.*'),
                        'text-white/80 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.pengguna.*'),
                    ])
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                        Pengguna
                    </span>
                </a>

                <!-- Pengaturan -->
                <a
                    href="{{ route('admin.pengaturan.edit') }}"
                    title="Pengaturan"
                    @class([
                        'flex items-center gap-3 px-3 py-3 rounded-lg transition',
                        'bg-white/15 text-white font-semibold' => request()->routeIs('admin.pengaturan.*'),
                        'text-white/80 hover:bg-white/10 hover:text-white' => !request()->routeIs('admin.pengaturan.*'),
                    ])
                >
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8a4 4 0 100 8 4 4 0 000-8zm0-5v2m0 14v2m9-9h-2M5 12H3m15.36-6.36l-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0l-1.42-1.42M7.06 7.06L5.64 5.64"/>
                    </svg>
                    <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                        Pengaturan
                    </span>
                </a>



            @endif



        @endif

    </nav>

    <!-- Bagian Profil dan Logout -->
    <div class="border-t border-white/10 p-3 space-y-2">

        <a
            href="{{ route('profile.edit') }}"
            title="Profil"
            class="flex items-center gap-3 px-3 py-3 rounded-lg text-white/80 hover:bg-white/10 hover:text-white transition"
        >
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0"/>
            </svg>
            <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                Profil Akun
            </span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                title="Logout"
                class="w-full flex items-center gap-3 px-3 py-3 rounded-lg text-white/80 hover:bg-red-500/20 hover:text-white transition"
            >
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 012 2v14a2 2 0 01-2 2h-7"/>
                </svg>
                <span x-show="sidebarOpen" class="text-sm whitespace-nowrap">
                    Logout
                </span>
            </button>
        </form>

    </div>

</aside>
