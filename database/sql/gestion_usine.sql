-- Smile : schema PostgreSQL de la base gestion_usine
-- Projet Agile TWIN3 2026 - ESATIC
-- (meme structure que les migrations Laravel, d'apres notre diagramme de classes)

-- CollaborateurResponsable (responsables d'ateliers et d'équipes)
CREATE TABLE collaborateurs_responsables (
    id_collaborateur  SERIAL PRIMARY KEY,
    nom               VARCHAR(100) NOT NULL,
    prenom            VARCHAR(100) NOT NULL,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL
);

-- Atelier : 1 seul responsable (Dirige 1 - 0..*)
CREATE TABLE ateliers (
    numero_atelier    INTEGER PRIMARY KEY,
    libelle           VARCHAR(150) NOT NULL,
    id_collaborateur  INTEGER NOT NULL REFERENCES collaborateurs_responsables(id_collaborateur) ON DELETE RESTRICT,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL
);

-- LigneProduction (ligne de fabrication) : Atelier Comporte 1 - 2..*
CREATE TABLE lignes_production (
    numero_ligne                INTEGER PRIMARY KEY,
    nb_operateurs_necessaires   INTEGER NOT NULL CHECK (nb_operateurs_necessaires > 0),
    numero_atelier              INTEGER NOT NULL REFERENCES ateliers(numero_atelier) ON DELETE RESTRICT,
    created_at                  TIMESTAMP NULL,
    updated_at                  TIMESTAMP NULL
);

-- Produit
CREATE TABLE produits (
    reference_produit     VARCHAR(50) PRIMARY KEY,
    designation           VARCHAR(150) NOT NULL,
    prix_vente_unitaire   NUMERIC(12,2) NOT NULL CHECK (prix_vente_unitaire >= 0),
    quantite_stock        INTEGER NOT NULL DEFAULT 0 CHECK (quantite_stock >= 0),
    created_at            TIMESTAMP NULL,
    updated_at            TIMESTAMP NULL
);

-- Equipe : 1 seul collaborateur responsable (Encadre 1 - 0..*)
CREATE TABLE equipes (
    numero_equipe     INTEGER PRIMARY KEY,
    libelle           VARCHAR(150) NOT NULL,
    id_collaborateur  INTEGER NOT NULL REFERENCES collaborateurs_responsables(id_collaborateur) ON DELETE RESTRICT,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL
);

-- Operateur (= ouvrier) : appartient à exactement une équipe (Regroupe 1 - 0..*)
CREATE TABLE operateurs (
    matricule       VARCHAR(30) PRIMARY KEY,
    nom             VARCHAR(100) NOT NULL,
    prenom          VARCHAR(100) NOT NULL,
    date_entree     DATE NOT NULL,
    numero_equipe   INTEGER NOT NULL REFERENCES equipes(numero_equipe) ON DELETE RESTRICT,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL
);

-- CompteUtilisateur (authentification) - profils opérateur / responsable 0..1
CREATE TABLE comptes_utilisateurs (
    id_compte           SERIAL PRIMARY KEY,
    identifiant         VARCHAR(60) NOT NULL UNIQUE,
    mot_de_passe_hache  VARCHAR(255) NOT NULL,
    role                VARCHAR(30) NOT NULL CHECK (role IN ('ADMINISTRATEUR','RESPONSABLE_ATELIER','COLLABORATEUR_RESPONSABLE','OPERATEUR')),
    actif               BOOLEAN NOT NULL DEFAULT TRUE,
    matricule           VARCHAR(30) NULL UNIQUE REFERENCES operateurs(matricule) ON DELETE SET NULL,
    id_collaborateur    INTEGER NULL UNIQUE REFERENCES collaborateurs_responsables(id_collaborateur) ON DELETE SET NULL,
    remember_token      VARCHAR(100) NULL,
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL
);

-- LotProduction : 1 ligne, 1 produit
CREATE TABLE lots_production (
    id_lot              SERIAL PRIMARY KEY,
    date_production     DATE NOT NULL,
    numero_ligne        INTEGER NOT NULL REFERENCES lignes_production(numero_ligne) ON DELETE RESTRICT,
    reference_produit   VARCHAR(50) NOT NULL REFERENCES produits(reference_produit) ON DELETE RESTRICT,
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL
);

-- Operateur Oeuvre sur LotProduction (1..* - 0..*)
CREATE TABLE lot_operateur (
    id_lot      INTEGER NOT NULL REFERENCES lots_production(id_lot) ON DELETE CASCADE,
    matricule   VARCHAR(30) NOT NULL REFERENCES operateurs(matricule) ON DELETE RESTRICT,
    PRIMARY KEY (id_lot, matricule)
);

-- TypeIncident
CREATE TABLE types_incident (
    code_type   VARCHAR(20) PRIMARY KEY,
    libelle     VARCHAR(150) NOT NULL,
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL
);

-- IncidentProduction : concerne exactement 1 lot et 1 type
CREATE TABLE incidents_production (
    numero_incident       SERIAL PRIMARY KEY,
    temps_arret_minutes   INTEGER NOT NULL DEFAULT 0 CHECK (temps_arret_minutes >= 0),
    id_lot                INTEGER NOT NULL REFERENCES lots_production(id_lot) ON DELETE RESTRICT,
    code_type             VARCHAR(20) NOT NULL REFERENCES types_incident(code_type) ON DELETE RESTRICT,
    created_at            TIMESTAMP NULL,
    updated_at            TIMESTAMP NULL
);

-- Machine : appartient à une seule ligne (Est constituée de 1 - 1..*)
-- (libelle ajouté pour l'affichage ; le diagramme ne donne que idMachine)
CREATE TABLE machines (
    id_machine      SERIAL PRIMARY KEY,
    libelle         VARCHAR(150) NULL,
    numero_ligne    INTEGER NOT NULL REFERENCES lignes_production(numero_ligne) ON DELETE RESTRICT,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL
);

-- Maintenance : porte sur 1 machine
CREATE TABLE maintenances (
    id_maintenance  SERIAL PRIMARY KEY,
    debut           TIMESTAMP NOT NULL,
    duree_minutes   INTEGER NULL CHECK (duree_minutes >= 0),
    id_machine      INTEGER NOT NULL REFERENCES machines(id_machine) ON DELETE RESTRICT,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL
);

-- Intervention : 1 par couple (maintenance, opérateur)
CREATE TABLE interventions (
    id_intervention   SERIAL PRIMARY KEY,
    id_maintenance    INTEGER NOT NULL REFERENCES maintenances(id_maintenance) ON DELETE CASCADE,
    matricule         VARCHAR(30) NOT NULL REFERENCES operateurs(matricule) ON DELETE RESTRICT,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL,
    UNIQUE (id_maintenance, matricule)
);

-- Piece
CREATE TABLE pieces (
    reference_piece   VARCHAR(50) PRIMARY KEY,
    libelle           VARCHAR(150) NOT NULL,
    prix_unitaire_ht  NUMERIC(12,2) NOT NULL CHECK (prix_unitaire_ht >= 0),
    quantite_stock    INTEGER NOT NULL DEFAULT 0 CHECK (quantite_stock >= 0),
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL
);

-- ConsommationPiece : appartient à une intervention, désigne une pièce
CREATE TABLE consommations_pieces (
    id_consommation     SERIAL PRIMARY KEY,
    id_intervention     INTEGER NOT NULL REFERENCES interventions(id_intervention) ON DELETE CASCADE,
    reference_piece     VARCHAR(50) NOT NULL REFERENCES pieces(reference_piece) ON DELETE RESTRICT,
    quantite_consommee  INTEGER NOT NULL CHECK (quantite_consommee > 0),
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL
);

-- Fournisseur
CREATE TABLE fournisseurs (
    code_fournisseur  VARCHAR(30) PRIMARY KEY,
    raison_sociale    VARCHAR(150) NOT NULL,
    adresse           VARCHAR(255) NOT NULL,
    telephone         VARCHAR(30) NOT NULL,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL
);

-- Piece Est proposée par Fournisseur (0..* - 1..*)
CREATE TABLE piece_fournisseur (
    reference_piece   VARCHAR(50) NOT NULL REFERENCES pieces(reference_piece) ON DELETE CASCADE,
    code_fournisseur  VARCHAR(30) NOT NULL REFERENCES fournisseurs(code_fournisseur) ON DELETE RESTRICT,
    PRIMARY KEY (reference_piece, code_fournisseur)
);

-- AchatPiece : historique des prix / dates d'achat (plusieurs par couple pièce-fournisseur)
CREATE TABLE achats_pieces (
    id_achat              SERIAL PRIMARY KEY,
    reference_piece       VARCHAR(50) NOT NULL REFERENCES pieces(reference_piece) ON DELETE RESTRICT,
    code_fournisseur      VARCHAR(30) NOT NULL REFERENCES fournisseurs(code_fournisseur) ON DELETE RESTRICT,
    date_achat            DATE NOT NULL,
    prix_achat_unitaire   NUMERIC(12,2) NOT NULL CHECK (prix_achat_unitaire >= 0),
    created_at            TIMESTAMP NULL,
    updated_at            TIMESTAMP NULL
);

-- CompositionPiece : nomenclature (pièce composée / pièce composant)
CREATE TABLE compositions_pieces (
    piece_composee      VARCHAR(50) NOT NULL REFERENCES pieces(reference_piece) ON DELETE CASCADE,
    piece_composant     VARCHAR(50) NOT NULL REFERENCES pieces(reference_piece) ON DELETE RESTRICT,
    quantite_composant  INTEGER NOT NULL CHECK (quantite_composant > 0),
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,
    PRIMARY KEY (piece_composee, piece_composant),
    CHECK (piece_composee <> piece_composant)
);

-- Absence de cycle dans la nomenclature : vérifiée par l'application
-- (requête récursive WITH RECURSIVE dans App\Models\Piece::creeraitUnCycle).
