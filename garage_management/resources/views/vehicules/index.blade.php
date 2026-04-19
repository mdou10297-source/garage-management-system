@extends('layouts.app')

@section('title', 'Liste des Véhicules')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-car mr-2"></i>Liste des Véhicules
        </h2>
        <a href="{{ route('vehicules.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded transition duration-300">
            <i class="fas fa-plus mr-1"></i>Nouveau Véhicule
        </a>
    </div>

    @if($vehicules->isEmpty())
        <div class="text-center py-8">
            <i class="fas fa-car text-gray-400 text-5xl mb-4"></i>
            <p class="text-gray-600">Aucun véhicule enregistré.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-3 px-4 text-left">ID</th>
                        <th class="py-3 px-4 text-left">Immatriculation</th>
                        <th class="py-3 px-4 text-left">Marque</th>
                        <th class="py-3 px-4 text-left">Modèle</th>
                        <th class="py-3 px-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vehicules as $vehicule)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $vehicule->id }}</td>
                        <td class="py-3 px-4 font-semibold">{{ $vehicule->immatriculation }}</td>
                        <td class="py-3 px-4">{{ $vehicule->marque }}</td>
                        <td class="py-3 px-4">{{ $vehicule->modele }}</td>
                        <td class="py-3 px-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('vehicules.show', $vehicule) }}" 
                                   class="bg-blue-100 text-blue-600 hover:bg-blue-200 py-1 px-3 rounded text-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('vehicules.edit', $vehicule) }}" 
                                   class="bg-yellow-100 text-yellow-600 hover:bg-yellow-200 py-1 px-3 rounded text-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST" 
                                      onsubmit="return confirm('Supprimer ce véhicule ?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-100 text-red-600 hover:bg-red-200 py-1 px-3 rounded text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection