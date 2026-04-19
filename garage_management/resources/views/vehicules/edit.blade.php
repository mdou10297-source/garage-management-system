@extends('layouts.app')

@section('title', 'Modifier le Véhicule')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-lg mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        <i class="fas fa-car mr-2"></i>Modifier le Véhicule
    </h2>
    
    <form action="{{ route('vehicules.update', $vehicule) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="immatriculation" class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-id-card-alt mr-1"></i>Immatriculation *
            </label>
            <input type="text" id="immatriculation" name="immatriculation" 
                   value="{{ old('immatriculation', $vehicule->immatriculation) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255" placeholder="Ex: AB-123-CD">
            @error('immatriculation')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="marque" class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-tag mr-1"></i>Marque *
            </label>
            <input type="text" id="marque" name="marque" 
                   value="{{ old('marque', $vehicule->marque) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255" placeholder="Ex: Renault">
            @error('marque')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-6">
            <label for="modele" class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-car-side mr-1"></i>Modèle *
            </label>
            <input type="text" id="modele" name="modele" 
                   value="{{ old('modele', $vehicule->modele) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255" placeholder="Ex: Clio">
            @error('modele')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-between pt-4 border-t border-gray-200">
            <a href="{{ route('vehicules.show', $vehicule) }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-times mr-1"></i>Annuler
            </a>
            <button type="submit" 
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-save mr-1"></i>Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection