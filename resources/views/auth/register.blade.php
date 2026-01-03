<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" class="auth-label" />
            <x-text-input id="name" class="block mt-1 w-full form-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-4">
            <x-input-label for="nim_nip" value="NIM / NIP" class="auth-label" />
            <x-text-input id="nim_nip" class="block mt-1 w-full form-input" type="text" name="nim_nip" :value="old('nim_nip')" required placeholder="Contoh: 21150510XX" />
            <x-input-error :messages="$errors->get('nim_nip')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-4">
            <x-input-label for="department" value="Program Studi / Unit Kerja" class="auth-label" />
            <x-text-input id="department" class="block mt-1 w-full form-input" type="text" name="department" :value="old('department')" required placeholder="Nama Prodi/Unit" />
            <x-input-error :messages="$errors->get('department')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-4">
            <x-input-label for="whatsapp_number" value="Nomor WhatsApp" class="auth-label" />
            <x-text-input id="whatsapp_number" class="block mt-1 w-full form-input" type="text" name="whatsapp_number" :value="old('whatsapp_number')" required placeholder="081234567XXX" />
            <x-input-error :messages="$errors->get('whatsapp_number')" class="mt-2 text-red-400" />
        </div>
        
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="auth-label" />
            <x-text-input id="email" class="block mt-1 w-full form-input" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="email@undiksha.ac.id" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="auth-label" />
            <x-text-input id="password" class="block mt-1 w-full form-input"
                            type="password"
                            name="password"
                            required autocomplete="new-password" 
                            placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="auth-label" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full form-input"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" 
                            placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
        </div>

        <div class="flex flex-col space-y-4 mt-8">
            {{-- Tombol Register Utama (Gradasi Kuning ke Orange) --}}
            <button type="submit" class="btn-accent py-3 shadow-lg">
                <i class="fas fa-user-plus mr-2"></i> {{ __('Register') }}
            </button>

            <div class="text-center">
                <a class="auth-link hover:text-white" href="{{ route('login') }}">
                    {{ __('Already registered? Login here') }}
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>