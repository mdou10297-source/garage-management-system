@extends('layouts.app')

@section('title', 'Ajouter une Réparation')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        <i class="fas fa-wrench mr-2"></i>Nouvelle Réparation
    </h2>
    
    <form action="{{ route('reparations.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label for="vehicule_id" class="block text-gray-700 font-medium mb-2">
                Véhicule *
            </label>
            <select id="vehicule_id" name="vehicule_id" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required>
                <option value="">Sélectionnez un véhicule</option>
                @foreach($vehicules as $vehicule)
                    <option value="{{ $vehicule->id }}">
                        {{ $vehicule->immatriculation }} - {{ $vehicule->marque }} {{ $vehicule->modele }}
                    </option>
                @endforeach
            </select>
            @error('vehicule_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="date" class="block text-gray-700 font-medium mb-2">
                Date *
            </label>
            <input type="date" id="date" name="date" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required value="{{ date('Y-m-d') }}">
            @error('date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="duree_main_oeuvre" class="block text-gray-700 font-medium mb-2">
                Durée main d'œuvre *
            </label>
            <input type="text" id="duree_main_oeuvre" name="duree_main_oeuvre" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required placeholder="Ex: 2 heures, 1 jour..." maxlength="255">
            @error('duree_main_oeuvre')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="objet_reparation" class="block text-gray-700 font-medium mb-2">
                Objet de la réparation *
            </label>
            <textarea id="objet_reparation" name="objet_reparation" rows="4"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required placeholder="Décrivez la réparation à effectuer..."></textarea>
            @error('objet_reparation')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-2">
                Techniciens assignés
            </label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($techniciens as $technicien)
                <label class="flex items-center space-x-2 p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="techniciens[]" value="{{ $technicien->id }}" 
                           class="text-blue-500 rounded focus:ring-blue-500">
                    <span class="text-gray-700">
                        {{ $technicien->prenom }} {{ $technicien->nom }}
                        <span class="text-sm text-gray-500 block">{{ $technicien->specialite }}</span>
                    </span>
                </label>
                @endforeach
            </div>
            @error('techniciens.*')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-between">
            <a href="{{ route('reparations.index') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-arrow-left mr-1"></i>Retour
            </a>
            <button type="submit" 
                    class="bg-purple-500 hover:bg-purple-600 text-white font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-save mr-1"></i>Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection