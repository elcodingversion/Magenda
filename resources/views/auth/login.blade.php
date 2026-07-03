<x-guest-layout>
    <!-- Logo & Title Header -->
    <div class="mb-8 flex flex-col items-center">
        <!-- Logo block -->
        <div class="h-11 w-11 rounded-2xl bg-emerald-600 flex items-center justify-center shadow-sm mb-4">
            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight text-center">
            Portal <span class="text-emerald-600">Magenda</span>
        </h1>
        <p class="text-slate-500 text-xs text-center mt-1.5 font-medium">
            Masukkan akun dinas atau akun belajar Smekda Anda
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Username -->
        <div>
            <label for="username" class="block font-semibold text-xs text-slate-700 mb-1.5">Username</label>
            <input id="username" type="text" name="username" :value="old('username')" required autofocus autocomplete="username" 
                   class="block w-full rounded-lg border border-slate-350 bg-white text-slate-800 placeholder-slate-400 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm py-2.5 px-3 transition duration-150"
                   placeholder="Masukkan username Anda...">
            <x-input-error :messages="$errors->get('username')" class="mt-1.5 text-rose-600 text-xs" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block font-semibold text-xs text-slate-700 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" 
                   class="block w-full rounded-lg border border-slate-355 bg-white text-slate-800 placeholder-slate-400 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm py-2.5 px-3 transition duration-150"
                   placeholder="Masukkan password...">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-rose-600 text-xs" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between text-xs pt-1">
            <label for="remember_me" class="inline-flex items-center text-slate-600 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" 
                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 focus:ring-opacity-50">
                <span class="ms-2 font-semibold">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-emerald-650 hover:text-emerald-800 font-bold transition" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <!-- Log In Button -->
        <div class="pt-2">
            <button type="submit" 
                    class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-lg transition duration-150 shadow-sm hover:shadow focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 cursor-pointer">
                Masuk ke Portal &rarr;
            </button>
        </div>
    </form>
</x-guest-layout>