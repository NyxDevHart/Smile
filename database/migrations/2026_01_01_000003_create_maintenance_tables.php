<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// machines, maintenances, interventions et pieces
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machines', function (Blueprint $table) {
            $table->increments('id_machine');
            $table->string('libelle', 150)->nullable();
            $table->integer('numero_ligne');
            $table->foreign('numero_ligne')->references('numero_ligne')->on('lignes_production')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('maintenances', function (Blueprint $table) {
            $table->increments('id_maintenance');
            $table->dateTime('debut');
            $table->integer('duree_minutes')->nullable();
            $table->unsignedInteger('id_machine');
            $table->foreign('id_machine')->references('id_machine')->on('machines')->restrictOnDelete();
            $table->timestamps();
        });
        DB::statement('ALTER TABLE maintenances ADD CONSTRAINT chk_duree CHECK (duree_minutes >= 0)');

        Schema::create('interventions', function (Blueprint $table) {
            $table->increments('id_intervention');
            $table->unsignedInteger('id_maintenance');
            $table->foreign('id_maintenance')->references('id_maintenance')->on('maintenances')->cascadeOnDelete();
            $table->string('matricule', 30);
            $table->foreign('matricule')->references('matricule')->on('operateurs')->restrictOnDelete();
            $table->unique(['id_maintenance', 'matricule']);
            $table->timestamps();
        });

        Schema::create('pieces', function (Blueprint $table) {
            $table->string('reference_piece', 50)->primary();
            $table->string('libelle', 150);
            $table->decimal('prix_unitaire_ht', 12, 2);
            $table->integer('quantite_stock')->default(0);
            $table->timestamps();
        });
        DB::statement('ALTER TABLE pieces ADD CONSTRAINT chk_piece_valeurs CHECK (prix_unitaire_ht >= 0 AND quantite_stock >= 0)');

        Schema::create('consommations_pieces', function (Blueprint $table) {
            $table->increments('id_consommation');
            $table->unsignedInteger('id_intervention');
            $table->foreign('id_intervention')->references('id_intervention')->on('interventions')->cascadeOnDelete();
            $table->string('reference_piece', 50);
            $table->foreign('reference_piece')->references('reference_piece')->on('pieces')->restrictOnDelete();
            $table->integer('quantite_consommee');
            $table->timestamps();
        });
        DB::statement('ALTER TABLE consommations_pieces ADD CONSTRAINT chk_qte_conso CHECK (quantite_consommee > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('consommations_pieces');
        Schema::dropIfExists('pieces');
        Schema::dropIfExists('interventions');
        Schema::dropIfExists('maintenances');
        Schema::dropIfExists('machines');
    }
};
