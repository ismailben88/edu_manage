<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
protected $fillable = ["nom","prenom","email","date_naissance","filiere_id"];
    public function filiere(){
        return $this->belongsTo(Filiere::class);
    }
    public function notes(){
        return $this->hasMany(Note::class);
    }
    public function matieres(){
        return $this->belongsToMany(Matiere::class);
    }

}
