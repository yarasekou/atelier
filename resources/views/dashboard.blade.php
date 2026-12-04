<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Les cartes de statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <!-- Carte Clients -->
                <div
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex items-center justify-between border-l-4 border-blue-500">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase">Clients</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalClients }}</p>
                    </div>
                    <div class="text-blue-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                </div>

                <!-- Carte Interventions -->
                <div
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex items-center justify-between border-l-4 border-indigo-500">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase">Interventions</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalInterventions }}</p>
                    </div>
                    <div class="text-indigo-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Carte En attente -->
                <div
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex items-center justify-between border-l-4 border-orange-500">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase">En attente</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $interventionsEnAttente }}</p>
                    </div>
                    <div class="text-orange-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

            </div>

            <!-- Interventions du jour -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4 border-b pb-2">Vos interventions d'aujourd'hui</h3>

                    @if($interventionsDuJour->isEmpty())
                        <p class="text-gray-500 italic">Aucune intervention prévue aujourd'hui. Profitez-en !</p>
                    @else
                        <ul class="space-y-3">
                            @foreach($interventionsDuJour as $intervention)
                                <li class="flex items-center justify-between p-3 bg-gray-50 rounded-md">
                                    <div>
                                        <p class="font-semibold">{{ $intervention->title }}</p>
                                        <p class="text-sm text-gray-600">Chez {{ $intervention->client->name }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-indigo-600">
                                            {{ \Carbon\Carbon::parse($intervention->intervention_date)->format('H:i') }}
                                        </p>
                                        <span
                                            class="text-xs uppercase px-2 py-1 rounded-full bg-gray-200">{{ $intervention->status }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>