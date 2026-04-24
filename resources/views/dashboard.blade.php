<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="glass overflow-hidden shadow-xl sm:rounded-2xl border border-white/40">
                <div class="p-8 text-center sm:text-left">
                    <h3 class="text-3xl font-bold text-gray-900 mb-2">Bonjour, {{ Auth::user()->name }} 👋</h3>
                    <p class="text-gray-600 mb-8">{{ __("Vous êtes connecté à votre espace citoyen de Gestion des Plaintes.") }}</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <a href="{{ route('complaints.create') }}" class="group block p-6 bg-white/50 border border-white/60 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-1">Nouvelle plainte</h4>
                            <p class="text-sm text-gray-500">Signalez un nouvel incident ou une nuisance.</p>
                        </a>

                        <a href="{{ route('complaints.index') }}" class="group block p-6 bg-white/50 border border-white/60 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-1">Mes plaintes</h4>
                            <p class="text-sm text-gray-500">Consultez l'état d'avancement de vos dossiers.</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
