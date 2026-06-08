# Systeme de Gestion des Documents et Archivage Numerique

Application Laravel pour centraliser, organiser et securiser les documents d une entreprise.

## Fonctionnalites

- Connexion par email et mot de passe
- Dashboard avec nombre total des documents, categories et utilisateurs
- Gestion des documents avec upload, modification, suppression et telechargement
- Gestion des categories: Contrats, Factures, Rapports, Courriers
- Recherche par nom, categorie et date
- Gestion des utilisateurs par admin avec roles Admin / Employe

## Installation

```bash
cd archivage-laravel
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Compte admin:

- Email: `admin@example.com`
- Mot de passe: `admin123`

## MySQL

Dans `.env`, remplace la configuration SQLite par:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_documents
DB_USERNAME=root
DB_PASSWORD=
```

Puis lance:

```bash
php artisan migrate:fresh --seed
```

