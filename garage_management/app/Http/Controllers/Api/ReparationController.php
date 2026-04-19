<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reparation;
use App\Models\Vehicule;
use App\Models\Technicien;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReparationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reparations = Reparation::with(['vehicule', 'techniciens'])->get();
        return response()->json($reparations);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'required|string|max:255',
            'objet_reparation' => 'required|string',
            'techniciens' => 'nullable|array',
            'techniciens.*' => 'exists:techniciens,id',
        ]);

        $reparation = Reparation::create($validated);
        
        if (isset($validated['techniciens'])) {
            $reparation->techniciens()->attach($validated['techniciens']);
        }

        return response()->json($reparation->load(['vehicule', 'techniciens']), Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Reparation $reparation)
    {
        return response()->json($reparation->load(['vehicule', 'techniciens']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reparation $reparation)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'required|string|max:255',
            'objet_reparation' => 'required|string',
            'techniciens' => 'nullable|array',
            'techniciens.*' => 'exists:techniciens,id',
        ]);

        $reparation->update($validated);
        
        if (isset($validated['techniciens'])) {
            $reparation->techniciens()->sync($validated['techniciens']);
        }

        return response()->json($reparation->load(['vehicule', 'techniciens']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reparation $reparation)
    {
        $reparation->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}