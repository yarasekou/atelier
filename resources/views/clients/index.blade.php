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
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    <div class="mb-4">
                        <a href="{{ route('clients.create') }}"
                            class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                            + Ajouter un client
                        </a>
                    </div>
                    <h1 class="text-lg font-bold mb-4">Liste des clients</h1>

                    @if($clients->isEmpty())
                        <p>Aucun client pour le moment.</p>
                    @else
                        <ul>
                            @foreach($clients as $client)
                                <li class="mb-2">
                                    <a href="{{ route('clients.show', $client) }}" class="text-blue-600 hover:underline">
                                        {{ $client->name }}
                                    </a>
                                    - {{ $client->phone }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>