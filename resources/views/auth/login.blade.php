
<x-guest-layout>

    <!-- Header Login -->
    <div class="mb-8">

        <div class="w-12 h-1 bg-[#D6A84B] rounded-full mb-5"></div>

        <h2 class="text-3xl font-bold text-[#102D4A]">
            Welcome Back
        </h2>

        <p class="text-sm text-gray-500 mt-2">
            Silakan masuk untuk mengakses Dashboard Monitoring P2P.
        </p>

    </div>


    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />


    <!-- Form Login -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                Email Address
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan email Anda"
                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 placeholder-gray-400 focus:border-[#102D4A] focus:bg-white focus:ring-2 focus:ring-[#102D4A]/10 transition"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>


        <!-- Password -->
        <div class="mt-5">

            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password Anda"
                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 placeholder-gray-400 focus:border-[#102D4A] focus:bg-white focus:ring-2 focus:ring-[#102D4A]/10 transition"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

        </div>


        <!-- Remember Me dan Forgot Password -->
        <div class="flex items-center justify-between mt-5">

            <label for="remember_me" class="inline-flex items-center cursor-pointer">

                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="rounded border-gray-300 text-[#102D4A] shadow-sm focus:ring-[#102D4A]"
                >

                <span class="ms-2 text-sm text-gray-500">
                    Remember me
                </span>

            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-medium text-[#102D4A] hover:text-[#C69A3D] transition"
                >
                    Forgot password?
                </a>
            @endif

        </div>


        <!-- Tombol Login -->
        <div class="mt-8">

            <button
                type="submit"
                class="w-full flex items-center justify-center gap-2 rounded-xl bg-[#102D4A] px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#102D4A]/20 hover:bg-[#183D60] hover:shadow-xl transition duration-200"
            >
                Sign In

                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>

            </button>

        </div>

    </form>

    <!-- Informasi bawah -->
    <div class="mt-8 pt-6 border-t border-gray-100 text-center">

        <p class="text-xs text-gray-400 leading-relaxed">
            Sistem Monitoring Procure-to-Pay
            <br>
            Gunakan akun yang telah terdaftar untuk masuk.
        </p>

    </div>

</x-guest-layout>
