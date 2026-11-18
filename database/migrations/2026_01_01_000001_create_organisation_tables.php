<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// responsables, ateliers, lignes, equipes, operateurs et comptes
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collaborateurs_responsables', function (Blueprint $table) {
            $table->increments('id_collaborateur');
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->timestamps();
        });

        Schema::create('ateliers', function (Blueprint $table) {
            $table->integer('numero_atelier')->primary();
            $table->string('libelle', 150);
            $table->unsignedInteger('id_collaborateur');
            $table->foreign('id_collaborateur')->references('id_collaborateur')->on('collaborateurs_responsables')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('lignes_production', function (Blueprint $table) {
            $table->integer('numero_ligne')->primary();
            $table->integer('nb_operateurs_necessaires');
            $table->integer('numero_atelier');
            $table->foreign('numero_atelier')->references('numero_atelier')->on('ateliers')->restrictOnDelete();
            $table->timestamps();
        });
        DB::statement('ALTER TABLE lignes_production ADD CONSTRAINT chk_nb_operateurs CHECK (nb_operateurs_necessaires > 0)');

        Schema::create('equipes', function (Blueprint $table) {
            $table->integer('numero_equipe')->primary();
            $table->string('libelle', 150);
            $table->unsignedInteger('id_collaborateur');
            $table->foreign('id_collaborateur')->references('id_collaborateur')->on('collaborateurs_responsables')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('operateurs', function (Blueprint $table) {
            $table->string('matricule', 30)->primary();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->date('date_entree');
            $table->integer('numero_equipe');
            $table->foreign('numero_equipe')->references('numero_equipe')->on('equipes')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('comptes_utilisateurs', function (Blueprint $table) {
            $table->increments('id_compte');
            $table->string('identifiant', 60)->unique();
            $table->string('mot_de_passe_hache');
            $table->string('role', 30);
            $table->boolean('actif')->default(true);
            $table->string('matricule', 30)->nullable()->unique();
            $table->foreign('matricule')->references('matricule')->on('operateurs')->nullOnDelete();
            $table->unsignedInteger('id_collaborateur')->nullable()->unique();
            $table->foreign('id_collaborateur')->references('id_collaborateur')->on('collaborateurs_responsables')->nullOnDelete();
            $table->rememberToken();
            $table->timestamps();
        });
        DB::statement("ALTER TABLE comptes_utilisateurs ADD CONSTRAINT chk_role CHECK (role IN ('ADMINISTRATEUR','RESPONSABLE_ATELIER','COLLABORATEUR_RESPONSABLE','OPERATEUR'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('comptes_utilisateurs');
        Schema::dropIfExists('operateurs');
        Schema::dropIfExists('equipes');
        Schema::dropIfExists('lignes_production');
        Schema::dropIfExists('ateliers');
        Schema::dropIfExists('collaborateurs_responsables');
    }
};
