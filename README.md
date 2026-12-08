# NovaCV

NovaCV est une plateforme web de gestion de CV développée dans le cadre d'un projet de fin d'études. Elle permet aux utilisateurs de créer, modifier, organiser et exporter leurs CV. Elle propose également des fonctionnalités spécifiques pour les administrateurs.

## Fonctionnalités

- Inscription, connexion, réinitialisation du mot de passe et gestion du profil.
- Création, modification, consultation et suppression des CV.
- Gestion des formations, expériences professionnelles, compétences, langues et centres d'intérêt.
- Exportation des CV au format PDF.
- Importation et exportation des données des CV au format XML.
- Séparation des accès entre utilisateurs et administrateurs.
- Tableau de bord administrateur et historique des activités liées aux CV.
- Interface disponible en français et en anglais.
- API protégée par Laravel Sanctum pour les utilisateurs authentifiés.

## Technologies utilisées

- **Backend :** Laravel 9, PHP
- **Frontend :** Blade, Bootstrap, HTML, CSS
- **Base de données :** MySQL
- **Gestion des ressources frontend :** Vite
- **Authentification API :** Laravel Sanctum
- **Génération PDF :** DomPDF

## Prérequis

Avant l'installation, assurez-vous de disposer des éléments suivants :

- PHP (version `^8.0.2`) et les extensions nécessaires à Laravel, DomPDF et MySQL.
- Composer
- Node.js et npm
- MySQL

**Important :** Les migrations de la base de données utilisent des procédures stockées et des déclencheurs MySQL. SQLite ne peut pas remplacer directement ces fonctionnalités.

## Installation locale

### 1. Installer les dépendances PHP

```bash
composer install
```

### 2. Créer le fichier d'environnement

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

### 3. Configurer la base de données

Modifiez le fichier `.env` pour configurer :

- Les paramètres de connexion à la base de données MySQL.
- Les paramètres de messagerie de l'application.

Ne placez jamais de données sensibles dans le système de contrôle de version.

### 4. Créer une base de données

Créez une nouvelle base de données MySQL vide pour cette installation.

N'utilisez pas une base de données contenant des données que vous souhaitez conserver.

### 5. Générer la clé de l'application

```bash
php artisan key:generate
```

### 6. Installer les dépendances frontend

```bash
npm install
```

Puis compiler les ressources :

```bash
npm run build
```

### 7. Exécuter les migrations

Uniquement sur une nouvelle base de données vide, après vérification des migrations :

```bash
php artisan migrate
```

Créer ensuite le lien de stockage public :

```bash
php artisan storage:link
```

### 8. Démarrer le serveur

```bash
php artisan serve
```

Créez un compte utilisateur standard directement depuis l'application.

L'accès administrateur doit être géré par un processus contrôlé. N'utilisez jamais de mot de passe partagé ou codé en dur.

## Sécurité de la base de données et des tests

- N'exécutez jamais de migrations ou de seeders sur une base de données contenant des données importantes sans avoir préalablement examiné les scripts et effectué une sauvegarde.
- Examinez attentivement `database/seeders/DatabaseSeeder.php` avant toute utilisation. Ce seeder crée un compte administrateur et des données de démonstration. Il ne doit pas être exécuté sur une base de données réelle ou partagée.
- Le compte administrateur créé par ce seeder reçoit un mot de passe aléatoire affiché une seule fois dans la sortie du programme.
- Si une ancienne version du seeder a déjà été utilisée, modifiez ou supprimez l'ancien compte `admin@test.com` avant le déploiement.
- Pour ajouter des données fictives à l'environnement de développement local, utilisez :

```bash
php artisan db:seed --class="Database\\Seeders\\DemoDataSeeder"
```

Ce seeder est limité à la base locale `gestion_cv`, sur `127.0.0.1:3307`. Il ajoute huit profils utilisateurs fictifs et jusqu'à seize CV avec leurs sections. Il peut être exécuté plusieurs fois sans créer de doublons et ne crée aucun compte administrateur.

### Configuration des tests

PHPUnit est configuré pour utiliser une base de données MySQL distincte :

- **Base de données :** `gestion_cv_test`
- **Hôte :** `127.0.0.1`
- **Port :** `3307`
- **Utilisateur :** `gestion_cv_test_user`

Avant d'exécuter PHPUnit :

1. Créez la base de données de test.
2. Créez un compte MySQL disposant uniquement des privilèges nécessaires sur cette base.
3. Copiez `.env.testing.example` vers `.env.testing`.
4. Configurez les identifiants de la base de test dans `.env.testing`.
5. Générez une clé de test unique :

```bash
php artisan key:generate --env=testing
```

6. Exécutez les tests :

```bash
phpunit
```

**Attention :**

- Ne copiez jamais les identifiants de production dans `.env.testing`.
- Ne configurez jamais PHPUnit pour utiliser la base de données de production `gestion_cv`.
- Le démarrage des tests est bloqué si la configuration de la base de données de test isolée n'est pas respectée.
- Plusieurs tests utilisent `RefreshDatabase` et peuvent réinitialiser les tables de la base de données de test.
- Le fichier `.env.testing` est exclu de Git.

## Accès à l'API

L'accès à l'API nécessite un jeton Sanctum valide.

- Les utilisateurs peuvent consulter leurs propres CV.
- Les administrateurs peuvent consulter l'ensemble des CV.
- Les outils d'importation et d'exportation XML sont réservés aux administrateurs.
- Les exportations XML sont transmises directement à l'administrateur et ne sont pas conservées sous forme de fichiers sur le serveur.

Ne publiez jamais de données personnelles contenues dans les CV.

## Structure du projet

| Dossier | Description |
|---|---|
| `app/Http/Controllers` | Gestion des requêtes et traitement des fonctionnalités |
| `app/Models` | Modèles des utilisateurs, CV et sections |
| `database/migrations` | Schémas, procédures stockées et déclencheurs MySQL |
| `resources/views` | Pages Blade et mises en page PDF |
| `routes` | Routes web et API |
| `tests` | Tests unitaires et fonctionnels PHPUnit |

---

**NovaCV — Plateforme de gestion de CV**