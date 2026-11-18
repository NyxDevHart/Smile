<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// fournisseurs, achats et nomenclature
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fournisseurs', function (Blueprint $table) {
            $table->string('code_fournisseur', 30)->primary();
            $table->string('raison_sociale', 150);
            $table->string('adresse', 255);
            $table->string('telephone', 30);
            $table->timestamps();
        });

        Schema::create('piece_fournisseur', function (Blueprint $table) {
            $table->string('reference_piece', 50);
            $table->foreign('reference_piece')->references('reference_piece')->on('pieces')->cascadeOnDelete();
            $table->string('code_fournisseur', 30);
            $table->foreign('code_fournisseur')->references('code_fournisseur')->on('fournisseurs')->restrictOnDelete();
            $table->primary(['reference_piece', 'code_fournisseur']);
        });

        Schema::create('achats_pieces', function (Blueprint $table) {
            $table->increments('id_achat');
            $table->string('reference_piece', 50);
            $table->foreign('reference_piece')->references('reference_piece')->on('pieces')->restrictOnDelete();
            $table->string('code_fournisseur', 30);
            $table->foreign('code_fournisseur')->references('code_fournisseur')->on('fournisseurs')->restrictOnDelete();
            $table->date('date_achat');
            $table->decimal('prix_achat_unitaire', 12, 2);
            $table->timestamps();
        });
        DB::statement('ALTER TABLE achats_pieces ADD CONSTRAINT chk_prix_achat CHECK (prix_achat_unitaire >= 0)');

        Schema::create('compositions_pieces', function (Blueprint $table) {
            $table->string('piece_composee', 50);
            $table->foreign('piece_composee')->references('reference_piece')->on('pieces')->cascadeOnDelete();
            $table->string('piece_composant', 50);
            $table->foreign('piece_composant')->references('reference_piece')->on('pieces')->restrictOnDelete();
            $table->integer('quantite_composant');
            $table->primary(['piece_composee', 'piece_composant']);
            $table->timestamps();
        });
        DB::statement('ALTER TABLE compositions_pieces ADD CONSTRAINT chk_composition CHECK (quantite_composant > 0 AND piece_composee <> piece_composant)');
    }

    public function down(): void
    {
        Schema::dropIfExists('compositions_pieces');
        Schema::dropIfExists('achats_pieces');
        Schema::dropIfExists('piece_fournisseur');
        Schema::dropIfExists('fournisseurs');
    }
};
