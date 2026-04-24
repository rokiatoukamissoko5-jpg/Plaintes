<!-- Sidebar Navigation -->
<nav x-data="{ open: false }" class="shrink-0 transition-all duration-300 z-50">
    
    <!-- Mobile top bar (only visible on small screens) -->
    <div class="md:hidden glass border-b border-white/20 px-4 h-16 flex items-center justify-between fixed top-0 w-full z-50">
        <a href="{{ route('dashboard') }}" class="flex items-center text-indigo-700 font-bold text-lg">
            <x-application-logo class="block h-8 w-auto fill-current mr-2" />
            Gestion Plaintes
        </a>
        <button @click="open = !open" class="p-2 rounded-md text-gray-500 hover:text-indigo-600 focus:outline-none">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Backdrop for mobile -->
    <div x-show="open" @click="open = false" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-40 md:hidden" style="display: none;"></div>

    <!-- Sidebar content -->
    <div :class="{'translate-x-0': open, '-translate-x-full': !open}" class="glass fixed md:static inset-y-0 left-0 w-64 md:translate-x-0 transform transition duration-300 ease-in-out border-r border-white/20 h-screen flex flex-col z-50 shadow-xl md:shadow-none">
        
        <!-- Brand -->
        <div class="h-20 flex items-center justify-center border-b border-white/20">
            <a href="{{ route('dashboard') }}" class="flex items-center text-indigo-800 font-bold text-xl tracking-wide group">
                <x-application-logo class="block h-10 w-auto fill-current mr-3 group-hover:rotate-12 transition-transform duration-300" />
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-700 to-purple-600">Plaintes</span>
            </a>
        </div>

        <!-- Links -->
        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-white/60 text-indigo-700 shadow-sm border border-white/80' : 'text-gray-600 hover:bg-white/30 hover:text-indigo-600' }}">
                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Tableau de bord
            </a>

            <!-- Mes Plaintes -->
            <a href="{{ route('complaints.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('complaints.index') ? 'bg-white/60 text-indigo-700 shadow-sm border border-white/80' : 'text-gray-600 hover:bg-white/30 hover:text-indigo-600' }}">
                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('complaints.index') ? 'text-indigo-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Mes Plaintes
            </a>

            <!-- Nouvelle Plainte -->
            <a href="{{ route('complaints.create') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 mt-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 border border-transparent">
                <svg class="mr-3 h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Nouvelle Plainte
            </a>
        </div>

        <!-- User Profile Menu (Bottom of sidebar) -->
        <div class="border-t border-white/30 p-4">
            <div x-data="{ profileOpen: false }" class="relative">
                <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium text-gray-700 rounded-xl hover:bg-white/40 focus:outline-none transition-colors">
                    <div class="flex items-center truncate">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-200 to-purple-200 flex items-center justify-center text-indigo-700 font-bold border border-white/50 shrink-0">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="ml-3 truncate text-left">
                            <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ Auth::user()->role ?? 'Utilisateur' }}</p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                </button>

                <!-- Profile Dropdown -->
                <div x-show="profileOpen" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95 translate-y-2" x-transition:enter-end="transform opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100 translate-y-0" x-transition:leave-end="transform opacity-0 scale-95 translate-y-2" class="absolute bottom-14 left-0 w-full glass rounded-xl shadow-lg border border-white/50 overflow-hidden mb-2" style="display: none;">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-white/60 hover:text-indigo-600 transition-colors">Mon Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors border-t border-white/30">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</nav>
