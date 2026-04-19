@extends('layouts.app')

@section('title', 'Ajouter un Technicien')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-lg mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        <i class="fas fa-user-plus mr-2"></i>Nouveau Technicien
    </h2>
    
    <form action="{{ route('techniciens.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label for="nom" class="block text-gray-700 font-medium mb-2">
                Nom *
            </label>
            <input type="text" id="nom" name="nom" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255">
            @error('nom')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="prenom" class="block text-gray-700 font-medium mb-2">
                Prénom *
            </label>
            <input type="text" id="prenom" name="prenom" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255">
            @error('prenom')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-6">
            <label for="specialite" class="block text-gray-700 font-medium mb-2">
                Spécialité *
            </label>
            <select id="specialite" name="specialite" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required>
                <option value="">Sélectionnez une spécialité</option>
                <option value="Mécanique">Mécanique</option>
                <option value="Carrosserie">Carrosserie</option>
                <option value="Électricité">Électricité</option>
                <option value="Diagnostic">Diagnostic</option>
                <option value="Climatisation">Climatisation</option>
                <option value="Freinage">Freinage</option>
            </select>
            @error('specialite')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-between">
            <a href="{{ route('techniciens.index') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-arrow-left mr-1"></i>Retour
            </a>
            <button type="submit" 
                    class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded transition duration-300">
                <i class="fas fa-save mr-1"></i>Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection