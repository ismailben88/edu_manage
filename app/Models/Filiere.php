<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    protected $fillable = ["nom","description"];
    public function etudiants(){
        return $this->hasMany(Etudiant::class);
    }
    public function matieres(){
        return $this->hasMany(Matiere::class);
    }
    public function notes(){
        return $this->hasManyThrough(Note::class,Etudiant::class);
    }
}
