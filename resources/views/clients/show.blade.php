<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Fiche client : {{ $client->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="mb-4">
                    <strong>Email :</strong> {{ $client->email ?? 'Non renseigné' }}
                </div>
                <div class="mb-4">
                    <strong>Téléphone :</strong> {{ $client->phone ?? 'Non renseigné' }}
                </div>
                <div class="mb-6">
                    <strong>Adresse :</strong> {{ $client->address ?? 'Non renseignée' }}
                </div>

                <div class="flex items-center space-x-4 mt-8">
                    <a href="{{ route('clients.index') }}" class="text-gray-600 hover:underline">← Retour</a>
                    <a href="{{ route('clients.edit', $client) }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Modifier</a>

                    <!-- Formulaire de suppression -->
                    <form action="{{ route('clients.destroy', $client) }}" method="POST"
                        onsubmit="return confirm('Supprimer ce client ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                            Supprimer
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>