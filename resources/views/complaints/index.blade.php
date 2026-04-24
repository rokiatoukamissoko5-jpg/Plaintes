<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Mes Plaintes') }}
            </h2>
            <a href="{{ route('complaints.create') }}" class="group relative inline-flex items-center justify-center px-6 py-2 text-sm font-semibold text-white transition-all duration-200 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-full hover:shadow-lg hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">
                <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                <span class="relative">
                    + Nouvelle Plainte
                </span>
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">
            
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 shadow-sm flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="glass overflow-hidden shadow-xl sm:rounded-2xl border border-white/40">
                <div class="p-8">
                    
                    @if($complaints->isEmpty())
                        <div class="text-center py-16">
                            <div class="w-24 h-24 mx-auto bg-indigo-50 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-12 h-12 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">Aucune plainte</h3>
                            <p class="text-gray-500 mb-6">Vous n'avez pas encore enregistré de plaintes dans le système.</p>
                            <a href="{{ route('complaints.create') }}" class="text-indigo-600 hover:text-indigo-800 font-medium hover:underline">Commencer à créer une plainte &rarr;</a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($complaints as $complaint)
                                <a href="{{ route('complaints.show', $complaint) }}" class="block bg-white/60 backdrop-blur-sm rounded-xl p-6 shadow-sm border border-white/50 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 relative group">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                {{ $complaint->status == 'traitee' ? 'bg-green-100 text-green-800' : 
                                                   ($complaint->status == 'en_cours' ? 'bg-blue-100 text-blue-800' : 
                                                   ($complaint->status == 'rejetee' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                                {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}
                                            </span>
                                            @if($complaint->priority == 'urgente')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-600 ml-2 border border-red-100">
                                                    Urgent
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($complaint->incident_date)->format('d M Y') }}</p>
                                    </div>
                                    
                                    <h3 class="text-lg font-bold text-gray-900 mb-1 truncate group-hover:text-indigo-600 transition-colors">{{ $complaint->title }}</h3>
                                    <p class="text-sm text-gray-500 mb-4">{{ $complaint->location }}</p>
                                    
                                    <div class="flex items-center text-sm text-gray-600 mb-2">
                                        <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        <span class="truncate">{{ $complaint->plaintiff_name }}</span>
                                    </div>
                                    
                                    <div class="mt-4 flex justify-end">
                                        <span class="text-indigo-600 text-sm font-medium flex items-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            Voir les détails <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>