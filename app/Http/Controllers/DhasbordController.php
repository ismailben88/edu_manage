<?php

namespace App\Http\Controllers;
use App\Models\Etudiant;
use App\Models\Filiere;
class DhasbordController extends Controller
{
   public function index(){
     $totalEtudiants =Etudiant::count();
     $totalFilieres = Filiere::count();
     $topFiveEtudiant =Etudiant::withAvg("notes","note")->orderByDesc("notes_avg_note")->take(5)->get();
     $avgNoteForfiliere=Filiere::withAvg("notes","note")->get();
     $etudiantEchec=Etudiant::withAvg("notes","note")->groupBy("etudiants.id")->having("notes_avg_note","<",10)->get();


     return view("dashboard",compact("totalEtudiants","topFiveEtudiant","totalFilieres","avgNoteForfiliere","etudiantEchec"));

   }
}
