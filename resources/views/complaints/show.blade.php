<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Détails de la plainte n°') }} {{ $complaint->id }}
            </h2>
            <div class="flex items-center space-x-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                    {{ $complaint->status == 'traitee' ? 'bg-green-100 text-green-800' : 
                       ($complaint->status == 'en_cours' ? 'bg-blue-100 text-blue-800' : 
                       ($complaint->status == 'rejetee' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')) }}">
                    {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}
                </span>
                <a href="{{ route('complaints.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium transition-colors">
                    &larr; Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto">
            <div class="glass overflow-hidden shadow-xl sm:rounded-2xl border border-white/40">
                <div class="p-8">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        
                        <!-- Contenu principal (Titre et description) -->
                        <div class="lg:col-span-2 space-y-8">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Sujet de la plainte</h3>
                                <p class="text-2xl font-bold text-gray-900">{{ $complaint->title }}</p>
                            </div>

                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Description détaillée</h3>
                                <div class="bg-white/50 rounded-xl p-6 border border-white/60 shadow-sm">
                                    <p class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $complaint->description }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Panneau latéral (Méta-données) -->
                        <div class="bg-white/40 rounded-xl p-6 border border-white/50 h-fit space-y-6 shadow-sm">
                            <div>
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Plaignant</h3>
                                <div class="flex items-center text-gray-900 font-medium">
                                    <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    {{ $complaint->plaintiff_name }}
                                </div>
                            </div>

                            <div>
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Lieu</h3>
                                <div class="flex items-center text-gray-900">
                                    <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ $complaint->location }}
                                </div>
                            </div>

                            <div>
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Date des faits</h3>
                                <div class="flex items-center text-gray-900">
                                    <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ \Carbon\Carbon::parse($complaint->incident_date)->format('d M Y à H:i') }}
                                </div>
                            </div>

                            <div>
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Priorité</h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium border
                                    {{ $complaint->priority == 'urgente' ? 'bg-red-50 text-red-700 border-red-200' : 
                                       ($complaint->priority == 'basse' ? 'bg-gray-50 text-gray-700 border-gray-200' : 'bg-blue-50 text-blue-700 border-blue-200') }}">
                                    {{ ucfirst($complaint->priority) }}
                                </span>
                            </div>
                        </div>

                    </div>

                    <!-- Actions Administratives -->
                    <div class="mt-10 pt-6 border-t border-gray-200/50 flex flex-wrap gap-4 items-center justify-between">
                        <div class="text-sm text-gray-500">
                            Plainte créée le {{ $complaint->created_at->format('d/m/Y') }}
                        </div>
                        
                        <div class="flex gap-3">
                            @can('update', $complaint)
                                <a href="{{ route('complaints.edit', $complaint) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-indigo-50 border border-indigo-200 rounded-xl font-semibold text-sm text-indigo-700 hover:bg-indigo-100 transition-colors shadow-sm">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Éditer
                                </a>
                            @endcan

                            @can('delete', $complaint)
                                <form action="{{ route('complaints.destroy', $complaint) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette plainte de manière permanente ?')"
                                            class="inline-flex items-center px-4 py-2 bg-red-50 border border-red-200 rounded-xl font-semibold text-sm text-red-700 hover:bg-red-100 transition-colors shadow-sm">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Supprimer
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>