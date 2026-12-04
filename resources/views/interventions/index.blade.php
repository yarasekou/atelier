<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mes Interventions') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-4">
                        <a href="{{ route('interventions.create') }}"
                            class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                            + Nouvelle intervention
                        </a>
                    </div>

                    @if($interventions->isEmpty())
                        <p>Aucune intervention pour le moment.</p>
                    @else
                        <ul class="space-y-2">
                            @foreach($interventions as $intervention)
                                <li class="border-b pb-2">
                                    <strong>{{ $intervention->title }}</strong>
                                    chez {{ $intervention->client->name }}
                                    le {{ \Carbon\Carbon::parse($intervention->intervention_date)->format('d/m/Y à H:i') }}
                                    <span class="text-sm text-gray-500">({{ $intervention->status }})</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>