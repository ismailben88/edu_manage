<?php

use App\Http\Controllers\DhasbordController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return  redirect("/login");
});
Route::get('/dashboard',[DhasbordController::class ,"index"])->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Notes routes
    // Route::get("/notes", [NoteController::class, "index"])->name("notes.index");
    // Route::get("/notes/create", [NoteController::class, "showNoteForm"])->name("notes.create");
    // Route::post("/notes", [NoteController::class, "store"])->name("notes.store");
    Route::resource("/notes",NoteController::class);
    Route::resource("etudiants", EtudiantController::class);
    Route::resource("filieres", FiliereController::class);
    Route::resource("matieres", MatiereController::class);
    Route::get("/etudiants/{etudiant}/notes", [EtudiantController::class, "showNotes"])->name("etudiants.notes");
});
// Notes d'un étudiant
require __DIR__.'/auth.php';
