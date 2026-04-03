<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Etudiant;
use App\Models\Matiere;
use App\Models\Note;


class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notes=Note::all();
       return view("note.index",compact("notes"));
    }
    /**
     * Show the form for creating a new resource.
     */
   public function create(){
    $etudiants=Etudiant::all();
    $matieres=Matiere::all();
      return view("note.create",compact("matieres","etudiants"));
   }
    /**
     * Store a newly created resource in storage.
     */
    public function store(NoteRequest $request)
    {
      Note::create($request->validated());
        return to_route("notes.index")
        ->with("success","note bien crier");
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        $etudiants=Etudiant::all();
        $matieres =Matiere::all();
       return view("note.edit",compact("matieres","etudiants","note"));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(NoteRequest $request, Note $note)
    {
       $note->update($request->validated());
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        $note->delete();
        return to_route("notes.index")
         ->with("success","note delete with success");

    }
}
