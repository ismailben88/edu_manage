<?php

use Illuminate\Database\Migrations\Migration;

use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename("matieres_toable","matieres");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::rename("matieres","matieres_toable");
    }
};
