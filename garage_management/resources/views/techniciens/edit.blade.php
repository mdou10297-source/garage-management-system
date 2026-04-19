@extends('layouts.app')

@section('title', 'Modifier le Technicien')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-lg mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        <i class="fas fa-user-edit mr-2"></i>Modifier le Technicien
    </h2>
    
    <form action="{{ route('techniciens.update', $technicien) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="nom" class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-user mr-1"></i>Nom *
            </label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $technicien->nom) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255" placeholder="Ex: Martin">
            @error('nom')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="prenom" class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-user-circle mr-1"></i>Prénom *
            </label>
            <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $technicien->prenom) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required maxlength="255" placeholder="Ex: Jean">
            @error('prenom')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-6">
            <label for="specialite" class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-certificate mr-1"></i>Spécialité *
            </label>
            <select id="specialite" name="specialite" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required>
                <option value="">Sélectionnez une spécialité</option>
                <option value="Mécanique générale" {{ $technicien->specialite == 'Mécanique générale' ? 'selected' : '' }}>Mécanique générale</option>
                <option value="Carrosserie" {{ $technicien->specialite == 'Carrosserie' ? 'selected' : '' }}>Carrosserie</option>
                <option value="Électricité auto" {{ $technicien->specialite == 'Électricité auto' ? 'selected' : '' }}>Électricité auto</option>
                <option value="Diagnostic électronique" {{ $technicien->specialite == 'Diagnostic électronique' ? 'selected' : '' }}>Diagnostic électronique</option>
                <option value="Climatisation" {{ $technicien->specialite == 'Climatisation' ? 'selected' : '' }}>Climatisation</option>
                <option value="Freins et suspensions" {{ $technicien->specialite == 'Freins et suspensions' ? 'selected' : '' }}>Freins et suspensions</option>
                <option value="Moteur" {{ $technicien->specialite == 'Moteur' ? 'selected' : '' }}>Moteur</option>
                <option value="Transmission" {{ $technicien->specialite == 'Transmission' ? 'selected' : '' }}>Transmission</option>
            </select>
            @error('specialite')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-between pt-4 border-t border-gray-200">
            <a href="{{ route('techniciens.show', $technicien) }}" 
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