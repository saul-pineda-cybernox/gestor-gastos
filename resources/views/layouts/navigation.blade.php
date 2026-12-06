<nav x-data="{ open: false }" class="bg-slate-950/95 border-b border-cyan-500/30 backdrop-blur sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo / Brand -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('gastos.index') }}" class="flex items-center gap-2 font-mono font-bold tracking-wider text-cyan-400 hover:text-cyan-300 transition">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>>_ FINSEC_OPS</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex items-center">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 text-xs font-mono uppercase tracking-widest rounded-md transition {{ request()->routeIs('dashboard') ? 'text-cyan-400 bg-cyan-500/10 border border-cyan-500/40' : 'text-slate-400 hover:text-cyan-300 hover:bg-slate-900' }}">
                        {{ __('Dashboard') }}
                    </a>

                    <a href="{{ route('gastos.index') }}"
                       class="px-3 py-2 text-xs font-mono uppercase tracking-widest rounded-md transition {{ request()->routeIs('gastos.*') ? 'text-cyan-400 bg-cyan-500/10 border border-cyan-500/40' : 'text-slate-400 hover:text-cyan-300 hover:bg-slate-900' }}">
                        {{ __('Mis Gastos') }}
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-slate-700 text-xs font-mono leading-4 rounded-md text-slate-300 bg-slate-900 hover:text-cyan-400 hover:border-cyan-500/50 focus:outline-none transition">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="bg-slate-900 border border-slate-700 rounded-md overflow-hidden">
                                <x-dropdown-link :href="route('profile.edit')" class="!text-slate-300 hover:!bg-slate-800 hover:!text-cyan-400 font-mono text-xs">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            class="!text-rose-400 hover:!bg-slate-800 hover:!text-rose-300 font-mono text-xs"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="text-xs font-mono uppercase tracking-wider text-slate-300 hover:text-cyan-400 transition">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="px-3 py-1.5 text-xs font-mono uppercase tracking-wider bg-cyan-500/10 text-cyan-400 border border-cyan-500/40 rounded-md hover:bg-cyan-500/20 transition">
                            Register
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-cyan-400 hover:bg-slate-900 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-900 border-t border-slate-800">
        <div class="pt-2 pb-3 space-y-1 px-3">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-mono {{ request()->routeIs('dashboard') ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-300 hover:text-cyan-400' }}">
                {{ __('Dashboard') }}
            </a>
            <a href="{{ route('gastos.index') }}" class="block px-3 py-2 rounded-md text-sm font-mono {{ request()->routeIs('gastos.*') ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-300 hover:text-cyan-400' }}">
                {{ __('Mis Gastos') }}
            </a>
        </div>

        @auth
            <div class="pt-4 pb-3 border-t border-slate-800 px-4">
                <div class="font-mono text-sm text-cyan-400">{{ Auth::user()->name }}</div>
                <div class="font-mono text-xs text-slate-400">{{ Auth::user()->email }}</div>

                <div class="mt-3 space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block py-1.5 text-sm font-mono text-slate-300 hover:text-cyan-400">
                        {{ __('Profile') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left py-1.5 text-sm font-mono text-rose-400 hover:text-rose-300">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>