<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Nouvelle Plainte') }}
            </h2>
            <a href="{{ route('complaints.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium transition-colors">
                &larr; Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="glass overflow-hidden shadow-xl sm:rounded-2xl border border-white/40">
                <div class="p-8">
                    <form action="{{ route('complaints.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Titre / Type -->
                            <div class="md:col-span-2">
                                <x-input-label for="title" value="Titre ou Type de la plainte" class="text-gray-700" />
                                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full bg-white/50 focus:bg-white transition-colors" required placeholder="Ex: Nuisance sonore, Dégradation..." value="{{ old('title') }}" />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <!-- Nom du plaignant -->
                            <div>
                                <x-input-label for="plaintiff_name" value="Nom du plaignant" class="text-gray-700" />
                                <x-text-input id="plaintiff_name" name="plaintiff_name" type="text" class="mt-1 block w-full bg-white/50 focus:bg-white transition-colors" required placeholder="Ex: Jean Dupont" value="{{ old('plaintiff_name', Auth::user()->name) }}" />
                                <x-input-error :messages="$errors->get('plaintiff_name')" class="mt-2" />
                            </div>

                            <!-- Lieu -->
                            <div>
                                <x-input-label for="location" value="Lieu de l'incident" class="text-gray-700" />
                                <x-text-input id="location" name="location" type="text" class="mt-1 block w-full bg-white/50 focus:bg-white transition-colors" required placeholder="Ex: Rue de Paris" value="{{ old('location') }}" />
                                <x-input-error :messages="$errors->get('location')" class="mt-2" />
                            </div>

                            <!-- Date des faits -->
                            <div>
                                <x-input-label for="incident_date" value="Date et heure de l'incident" class="text-gray-700" />
                                <x-text-input id="incident_date" name="incident_date" type="datetime-local" class="mt-1 block w-full bg-white/50 focus:bg-white transition-colors" required value="{{ old('incident_date') }}" />
                                <x-input-error :messages="$errors->get('incident_date')" class="mt-2" />
                            </div>

                            <!-- Priorité -->
                            <div>
                                <x-input-label for="priority" value="Priorité" class="text-gray-700" />
                                <select id="priority" name="priority" class="mt-1 block w-full bg-white/50 focus:bg-white transition-colors border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="basse" {{ old('priority') == 'basse' ? 'selected' : '' }}>Basse</option>
                                    <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normale</option>
                                    <option value="urgente" {{ old('priority') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                </select>
                                <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                            </div>

                            <!-- Description -->
                            <div class="md:col-span-2">
                                <x-input-label for="description" value="Description détaillée des faits" class="text-gray-700" />
                                <textarea id="description" name="description" class="mt-1 block w-full bg-white/50 focus:bg-white transition-colors border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="5" required placeholder="Veuillez décrire en détail la situation...">{{ old('description') }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-200/50 mt-6">
                            <button type="submit" class="px-6 py-2.5 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform transition-all hover:-translate-y-0.5">
                                {{ __('Soumettre la plainte') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>