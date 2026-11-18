<?php

namespace Database\Seeders;

use App\Models\AchatPiece;
use App\Models\Atelier;
use App\Models\CollaborateurResponsable;
use App\Models\CompteUtilisateur;
use App\Models\ConsommationPiece;
use App\Models\Equipe;
use App\Models\Fournisseur;
use App\Models\IncidentProduction;
use App\Models\Intervention;
use App\Models\LigneProduction;
use App\Models\LotProduction;
use App\Models\Machine;
use App\Models\Maintenance;
use App\Models\Operateur;
use App\Models\Piece;
use App\Models\Produit;
use App\Models\TypeIncident;
use Illuminate\Database\Seeder;

// donnees de test. comptes : admin, resp.atelier, collab, operateur (mot de passe : password)
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // responsables
        $kone   = CollaborateurResponsable::create(['nom' => 'Koné', 'prenom' => 'Ibrahim']);
        $yao    = CollaborateurResponsable::create(['nom' => 'Yao', 'prenom' => 'Adjoua']);
        $traore = CollaborateurResponsable::create(['nom' => 'Traoré', 'prenom' => 'Moussa']);

        // ateliers et lignes
        Atelier::create(['numero_atelier' => 1, 'libelle' => 'Assemblage', 'id_collaborateur' => $kone->id_collaborateur]);
        Atelier::create(['numero_atelier' => 2, 'libelle' => 'Conditionnement', 'id_collaborateur' => $yao->id_collaborateur]);

        foreach ([[101, 4, 1], [102, 3, 1], [201, 2, 2], [202, 5, 2]] as [$num, $nb, $atelier]) {
            LigneProduction::create(['numero_ligne' => $num, 'nb_operateurs_necessaires' => $nb, 'numero_atelier' => $atelier]);
        }

        // équipes et opérateurs
        Equipe::create(['numero_equipe' => 1, 'libelle' => 'Équipe du matin', 'id_collaborateur' => $traore->id_collaborateur]);
        Equipe::create(['numero_equipe' => 2, 'libelle' => 'Équipe du soir', 'id_collaborateur' => $traore->id_collaborateur]);

        $operateurs = [
            ['OP001', "N'Guessan", 'Aya', '2021-03-15', 1],
            ['OP002', 'Kouassi', 'Jean-Marc', '2020-09-01', 1],
            ['OP003', 'Bamba', 'Fatou', '2022-01-10', 1],
            ['OP004', 'Diallo', 'Seydou', '2019-06-20', 2],
            ['OP005', 'Gbagbo', 'Prisca', '2023-02-05', 2],
            ['OP006', 'Ouattara', 'Lassina', '2024-04-18', 2],
        ];
        foreach ($operateurs as [$mat, $nom, $prenom, $date, $eq]) {
            Operateur::create(['matricule' => $mat, 'nom' => $nom, 'prenom' => $prenom, 'date_entree' => $date, 'numero_equipe' => $eq]);
        }

        // comptes utilisateurs
        CompteUtilisateur::create(['identifiant' => 'admin', 'mot_de_passe_hache' => 'password', 'role' => 'ADMINISTRATEUR']);
        CompteUtilisateur::create(['identifiant' => 'resp.atelier', 'mot_de_passe_hache' => 'password', 'role' => 'RESPONSABLE_ATELIER', 'id_collaborateur' => $kone->id_collaborateur]);
        CompteUtilisateur::create(['identifiant' => 'collab', 'mot_de_passe_hache' => 'password', 'role' => 'COLLABORATEUR_RESPONSABLE', 'id_collaborateur' => $traore->id_collaborateur]);
        CompteUtilisateur::create(['identifiant' => 'operateur', 'mot_de_passe_hache' => 'password', 'role' => 'OPERATEUR', 'matricule' => 'OP001']);

        // produits
        Produit::create(['reference_produit' => 'PRD-VEN-01', 'designation' => 'Ventilateur sur pied 40 cm', 'prix_vente_unitaire' => 18500, 'quantite_stock' => 120]);
        Produit::create(['reference_produit' => 'PRD-MIX-02', 'designation' => 'Mixeur 1,5 L', 'prix_vente_unitaire' => 22000, 'quantite_stock' => 75]);
        Produit::create(['reference_produit' => 'PRD-BOU-03', 'designation' => 'Bouilloire électrique', 'prix_vente_unitaire' => 9500, 'quantite_stock' => 210]);

        // lots de production
        $lot1 = LotProduction::create(['date_production' => now()->subDays(6), 'numero_ligne' => 101, 'reference_produit' => 'PRD-VEN-01']);
        $lot1->operateurs()->attach(['OP001', 'OP002', 'OP003']);
        $lot2 = LotProduction::create(['date_production' => now()->subDays(3), 'numero_ligne' => 102, 'reference_produit' => 'PRD-MIX-02']);
        $lot2->operateurs()->attach(['OP002', 'OP004']);
        $lot3 = LotProduction::create(['date_production' => now()->subDay(), 'numero_ligne' => 201, 'reference_produit' => 'PRD-BOU-03']);
        $lot3->operateurs()->attach(['OP005', 'OP006']);

        // incidents
        TypeIncident::create(['code_type' => 'PANNE', 'libelle' => 'Panne machine']);
        TypeIncident::create(['code_type' => 'QUAL', 'libelle' => 'Défaut qualité']);
        TypeIncident::create(['code_type' => 'APPRO', 'libelle' => "Rupture d'approvisionnement"]);
        TypeIncident::create(['code_type' => 'ELEC', 'libelle' => 'Coupure électrique']);

        IncidentProduction::create(['id_lot' => $lot1->id_lot, 'code_type' => 'PANNE', 'temps_arret_minutes' => 45]);
        IncidentProduction::create(['id_lot' => $lot2->id_lot, 'code_type' => 'ELEC', 'temps_arret_minutes' => 30]);
        IncidentProduction::create(['id_lot' => $lot3->id_lot, 'code_type' => 'QUAL', 'temps_arret_minutes' => 15]);

        // machines
        $machines = [];
        foreach ([['Presse hydraulique', 101], ['Visseuse automatique', 101], ['Banc de test moteur', 102], ['Thermoscelleuse', 201], ['Étiqueteuse', 202]] as [$lib, $ligne]) {
            $machines[] = Machine::create(['libelle' => $lib, 'numero_ligne' => $ligne]);
        }

        // pièces, fournisseurs, achats, nomenclature
        $pieces = [
            ['PC-ROUL-6204', 'Roulement à billes 6204', 2500, 40],
            ['PC-COUR-A42', 'Courroie trapézoïdale A42', 4200, 12],
            ['PC-JOINT-25', 'Joint torique 25 mm', 350, 3],
            ['PC-MOT-075', 'Moteur électrique 0,75 kW', 85000, 4],
            ['PC-ARBRE-20', 'Arbre de transmission 20 mm', 12500, 8],
            ['PC-PALIER-20', 'Palier complet 20 mm', 19800, 6],
        ];
        foreach ($pieces as [$ref, $lib, $prix, $stock]) {
            Piece::create(['reference_piece' => $ref, 'libelle' => $lib, 'prix_unitaire_ht' => $prix, 'quantite_stock' => $stock]);
        }

        Fournisseur::create(['code_fournisseur' => 'F-SOTRA', 'raison_sociale' => 'SOTRAMECA CI', 'adresse' => 'Zone industrielle de Yopougon, Abidjan', 'telephone' => '+225 27 23 45 67 89']);
        Fournisseur::create(['code_fournisseur' => 'F-INDUS', 'raison_sociale' => 'Industrie Pièces Afrique', 'adresse' => 'Boulevard de Vridi, Port-Bouët', 'telephone' => '+225 27 21 75 30 10']);
        Fournisseur::create(['code_fournisseur' => 'F-ELEC', 'raison_sociale' => 'ElecPro Distribution', 'adresse' => 'Rue du Commerce, Plateau', 'telephone' => '+225 07 08 12 34 56']);

        $assoc = [
            'PC-ROUL-6204' => ['F-SOTRA', 'F-INDUS'], 'PC-COUR-A42' => ['F-SOTRA'], 'PC-JOINT-25' => ['F-INDUS'],
            'PC-MOT-075' => ['F-ELEC'], 'PC-ARBRE-20' => ['F-SOTRA'], 'PC-PALIER-20' => ['F-INDUS', 'F-SOTRA'],
        ];
        foreach ($assoc as $ref => $fournisseurs) {
            Piece::find($ref)->fournisseurs()->attach($fournisseurs);
        }

        foreach ([
            ['PC-ROUL-6204', 'F-SOTRA', 120, 2300], ['PC-ROUL-6204', 'F-INDUS', 60, 2450], ['PC-ROUL-6204', 'F-SOTRA', 10, 2500],
            ['PC-MOT-075', 'F-ELEC', 90, 82000], ['PC-MOT-075', 'F-ELEC', 20, 85000], ['PC-COUR-A42', 'F-SOTRA', 45, 4200],
        ] as [$ref, $f, $jours, $prix]) {
            AchatPiece::create(['reference_piece' => $ref, 'code_fournisseur' => $f, 'date_achat' => now()->subDays($jours), 'prix_achat_unitaire' => $prix]);
        }

        // palier = 1 arbre + 2 roulements + 2 joints
        Piece::find('PC-PALIER-20')->composants()->attach([
            'PC-ARBRE-20'  => ['quantite_composant' => 1],
            'PC-ROUL-6204' => ['quantite_composant' => 2],
            'PC-JOINT-25'  => ['quantite_composant' => 2],
        ]);

        // maintenance
        $maint = Maintenance::create(['id_machine' => $machines[0]->id_machine, 'debut' => now()->subDays(2)->setTime(8, 30), 'duree_minutes' => 90]);
        $int1 = Intervention::create(['id_maintenance' => $maint->id_maintenance, 'matricule' => 'OP001']);
        Intervention::create(['id_maintenance' => $maint->id_maintenance, 'matricule' => 'OP004']);
        ConsommationPiece::create(['id_intervention' => $int1->id_intervention, 'reference_piece' => 'PC-ROUL-6204', 'quantite_consommee' => 2]);

        $maint2 = Maintenance::create(['id_machine' => $machines[3]->id_machine, 'debut' => now()->setTime(10, 0)]);
        Intervention::create(['id_maintenance' => $maint2->id_maintenance, 'matricule' => 'OP005']);
    }
}
