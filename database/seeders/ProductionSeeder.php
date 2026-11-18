<?php

namespace Database\Seeders;

use App\Models\CompteUtilisateur;
use App\Models\TypeIncident;
use Illuminate\Database\Seeder;
use RuntimeException;

// demarrage en entreprise : pas de donnees de test, juste le compte admin
// et les types d'incident de base.
// php artisan db:seed --class=ProductionSeeder
class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $identifiant = env('ADMIN_IDENTIFIANT', 'admin');
        $motDePasse = env('ADMIN_MOT_DE_PASSE');

        if (! $motDePasse || strlen($motDePasse) < 8) {
            throw new RuntimeException('Renseignez ADMIN_MOT_DE_PASSE (8 caractères minimum) dans le fichier .env avant de lancer ce seeder.');
        }

        CompteUtilisateur::updateOrCreate(
            ['identifiant' => $identifiant],
            ['mot_de_passe_hache' => $motDePasse, 'role' => 'ADMINISTRATEUR', 'actif' => true],
        );

        foreach ([
            'PANNE' => 'Panne machine',
            'QUAL'  => 'Défaut qualité',
            'APPRO' => "Rupture d'approvisionnement",
            'ELEC'  => 'Coupure électrique',
            'SECU'  => 'Incident de sécurité',
        ] as $code => $libelle) {
            TypeIncident::firstOrCreate(['code_type' => $code], ['libelle' => $libelle]);
        }

        $this->command?->info("Compte administrateur $identifiant prêt. Pensez à retirer ADMIN_MOT_DE_PASSE du .env.");
    }
}
