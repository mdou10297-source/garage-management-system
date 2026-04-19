<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Table véhicules
        Schema::create('vehicules', function (Blueprint $table) {
            $table->id();
            $table->string('immatriculation');
            $table->string('marque');
            $table->string('modele');
            $table->timestamps();
        });

        // 2. Table techniciens
        Schema::create('techniciens', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('specialite');
            $table->timestamps();
        });

        // 3. Table réparations
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicule_id')->constrained('vehicules')->onDelete('cascade');
            $table->date('date');
            $table->string('duree_main_oeuvre');
            $table->text('objet_reparation');
            $table->timestamps();
        });

        // 4. Table pivot (techniciens-réparations)
        Schema::create('reparation_technicien', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reparation_id')->constrained('reparations')->onDelete('cascade');
            $table->foreignId('technicien_id')->constrained('techniciens')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reparation_technicien');
        Schema::dropIfExists('reparations');
        Schema::dropIfExists('techniciens');
        Schema::dropIfExists('vehicules');
    }
};