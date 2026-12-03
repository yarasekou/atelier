<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mes Clients') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <a href="{{ route('clients.create') }}"
                            class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                            + Ajouter un client
                        </a>
                    </div>
                    <h1>Liste des clients</h1>

                    @if($clients->isEmpty())
                        <p>Aucun client pour le moment.</p>
                    @else
                        <ul>
                            @foreach($clients as $client)
                                <li>{{ $client->name }} - {{ $client->phone }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>