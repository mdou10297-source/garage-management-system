@extends('layouts.app')

@section('title', 'Liste des Techniciens')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-tools mr-2"></i>Liste des Techniciens
        </h2>
        <a href="{{ route('techniciens.create') }}" 
           class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded transition duration-300">
            <i class="fas fa-user-plus mr-1"></i>Nouveau Technicien
        </a>
    </div>

    @if($techniciens->isEmpty())
        <div class="text-center py-8">
            <i class="fas fa-tools text-gray-400 text-5xl mb-4"></i>
            <p class="text-gray-600">Aucun technicien enregistré.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($techniciens as $technicien)
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-5 hover:shadow-lg transition duration-300">
                <div class="flex items-center mb-4">
                    <div class="bg-blue-100 text-blue-600 w-12 h-12 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user-cog text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-gray-800">{{ $technicien->prenom }} {{ $technicien->nom }}</h3>
                        <p class="text-gray-600 text-sm">ID: {{ $technicien->id }}</p>
                    </div>
                </div>
                
                <div class="mb-4">
                    <p class="text-gray-700">
                        <i class="fas fa-certificate text-yellow-500 mr-2"></i>
                        <span class="font-semibold">Spécialité:</span> {{ $technicien->specialite }}
                    </p>
                </div>
                
                <div class="flex justify-end space-x-2 pt-3 border-t border-gray-200">
                    <a href="{{ route('techniciens.show', $technicien) }}" 
                       class="bg-blue-100 text-blue-600 hover:bg-blue-200 py-1 px-3 rounded text-sm">
                        <i class="fas fa-eye mr-1"></i>Voir
                    </a>
                    <a href="{{ route('techniciens.edit', $technicien) }}" 
                       class="bg-yellow-100 text-yellow-600 hover:bg-yellow-200 py-1 px-3 rounded text-sm">
                        <i class="fas fa-edit mr-1"></i>Éditer
                    </a>
                    <form action="{{ route('techniciens.destroy', $technicien) }}" method="POST" 
                          onsubmit="return confirm('Supprimer ce technicien ?')" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-100 text-red-600 hover:bg-red-200 py-1 px-3 rounded text-sm">
                            <i class="fas fa-trash mr-1"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection