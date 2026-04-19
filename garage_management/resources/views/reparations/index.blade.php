@extends('layouts.app')

@section('title', 'Liste des Réparations')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-wrench mr-2"></i>Liste des Réparations
        </h2>
        <a href="{{ route('reparations.create') }}" 
           class="bg-purple-500 hover:bg-purple-600 text-white font-bold py-2 px-4 rounded transition duration-300">
            <i class="fas fa-plus-circle mr-1"></i>Nouvelle Réparation
        </a>
    </div>

    @if($reparations->isEmpty())
        <div class="text-center py-8">
            <i class="fas fa-wrench text-gray-400 text-5xl mb-4"></i>
            <p class="text-gray-600">Aucune réparation enregistrée.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="py-3 px-4 text-left">ID</th>
                        <th class="py-3 px-4 text-left">Date</th>
                        <th class="py-3 px-4 text-left">Véhicule</th>
                        <th class="py-3 px-4 text-left">Durée</th>
                        <th class="py-3 px-4 text-left">Objet</th>
                        <th class="py-3 px-4 text-left">Techniciens</th>
                        <th class="py-3 px-4 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reparations as $reparation)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $reparation->id }}</td>
                        <td class="py-3 px-4">{{ \Carbon\Carbon::parse($reparation->date)->format('d/m/Y') }}</td>
                        <td class="py-3 px-4">
                            <span class="font-semibold">{{ $reparation->vehicule->immatriculation }}</span><br>
                            <span class="text-sm text-gray-600">{{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}</span>
                        </td>
                        <td class="py-3 px-4">{{ $reparation->duree_main_oeuvre }}</td>
                        <td class="py-3 px-4 max-w-xs truncate">{{ $reparation->objet_reparation }}</td>
                        <td class="py-3 px-4">
                            @foreach($reparation->techniciens as $technicien)
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium mr-1 mb-1 px-2.5 py-0.5 rounded inline-block">
                                    {{ $technicien->prenom }}
                                </span>
                            @endforeach
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('reparations.show', $reparation) }}" 
                                   class="bg-blue-100 text-blue-600 hover:bg-blue-200 py-1 px-3 rounded text-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('reparations.edit', $reparation) }}" 
                                   class="bg-yellow-100 text-yellow-600 hover:bg-yellow-200 py-1 px-3 rounded text-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('reparations.destroy', $reparation) }}" method="POST" 
                                      onsubmit="return confirm('Supprimer cette réparation ?')" class="inline">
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