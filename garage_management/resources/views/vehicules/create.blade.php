@extends('layouts.app')

@section('title', 'Ajouter un Véhicule')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-lg mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        <i class="fas fa-car-plus mr-2"></i>Nouveau Véhicule
    </h2>
    
    <form action="{{ route('vehicules.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label for="immatriculation" class="block text-gray-700 font-medium mb-2">
                Immatriculation *
            </label>
            <input type="text" id="immatriculation" name="immatriculation" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255">
            @error('immatriculation')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="marque" class="block text-gray-700 font-medium mb-2">
                Marque *
            </label>
            <input type="text" id="marque" name="marque" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255">
            @error('marque')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-6">
            <label for="modele" class="block text-gray-700 font-medium mb-2">
                Modèle *
            </label>
            <input type="text" id="modele" name="modele" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255">
            @error('modele')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-between">
            <a href="{{ route('vehicules.index') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-arrow-left mr-1"></i>Retour
            </a>
            <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-save mr-1"></i>Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection