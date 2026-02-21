# Keyce – Gestion des cours

Application de gestion des cours pour **Keyce** (École Supérieure Française d'Informatique & Intelligence Artificielle), développée en **PHP natif** avec SQLite.

## Prérequis

- PHP 7.4+ (avec extensions `pdo_sqlite`, `json`, `mbstring`)
- Serveur web (Apache, Nginx) ou serveur PHP intégré

## Installation

1. Cloner ou copier le dossier `keyce-gestion-cours` dans un répertoire accessible par le serveur web.
2. S’assurer que le dossier `data/` est créé et inscriptible (il contiendra la base SQLite).
3. Lancer le serveur PHP intégré (optionnel) :
   ```bash
   cd keyce-gestion-cours
   php -S localhost:8080
   ```
4. Ouvrir dans le navigateur : `http://localhost:8080` (ou l’URL de votre serveur).

## Connexion par défaut

- **Email :** `admin@keyce-it.fr`
- **Mot de passe :** `admin123`

## Fonctionnalités

- **Authentification** : connexion / déconnexion
- **Tableau de bord** : statistiques (nombre de cours, formateurs) et derniers cours
- **Cours** : liste, ajout, modification, suppression (code, intitulé, nombre d’heures, formateur, description)
- **Formateurs** : liste, ajout, modification, suppression (nom, email, téléphone)

## Structure du projet

```
keyce-gestion-cours/
├── config.php           # Configuration et constantes
├── index.php            # Point d’entrée et routeur
├── includes/
│   ├── auth.php        # Authentification
│   ├── db.php          # Connexion PDO et schéma SQLite
│   ├── header.php      # En-tête commun
│   └── footer.php      # Pied de page
├── pages/
│   ├── login.php
│   ├── dashboard.php
│   ├── cours.php, cours-edit.php, cours-delete.php
│   └── formateurs.php, formateur-edit.php, formateur-delete.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── data/                # Base SQLite (créée automatiquement)
└── README.md
```

## Base de données

SQLite (`data/keyce.db`) avec les tables :

- `utilisateurs` : comptes de connexion
- `formateurs` : formateurs (nom, email, téléphone)
- `cours` : cours (code, intitulé, formateur_id, nombre_heures, description)

## Licence

Projet pédagogique Keyce.
