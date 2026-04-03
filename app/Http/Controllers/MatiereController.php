<?php

namespace App\Http\Controllers;

use App\Http\Requests\MatiereRequest;
use App\Models\Filiere;
use App\Models\Matiere;

class MatiereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matieres = Matiere::with('filiere')->latest()->get();

        return view('matiere.index', compact('matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $filieres = Filiere::orderBy('nom')->get();
        return view('matiere.create', compact('filieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MatiereRequest $request)
    {
        Matiere::create($request->validated());

        return to_route('matieres.index')
            ->with('success', 'La matière a été créée avec succès.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matiere $matiere)
    {
        $filieres = Filiere::orderBy('nom')->get();

        return view('matiere.edit', compact('matiere', 'filieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MatiereRequest $request, Matiere $matiere)
    {
        $matiere->update($request->validated());

        return to_route('matieres.index')
            ->with('success', 'La matière a été modifiée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matiere $matiere)
    {
        $matiere->delete();

        return to_route('matieres.index')
            ->with('success', 'La matière a été supprimée avec succès.');
    }
}
