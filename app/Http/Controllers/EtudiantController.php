<?php

namespace App\Http\Controllers;

use App\Http\Requests\EtudiantRequest;
use App\Models\Etudiant;
use App\Models\Filiere;
use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants =Etudiant::all();
        return view("etudiant.index",compact("etudiants"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $filieres=Filiere::all();
        return view("etudiant.create", compact("filieres"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EtudiantRequest $request)
    {
        // dd($request->validated());
        Etudiant::create($request->validated());
        return to_route("etudiants.index")->with("success", "etudiant bien ajouter");
    }

    /**
     * Display the specified resource.
     */
    public function show(Etudiant $etudiant)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Etudiant $etudiant)
    {
        $filieres=Filiere::all();
      return view("etudiant.edit", compact("etudiant","filieres"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Etudiant $etudiant)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Etudiant $etudiant)
    {
     $etudiant->delete();
     return to_route("etudiants.index")
     ->with("success","etudiant bien delete");

    }
}
