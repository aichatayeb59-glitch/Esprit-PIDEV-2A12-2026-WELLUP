# WELLUP — Plateforme Unifiée (Comptes, Activités Physiques & Conseils Bien-être)

## Architecture du projet `projet_wellup_corrige/`
```text
projet_wellup_corrige/
├── config.php
├── config/
│   ├── config.php
│   └── database.php
├── controllers/
│   ├── account.php
│   ├── ActiviteController.php
│   └── ConseilController.php
├── models/
│   ├── UserModel.php
│   ├── ActiviteModel.php
│   └── Conseil.php
├── sql/
│   └── wellup.sql
├── assets/
│   ├── css/
│   │   └── wellup.css
│   └── js/
│       └── main.js
├── view/
│   ├── FrontOffice/
│   │   ├── index.php / index.html
│   │   ├── layout.php
│   │   ├── user_space.php / user_space.html
│   │   ├── activites.php / activites.html
│   │   ├── conseils.php / conseils.html
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── logout.php
│   │   ├── profile.php / profile.html
│   │   ├── edit_profile.php / edit_profile.html
│   │   └── change_password.php / change_password.html
│   └── BackOffice/
│       ├── user_accounts.php / user_accounts.html
│       ├── ajouter_conseil.php / ajouter_conseil.html
│       └── modifier_conseil.php / modifier_conseil.html
└── README.md
```

## Installation
1. Importer `sql/wellup.sql` dans phpMyAdmin ou MySQL (crée les tables `users`, `activites` et `conseils`).
2. Vérifier les paramètres MySQL dans `config/config.php`.
3. Déployer le dossier `projet_wellup_corrige` dans `htdocs` (XAMPP) ou `www` (WampServer).
