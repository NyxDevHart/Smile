<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// produits, lots et incidents
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->string('reference_produit', 50)->primary();
            $table->string('designation', 150);
            $table->decimal('prix_vente_unitaire', 12, 2);
            $table->integer('quantite_stock')->default(0);
            $table->timestamps();
        });
        DB::statement('ALTER TABLE produits ADD CONSTRAINT chk_produit_valeurs CHECK (prix_vente_unitaire >= 0 AND quantite_stock >= 0)');

        Schema::create('lots_production', function (Blueprint $table) {
            $table->increments('id_lot');
            $table->date('date_production');
            $table->integer('numero_ligne');
            $table->foreign('numero_ligne')->references('numero_ligne')->on('lignes_production')->restrictOnDelete();
            $table->string('reference_produit', 50);
            $table->foreign('reference_produit')->references('reference_produit')->on('produits')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('lot_operateur', function (Blueprint $table) {
            $table->unsignedInteger('id_lot');
            $table->foreign('id_lot')->references('id_lot')->on('lots_production')->cascadeOnDelete();
            $table->string('matricule', 30);
            $table->foreign('matricule')->references('matricule')->on('operateurs')->restrictOnDelete();
            $table->primary(['id_lot', 'matricule']);
        });

        Schema::create('types_incident', function (Blueprint $table) {
            $table->string('code_type', 20)->primary();
            $table->string('libelle', 150);
            $table->timestamps();
        });

        Schema::create('incidents_production', function (Blueprint $table) {
            $table->increments('numero_incident');
            $table->integer('temps_arret_minutes')->default(0);
            $table->unsignedInteger('id_lot');
            $table->foreign('id_lot')->references('id_lot')->on('lots_production')->restrictOnDelete();
            $table->string('code_type', 20);
            $table->foreign('code_type')->references('code_type')->on('types_incident')->restrictOnDelete();
            $table->timestamps();
        });
        DB::statement('ALTER TABLE incidents_production ADD CONSTRAINT chk_temps_arret CHECK (temps_arret_minutes >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents_production');
        Schema::dropIfExists('types_incident');
        Schema::dropIfExists('lot_operateur');
        Schema::dropIfExists('lots_production');
        Schema::dropIfExists('produits');
    }
};
