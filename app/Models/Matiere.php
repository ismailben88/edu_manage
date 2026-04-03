<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $fillable = ["nom","filiere_id"];
     public function filiere(){
        return $this->belongsTo(Filiere::class);
     }
     public function etudiants(){
        return $this->belongsToMany(Etudiant::class);
     }
}
