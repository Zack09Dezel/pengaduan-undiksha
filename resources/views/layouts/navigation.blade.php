<nav x-data="{ open: false }" class="glass-nav border-b border-white/10 shadow-lg sticky top-0 z-50">
    <style>
        .glass-nav {
            background: rgba(255, 255, 255, 0.03) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
        }
        /* Mengatur teks Link Navigasi */
        .nav-text-glass {
            color: rgba(248, 250, 252, 0.7) !important;
            transition: all 0.3s ease;
        }
        .nav-text-glass:hover, .nav-link-active {
            color: #FBBF24 !important; /* Kuning saat aktif/hover */
        }
        /* Dropdown Button Styling */
        .btn-dropdown-glass {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border-radius: 12px !important;
        }
        .btn-dropdown-glass:hover {
            background: rgba(255, 255, 255, 0.1) !important;
        }
    </style>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('images/Logo_undiksha.png') }}" class="block h-6 w-auto brightness-125 drop-shadow-md" alt="Logo">
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="nav-text-glass">
                        <i class="fas fa-home mr-2 text-xs"></i> {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(auth()->user()->role == 'mahasiswa')
                        <x-nav-link :href="route('complaints.create')" :active="request()->routeIs('complaints.create')" class="nav-text-glass">
                            <i class="fas fa-edit mr-2 text-xs"></i> {{ __('Buat Pengaduan') }}
                        </x-nav-link>
                    @endif

                    @if(auth()->user()->role == 'admin')
                        <x-nav-link :href="route('admin.report')" :active="request()->routeIs('admin.report')" class="nav-text-glass">
                            <i class="fas fa-file-alt mr-2 text-xs"></i> {{ __('Laporan Admin') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="mr-4 text-right hidden md:block">
                    <div class="text-[10px] text-yellow-400 uppercase font-black tracking-widest">{{ auth()->user()->role }}</div>
                </div>
                
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 btn-dropdown-glass text-sm leading-4 font-medium transition ease-in-out duration-150">
                            <div class="flex items-center">
                                <i class="fas fa-user-circle mr-2 opacity-50"></i>
                                {{ Auth::user()->name }}
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        {{-- Dropdown Content juga harus gelap agar kohesif --}}
                        <div class="bg-slate-900 border border-white/10 rounded-md">
                            <x-dropdown-link :href="route('profile.edit')" class="hover:bg-white/5 text-gray-300">
                                <i class="fas fa-user-edit mr-2 text-xs"></i> {{ __('My Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();" 
                                        class="hover:bg-red-500/10 text-red-400 font-bold">
                                    <i class="fas fa-power-off mr-2 text-xs"></i> {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-yellow-400 hover:bg-white/10 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-900/90 backdrop-blur-lg">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            </div>

        <div class="pt-4 pb-1 border-t border-white/10">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-yellow-400 opacity-70">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-gray-300">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-400 font-bold">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>