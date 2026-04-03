<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * notes          → id, etudiant_id, matiere_id, note, semestre
     */
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId("etudiant_id")->constrained("etudiants")->onDelete("cascade");
            $table->foreignId("matiere_id")->constrained("matieres")->onDelete("cascade");
            $table->decimal("note");
            $table->string("semestre");
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
