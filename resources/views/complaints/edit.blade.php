<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier la Plainte #{{ $complaint->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                
                <form action="{{ route('complaints.update', $complaint) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-6">
                        <x-input-label for="statut" value="Changer le Statut" />
                        <select name="statut" id="statut" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 rounded-md shadow-sm">
                            <option value="Nouveau" {{ $complaint->statut == 'Nouveau' ? 'selected' : '' }}>Nouveau</option>
                            <option value="En cours" {{ $complaint->statut == 'En cours' ? 'selected' : '' }}>En cours</option>
                            <option value="Résolue" {{ $complaint->statut == 'Résolue' ? 'selected' : '' }}>Résolue</option>
                            <option value="Rejetée" {{ $complaint->statut == 'Rejetée' ? 'selected' : '' }}>Rejetée</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <x-input-label for="nom" value="Nom du plaignant" />
                        <x-text-input name="nom" :value="$complaint->nom" class="w-full" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Enregistrer les modifications</x-primary-button>
                        <a href="{{ route('complaints.index') }}" class="text-gray-600 underline">Annuler</a>
                    </div>
                </form>

                <hr class="my-8">

                <form action="{{ route('complaints.destroy', $complaint) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette plainte ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold">
                        Supprimer définitivement la plainte
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>