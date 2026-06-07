<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-green-50 via-emerald-100 to-green-200">
        
        <!-- KONTEN ATAS: LOGO DAN IDENTITAS TOKO -->
        <div class="text-center mb-6 animate-fade-in">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-full shadow-md border border-green-200 mb-3 text-4xl">
                🥑
            </div>
            <h1 class="text-2xl font-black text-green-800 tracking-wide uppercase">Rindu Pokat</h1>
            <p class="text-xs text-emerald-600 font-medium mt-0.5">Sistem Informasi Penjualan & POS Kasir</p>
        </div>

        <!-- KOTAK FORM LOGIN -->
        <div class="w-full sm:max-w-md bg-white/90 backdrop-blur-sm px-8 py-8 shadow-2xl rounded-2xl border border-white/50">
            
            <!-- Session Status (Pesan Eror/Peringatan Bawaan Laravel) -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Input Email -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-bold text-green-850 mb-1">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 text-sm">
                            📧
                        </span>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" 
                            class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition shadow-inner text-sm"
                            placeholder="Masukkan email resmi...">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Input Password -->
                <div class="mb-5">
                    <label for="password" class="block text-sm font-bold text-green-850 mb-1">Kata Sandi (Password)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 text-sm">
                            🔒
                        </span>
                        <input id="password" type="password" name="password" required autocomplete="current-password" 
                            class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition shadow-inner text-sm"
                            placeholder="Masukkan password...">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Opsi Remember Me & Lupa Password -->
                <div class="flex items-center justify-between mb-6">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" 
                            class="rounded border-gray-300 text-green-600 focus:ring-green-500 h-4 w-4 shadow-sm">
                        <span class="ms-2 text-xs font-semibold text-gray-500 hover:text-gray-700 transition">{{ __('Ingat Saya') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-xs font-bold text-emerald-600 hover:text-green-800 underline transition" href="{{ route('password.request') }}">
                            {{ __('Lupa password?') }}
                        </a>
                    @endif
                </div>

                <!-- Tombol Submit Log In -->
                <div>
                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-green-200 hover:shadow-xl hover:shadow-green-300 transition duration-200 uppercase tracking-wider text-sm">
                        Masuk ke Sistem
                    </button>
                </div>
            </form>

        </div>

        <!-- FOOTER INTEGRASI -->
        <div class="mt-8 text-center text-[10px] text-green-700/60 font-medium tracking-wide">
            &copy; {{ date('Y') }} Rindu Pokat. All Rights Reserved.
        </div>
    </div>
</x-guest-layout>