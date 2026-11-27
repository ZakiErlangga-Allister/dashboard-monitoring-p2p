
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>P2P Monitor | Dashboard Monitoring</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-800">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        <!-- PANEL KIRI: BRANDING -->
        <div class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-[#102D4A] p-12 xl:p-16">

            <!-- Dekorasi background -->
            <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full border border-white/10"></div>
            <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-40 -left-32 w-96 h-96 rounded-full bg-white/[0.03]"></div>

            <!-- Logo dan nama aplikasi -->
            <div class="relative z-10 flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center">

                    <svg viewBox="0 0 64 64" class="w-10 h-10" fill="none">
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

                <div>
                    <h1 class="text-2xl font-extrabold tracking-wide text-white">
                        P2P <span class="text-[#E5B85C]">MONITOR</span>
                    </h1>

                    <p class="text-xs tracking-[0.2em] text-blue-200/70 mt-1">
                        PROCUREMENT TO PAYMENT
                    </p>
                </div>

            </div>

            <!-- Konten utama -->
            <div class="relative z-10 max-w-xl">

                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 mb-8">
                    <span class="w-2 h-2 rounded-full bg-[#E5B85C]"></span>
                    <span class="text-xs font-medium tracking-wider text-blue-100">
                        PROCUREMENT MONITORING SYSTEM
                    </span>
                </div>

                <h2 class="text-4xl xl:text-5xl font-bold leading-tight text-white">
                    Monitor Your
                    <span class="text-[#E5B85C]">Procure-to-Pay</span>
                    Process.
                </h2>

                <p class="mt-6 text-base leading-8 text-blue-100/70 max-w-lg">
                    Platform monitoring untuk membantu melihat perkembangan
                    transaksi pengadaan, menelusuri status pesanan, dan
                    memantau jadwal pembayaran dalam satu dashboard.
                </p>

                <!-- Informasi fitur -->
                <div class="mt-10 space-y-5">

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-[#E5B85C]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-7 8h6m-6 4h6"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-white">PO Status Tracking</h3>
                            <p class="text-xs text-blue-100/60 mt-1">Pantau tahapan transaksi pengadaan</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-[#E5B85C]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-white">Payment Schedule</h3>
                            <p class="text-xs text-blue-100/60 mt-1">Informasi jadwal dan status pembayaran</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-[#E5B85C]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 3c-2.755 0-5.287.932-7.298 2.5A11.955 11.955 0 004 12c0 4.97 3.03 9.23 7.34 11.02a1.5 1.5 0 001.32 0C16.97 21.23 20 16.97 20 12c0-1.85-.42-3.6-1.17-5.16z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-white">Document Monitoring</h3>
                            <p class="text-xs text-blue-100/60 mt-1">Pantau kelengkapan informasi dokumen</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer panel kiri -->
            <div class="relative z-10 border-t border-white/10 pt-6">
                <p class="text-xs text-blue-100/50">
                    Dashboard Monitoring Procure-to-Pay
                </p>
            </div>

        </div>


        <!-- PANEL KANAN: LOGIN -->
        <div class="flex items-center justify-center bg-[#F5F7FA] px-6 py-12 sm:px-10">

            <div class="w-full max-w-md">

                <!-- Logo untuk tampilan mobile -->
                <div class="flex lg:hidden items-center justify-center gap-3 mb-10">

                    <div class="w-12 h-12 rounded-xl bg-[#102D4A] flex items-center justify-center">
                        <svg viewBox="0 0 64 64" class="w-9 h-9" fill="none">
                            <path d="M15 19H42L34 11M42 19L34 27"
                                  stroke="#E5B85C" stroke-width="4"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M49 45H22L30 37M22 45L30 53"
                                  stroke="#FFFFFF" stroke-width="4"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="15" cy="19" r="5" fill="#E5B85C"/>
                            <circle cx="49" cy="45" r="5" fill="#FFFFFF"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-xl font-extrabold text-[#102D4A]">
                            P2P <span class="text-[#C69A3D]">MONITOR</span>
                        </h1>
                        <p class="text-[10px] tracking-widest text-gray-500">
                            PROCUREMENT TO PAYMENT
                        </p>
                    </div>

                </div>

                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-gray-100 p-8 sm:p-10">

                    {{ $slot }}

                </div>

                <p class="text-center text-xs text-gray-400 mt-8">
                    &copy; {{ date('Y') }} P2P Monitor. All rights reserved.
                </p>

            </div>

        </div>

    </div>

</body>
</html>
