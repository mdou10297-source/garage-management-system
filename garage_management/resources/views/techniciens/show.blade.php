@extends('layouts.app')

@section('title', 'Détails du Technicien')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-user-cog mr-2"></i>Détails du Technicien
        </h2>
        <div class="flex space-x-3">
            <a href="{{ route('techniciens.edit', $technicien) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-edit mr-1"></i>Modifier
            </a>
            <a href="{{ route('techniciens.index') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-arrow-left mr-1"></i>Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Informations personnelles -->
        <div class="bg-blue-50 p-5 rounded-lg">
            <h3 class="text-lg font-semibold text-blue-800 mb-4">
                <i class="fas fa-id-card mr-2"></i>Informations Personnelles
            </h3>
            <div class="space-y-3">
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-32">ID :</span>
                    <span class="bg-gray-100 px-3 py-1 rounded">{{ $technicien->id }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-32">Nom :</span>
                    <span class="text-lg font-semibold">{{ $technicien->nom }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-32">Prénom :</span>
                    <span class="text-lg font-semibold">{{ $technicien->prenom }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-32">Spécialité :</span>
                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded font-medium">
                        {{ $technicien->specialite }}
                    </span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-32">Créé le :</span>
                    <span class="text-gray-600">{{ $technicien->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-32">Modifié le :</span>
                    <span class="text-gray-600">{{ $technicien->updated_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Réparations assignées -->
        <div class="bg-green-50 p-5 rounded-lg">
            <h3 class="text-lg font-semibold text-green-800 mb-4">
                <i class="fas fa-wrench mr-2"></i>Réparations Assignées
            </h3>
            @if($technicien->reparations->count() > 0)
                <div class="space-y-3">
                    @foreach($technicien->reparations as $reparation)
                    <div class="bg-white p-3 rounded border border-green-200">
                        <div class="flex justify-between">
                            <span class="font-semibold">Réparation #{{ $reparation->id }}</span>
                            <span class="text-sm text-gray-500">{{ $reparation->date }}</span>
                        </div>
                        <p class="text-gray-700 text-sm mt-1">
                            <i class="fas fa-car mr-1"></i>
                            {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                            ({{ $reparation->vehicule->immatriculation }})
                        </p>
                        <p class="text-gray-600 text-sm mt-1 truncate">
                            {{ $reparation->objet_reparation }}
                        </p>
                        <a href="{{ route('reparations.show', $reparation) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm mt-2 inline-block">
                            <i class="fas fa-external-link-alt mr-1"></i>Voir détails
                        </a>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-wrench text-gray-300 text-3xl mb-2"></i>
                    <p class="text-gray-500">Aucune réparation assignée</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection