# Smile

Logiciel web de gestion d'une usine, réalisé pour le projet Agile des logiciels (TWIN3, ESATIC 2026).

Technos : HTML, CSS, JavaScript, PHP (Laravel 12) et PostgreSQL.

## Ce que fait l'application

- gestion des ateliers et des lignes de fabrication
- gestion des produits et des lots de production
- gestion des opérateurs (ouvriers) et des équipes
- déclaration et suivi des incidents (types, temps d'arrêt, historique)
- machines et maintenances (durée, opérateurs, pièces consommées)
- pièces : stock, nomenclature, prix d'achat
- fournisseurs et historique des achats
- connexion, inscription (validée par l'admin), profil et changement de mot de passe
- exports Excel (CSV) et impression des fiches

Chaque acteur de nos diagrammes de cas d'utilisation a un rôle : Administrateur, Responsable des ateliers, Collaborateur responsable et Opérateur. Le menu change selon le rôle, et l'administrateur a accès à tout.

## Installation

Il faut PHP 8.2 ou plus, Composer et PostgreSQL.

Dans `php.ini`, activer les lignes `extension=pdo_pgsql` et `extension=pgsql` (enlever le `;` devant).

1. Créer une base PostgreSQL nommée `gestion_usine` (avec pgAdmin par exemple).
2. Dans le dossier du projet :

```
composer install
copy .env.example .env
php artisan key:generate
```

3. Ouvrir `.env` et mettre le mot de passe PostgreSQL dans `DB_PASSWORD`.
4. Créer les tables avec des données de test :

```
php artisan migrate --seed
```

5. Lancer :

```
php artisan serve
```

Puis aller sur http://localhost:8000 : l'écran Smile s'affiche, puis la page de connexion.

## Comptes de test

Mot de passe pour tous : `password`

- `admin` : administrateur
- `resp.atelier` : responsable des ateliers
- `collab` : collaborateur responsable
- `operateur` : opérateur

Un nouvel utilisateur peut aussi s'inscrire depuis la page de connexion. Son compte reste en attente jusqu'à ce que l'admin l'active (menu Comptes utilisateurs).

## Organisation du code

```
app/Http/Controllers   un contrôleur par module
app/Http/Middleware    VerifierRole : contrôle des rôles
app/Models             les classes du diagramme de classes
database/migrations    création des tables
database/seeders       données de test
database/sql           le schéma SQL complet (pour le rapport)
resources/views        les pages (Blade)
public/css, public/js  le style et le JavaScript
routes/web.php         les routes et les droits d'accès
```

## Remarques

- Les scénarios alternatifs de nos descriptions textuelles sont gérés : erreur de connexion (A1), champs invalides (A2), élément introuvable (A3), suppression impossible quand l'élément est encore utilisé (A4), confirmation avant suppression (A5), opérateur déjà dans l'équipe (A6).
- Consommer une pièce diminue le stock. Si le stock ne suffit pas, l'opération est refusée.
- On ne peut pas créer de boucle dans la nomenclature (une pièce qui se contient elle-même).
- On a ajouté un champ `libelle` aux machines pour pouvoir les reconnaître dans les listes.

## Mise en production (serveur de l'entreprise)

Sur le serveur (Linux avec Apache ou Nginx, PHP 8.2+, PostgreSQL) :

1. Créer un utilisateur et une base PostgreSQL dédiés :

```
CREATE USER smile WITH PASSWORD 'un_mot_de_passe_solide';
CREATE DATABASE gestion_usine OWNER smile;
```

2. Copier le projet, puis :

```
composer install --no-dev --optimize-autoloader
cp .env.production.example .env
php artisan key:generate
```

3. Compléter `.env` : `APP_URL`, `DB_PASSWORD` et `ADMIN_MOT_DE_PASSE` (mot de passe du premier admin).
4. Créer les tables et le compte admin, **sans les données de test** :

```
php artisan migrate --force
php artisan db:seed --class=ProductionSeeder --force
```

   Ensuite, vider la ligne `ADMIN_MOT_DE_PASSE` du `.env`.
5. Optimiser :

```
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

6. Droits d'écriture pour le serveur web : `chown -R www-data:www-data storage bootstrap/cache`
7. Le site doit pointer sur le dossier `public/` (DocumentRoot Apache ou `root` Nginx), de préférence en HTTPS.

Après chaque mise à jour du code : `php artisan migrate --force` puis relancer les trois commandes de l'étape 5.

Sauvegarde conseillée chaque nuit : `pg_dump -U smile gestion_usine > sauvegarde_$(date +%F).sql`

Ce qui est déjà prévu pour la production :
- pages d'erreur Smile (403, 404, 419, 429, 500, 503) au lieu des pages techniques
- session expirée : l'utilisateur revient sur son formulaire sans perdre sa saisie
- limitation des tentatives de connexion et d'inscription
- mots de passe chiffrés, 8 caractères minimum avec lettres et chiffres
- comptes créés par inscription bloqués tant que l'admin ne les a pas activés
- en-têtes de sécurité HTTP
- exports CSV (incidents, stock, achats) lisibles dans Excel

## En cas de problème

- `could not find driver` : `pdo_pgsql` n'est pas activé dans `php.ini`
- `password authentication failed` : mauvais mot de passe dans `.env`
- `database "gestion_usine" does not exist` : la base n'est pas créée
- erreur 500 : voir `storage/logs/laravel.log`
