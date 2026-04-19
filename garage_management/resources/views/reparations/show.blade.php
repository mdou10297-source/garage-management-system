@extends('layouts.app')

@section('title', 'Détails de la Réparation')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-wrench mr-2"></i>Détails de la Réparation
        </h2>
        <div class="flex space-x-3">
            <a href="{{ route('reparations.edit', $reparation) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-edit mr-1"></i>Modifier
            </a>
            <a href="{{ route('reparations.index') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-arrow-left mr-1"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Informations de la réparation -->
        <div class="bg-blue-50 p-5 rounded-lg">
            <h3 class="text-lg font-semibold text-blue-800 mb-4">
                <i class="fas fa-info-circle mr-2"></i>Informations
            </h3>
            <div class="space-y-3">
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-40">ID :</span>
                    <span class="bg-gray-100 px-3 py-1 rounded">{{ $reparation->id }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-40">Date :</span>
                    <span class="font-semibold">{{ $reparation->date }}</span>
                </div>
                <div class="flex items-center">
                    <span class="font-medium text-gray-700 w-40">Durée :</span>
                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded font-medium">
                        {{ $reparation->duree_main_oeuvre }}
                    </span>
                </div>
                <div class="pt-3 border-t border-gray-200">
                    <span class="font-medium text-gray-700 block">Objet :</span>
                    <p class="text-gray-700 mt-2 bg-white p-3 rounded border">
                        {{ $reparation->objet_reparation }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Véhicule concerné -->
        <div class="bg-green-50 p-5 rounded-lg">
            <h3 class="text-lg font-semibold text-green-800 mb-4">
                <i class="fas fa-car mr-2"></i>Véhicule Concerné
            </h3>
            @if($reparation->vehicule)
            <div class="text-center">
                <div class="bg-green-100 text-green-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-car text-2xl"></i>
                </div>
                <h4 class="text-xl font-bold text-gray-800">{{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}</h4>
                <p class="text-gray-600">{{ $reparation->vehicule->immatriculation }}</p>
                
                <div class="mt-4 space-y-2">
                    <a href="{{ route('vehicules.show', $reparation->vehicule) }}" 
                       class="inline-block bg-green-200 text-green-800 hover:bg-green-300 py-1 px-3 rounded text-sm transition duration-300">
                        <i class="fas fa-external-link-alt mr-1"></i>Voir le véhicule
                    </a>
                </div>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-car text-gray-300 text-3xl mb-2"></i>
                <p class="text-gray-500">Véhicule non trouvé</p>
            </div>
            @endif
        </div>

        <!-- Techniciens assignés -->
        <div class="bg-purple-50 p-5 rounded-lg">
            <h3 class="text-lg font-semibold text-purple-800 mb-4">
                <i class="fas fa-users mr-2"></i>Techniciens Assignés
                <span class="bg-purple-200 text-purple-800 text-sm px-2 py-1 rounded ml-2">
                    {{ $reparation->techniciens->count() }} technicien(s)
                </span>
            </h3>
            
            @if($reparation->techniciens->count() > 0)
                <div class="space-y-3">
                    @foreach($reparation->techniciens as $technicien)
                    <div class="bg-white p-3 rounded-lg border border-purple-200 hover:shadow-sm transition duration-300">
                        <div class="flex items-center">
                            <div class="bg-purple-100 text-purple-600 w-10 h-10 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $technicien->prenom }} {{ $technicien->nom }}</p>
                                <p class="text-gray-600 text-sm">{{ $technicien->specialite }}</p>
                            </div>
                        </div>
                        <div class="mt-2 text-right">
                            <a href="{{ route('techniciens.show', $technicien) }}" 
                               class="text-purple-600 hover:text-purple-800 text-sm">
                                <i class="fas fa-external-link-alt mr-1"></i>Profil
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-users text-gray-300 text-3xl mb-2"></i>
                    <p class="text-gray-500">Aucun technicien assigné</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection