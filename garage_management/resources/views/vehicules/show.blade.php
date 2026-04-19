@extends('layouts.app')

@section('title', 'Détails du Véhicule')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-car mr-2"></i>Détails du Véhicule
        </h2>
        <div class="flex space-x-3">
            <a href="{{ route('vehicules.edit', $vehicule) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-edit mr-1"></i>Modifier
            </a>
            <a href="{{ route('vehicules.index') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-arrow-left mr-1"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Informations du véhicule -->
        <div class="bg-blue-50 p-5 rounded-lg">
            <h3 class="text-lg font-semibold text-blue-800 mb-4">
                <i class="fas fa-info-circle mr-2"></i>Informations du Véhicule
            </h3>
            <div class="space-y-3">
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-40">ID :</span>
                    <span class="bg-gray-100 px-3 py-1 rounded">{{ $vehicule->id }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-40">Immatriculation :</span>
                    <span class="text-xl font-bold text-blue-600">{{ $vehicule->immatriculation }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-40">Marque :</span>
                    <span class="text-lg font-semibold">{{ $vehicule->marque }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-40">Modèle :</span>
                    <span class="text-lg font-semibold">{{ $vehicule->modele }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-40">Créé le :</span>
                    <span class="text-gray-600">{{ $vehicule->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-40">Modifié le :</span>
                    <span class="text-gray-600">{{ $vehicule->updated_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Historique des réparations -->
        <div class="bg-green-50 p-5 rounded-lg">
            <h3 class="text-lg font-semibold text-green-800 mb-4">
                <i class="fas fa-wrench mr-2"></i>Historique des Réparations
                <span class="bg-green-200 text-green-800 text-sm px-2 py-1 rounded ml-2">
                    {{ $vehicule->reparations->count() }} réparation(s)
                </span>
            </h3>
            
            @if($vehicule->reparations->count() > 0)
                <div class="space-y-3 max-h-96 overflow-y-auto pr-2">
                    @foreach($vehicule->reparations as $reparation)
                    <div class="bg-white p-4 rounded-lg border border-green-200 hover:shadow-md transition duration-300">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="font-semibold text-gray-800">Réparation #{{ $reparation->id }}</span>
                                <span class="ml-2 bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                    {{ $reparation->date }}
                                </span>
                            </div>
                            <a href="{{ route('reparations.show', $reparation) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        </div>
                        
                        <p class="text-gray-700 mt-2 text-sm">
                            {{ Str::limit($reparation->objet_reparation, 100) }}
                        </p>
                        
                        <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
                            <span class="text-gray-500 text-sm">
                                <i class="fas fa-clock mr-1"></i>{{ $reparation->duree_main_oeuvre }}
                            </span>
                            
                            @if($reparation->techniciens->count() > 0)
                            <div class="flex flex-wrap gap-1">
                                @foreach($reparation->techniciens as $technicien)
                                <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded">
                                    {{ $technicien->prenom }}
                                </span>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-wrench text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500">Aucune réparation enregistrée pour ce véhicule</p>
                    <a href="{{ route('reparations.create') }}" 
                       class="inline-block mt-3 text-blue-600 hover:text-blue-800">
                        <i class="fas fa-plus-circle mr-1"></i>Créer une réparation
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection