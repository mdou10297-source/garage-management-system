@extends('layouts.app')

@section('title', 'Modifier la Réparation')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        <i class="fas fa-wrench mr-2"></i>Modifier la Réparation
    </h2>
    
    <form action="{{ route('reparations.update', $reparation) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="vehicule_id" class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-car mr-1"></i>Véhicule *
            </label>
            <select id="vehicule_id" name="vehicule_id" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required>
                <option value="">Sélectionnez un véhicule</option>
                @foreach($vehicules as $vehicule)
                    <option value="{{ $vehicule->id }}" {{ $reparation->vehicule_id == $vehicule->id ? 'selected' : '' }}>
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
                <i class="fas fa-calendar-alt mr-1"></i>Date *
            </label>
            <input type="date" id="date" name="date" 
                   value="{{ old('date', $reparation->date) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required>
            @error('date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="duree_main_oeuvre" class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-clock mr-1"></i>Durée main d'œuvre *
            </label>
            <input type="text" id="duree_main_oeuvre" name="duree_main_oeuvre" 
                   value="{{ old('duree_main_oeuvre', $reparation->duree_main_oeuvre) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required placeholder="Ex: 2 heures, 1 jour..." maxlength="255">
            @error('duree_main_oeuvre')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="objet_reparation" class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-clipboard-list mr-1"></i>Objet de la réparation *
            </label>
            <textarea id="objet_reparation" name="objet_reparation" rows="4"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                   required placeholder="Décrivez la réparation à effectuer...">{{ old('objet_reparation', $reparation->objet_reparation) }}</textarea>
            @error('objet_reparation')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-6">
            <label class="block text-gray-700 font-medium mb-2">
                <i class="fas fa-users mr-1"></i>Techniciens assignés
            </label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($techniciens as $technicien)
                <label class="flex items-center space-x-2 p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <input type="checkbox" name="techniciens[]" value="{{ $technicien->id }}" 
                           class="text-blue-500 rounded focus:ring-blue-500"
                           {{ in_array($technicien->id, $reparation->techniciens->pluck('id')->toArray()) ? 'checked' : '' }}>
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
        
        <div class="flex justify-between pt-4 border-t border-gray-200">
            <a href="{{ route('reparations.show', $reparation) }}" 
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