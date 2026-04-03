<?php

namespace App\Http\Controllers;

use App\Http\Requests\FiliereRequest;
use App\Models\Filiere;
class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $filieres=Filiere::all();
       return view("filiere.index",compact("filieres"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
     return view("filiere.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FiliereRequest $request)
    {
          Filiere::create($request->validated());
          return to_route("etudiants.index")
          ->with("success","filare bien ajouter");
    }

    /**
     * Display the specified resource.
     */
    public function show(Filiere $filiere)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Filiere $filiere)
    {
    return view("filiere.edit",compact("filiere"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FiliereRequest $request, Filiere $filiere)
    {
    //    dd($filiere);
       $filiere->update($request->validated());
       return to_route("filieres.index")->with("success","fileire bien  modifier");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Filiere $filiere)
    {
     $filiere->delete();
     return to_route("filieres.index")
     ->with("success", "filiere bien suprimer");
    }
}
