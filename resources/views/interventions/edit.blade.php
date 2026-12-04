<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier l\'intervention') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('interventions.update', $intervention) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="client_id" class="block text-sm font-medium text-gray-700 mb-1">Client <span
                                    class="text-red-500">*</span></label>
                            <select name="client_id" id="client_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ $client->id == $intervention->client_id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Titre de
                                l'intervention <span class="text-red-500">*</span></label>
                            <input type="text" name="title" id="title" value="{{ old('title', $intervention->title) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description
                                (optionnel)</label>
                            <textarea name="description" id="description" rows="3"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $intervention->description) }}</textarea>
                        </div>

                        <div>
                            <label for="intervention_date" class="block text-sm font-medium text-gray-700 mb-1">Date et
                                heure <span class="text-red-500">*</span></label>
                            <!-- On formate la date pour que le champ datetime-local l'accepte -->
                            <input type="datetime-local" name="intervention_date" id="intervention_date"
                                value="{{ old('intervention_date', \Carbon\Carbon::parse($intervention->intervention_date)->format('Y-m-d\TH:i')) }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Statut <span
                                    class="text-red-500">*</span></label>
                            <select name="status" id="status"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                <option value="en_attente" {{ $intervention->status == 'en_attente' ? 'selected' : '' }}>
                                    En attente</option>
                                <option value="en_cours" {{ $intervention->status == 'en_cours' ? 'selected' : '' }}>En
                                    cours</option>
                                <option value="termine" {{ $intervention->status == 'termine' ? 'selected' : '' }}>Terminé
                                </option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-100">
                            <a href="{{ route('interventions.index') }}"
                                class="text-sm text-gray-600 hover:text-gray-900">Annuler</a>
                            <button type="submit"
                                class="bg-gray-800 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition">
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>