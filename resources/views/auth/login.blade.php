<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="auth-label" />
            <x-text-input id="email" class="block mt-1 w-full form-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Masukkan email Undiksha" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="auth-label" />

            <x-text-input id="password" class="block mt-1 w-full form-input"
                            type="password"
                            name="password"
                            required autocomplete="current-password" 
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-white/20 bg-white/10 text-yellow-500 shadow-sm focus:ring-yellow-500" name="remember">
                <span class="ms-2 text-sm text-white/70">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex flex-col space-y-4 mt-6">
            {{-- Tombol Login Utama (Kuning-Orange) --}}
            <button type="submit" class="btn-accent py-3 shadow-lg">
                <i class="fas fa-sign-in-alt mr-2"></i> {{ __('Log in') }}
            </button>

            <div class="flex items-center justify-between mt-2">
                @if (Route::has('password.request'))
                    <a class="auth-link hover:text-white" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <a class="auth-link hover:text-white" href="{{ route('register') }}">
                    {{ __('Daftar Akun') }}
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>