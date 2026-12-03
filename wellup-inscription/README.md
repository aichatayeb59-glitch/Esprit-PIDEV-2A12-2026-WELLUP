# WELLUP - Partie 2 : Inscription (Create)

Module d'inscription des utilisateurs du projet WELLUP (santé et bien-être), en PHP (architecture MVC), HTML, CSS et JavaScript.

## Structure

```
wellup-inscription/
├── README.md
├── users.sql                      Création de la base et de la table users
├── controller/
│   ├── UserController.php         Actions : register, adminUsers, csrfToken
│   └── user_routes.php            Routes utilisateurs
├── models/
│   ├── UserModel.php              register, validateIdentity, existsByEmailOrUsername, insertUser, getAllUsers
│   └── database.php               Connexion PDO (à adapter)
├── view/
│   ├── FrontOffice/
│   │   ├── index.php              Page d'accueil
│   │   ├── register.php           Formulaire d'inscription
│   │   ├── layout.php             En-tête (logo, menu) et pied de page
│   │   └── register.html          Maquette statique
│   └── BackOffice/
│       ├── admin_users.php        Liste des utilisateurs inscrits (rôle admin)
│       ├── layout_admin.php       Barre supérieure admin
│       └── users.html             Maquette statique
├── css/
│   ├── wellup.css                 Style FrontOffice
│   └── wellup-admin.css           Style BackOffice
└── js/
    ├── register.js                Validation du formulaire, force du mot de passe
    └── admin.js                   Recherche et tri du tableau des utilisateurs
```

## Installation (XAMPP / WAMP)

1. Copier le dossier `wellup-inscription` dans `htdocs` (XAMPP) ou `www` (WAMP).
2. Démarrer Apache et MySQL.
3. Importer `users.sql` dans phpMyAdmin.
4. Adapter les identifiants MySQL dans `models/database.php` (par défaut : `root`, mot de passe vide, base `wellup`).

## Utilisation

- Accueil : `http://localhost/wellup-inscription/view/FrontOffice/index.php`
- Inscription : `http://localhost/wellup-inscription/view/FrontOffice/register.php`
- BackOffice : `http://localhost/wellup-inscription/view/BackOffice/admin_users.php`
  (nécessite `$_SESSION['role'] = 'admin'`, fourni par la partie 3 ; en attendant, passer un compte en `admin` dans la table `users`)

## Règles de validation

- Nom et prénom : 2 à 60 lettres.
- Nom d'utilisateur : 3 à 30 caractères (lettres, chiffres, `_`, `.`).
- E-mail : format valide, unique.
- Mot de passe : 8 caractères minimum, une majuscule, une minuscule, un chiffre ; stocké haché avec `password_hash`.
- Le contrôle est fait côté client (`register.js`) puis côté serveur (`UserModel::validateIdentity`).

## Sécurité

- Requêtes préparées PDO (protection contre l'injection SQL).
- Échappement HTML des sorties (`e()`).
- Jeton CSRF minimal dans le formulaire (sera remplacé par `getCsrfToken()` / `verifyCsrfToken()` en partie 6).

## Suite du projet

- Partie 3 : connexion, déconnexion, sessions (`login.php`).
- Partie 4 : profil et gestion du compte.
- Partie 5 : tableau de bord admin et rôles.
- Partie 6 : sécurité (CSRF, XSS) et documentation.


## Pages HTML statiques

Les fichiers `.html` servent de maquettes consultables directement dans un navigateur :
- `view/FrontOffice/index.html` : accueil ;
- `view/FrontOffice/register.html` : formulaire d'inscription (envoi vers `register.php`) ;
- `view/FrontOffice/login.html` : maquette de connexion uniquement ; le traitement PHP de connexion n'est pas encore développé ;
- `view/BackOffice/users.html` : tableau d'exemple avec recherche et tri.

Pour enregistrer réellement un utilisateur et consulter les données de la base, utilisez les pages `.php` avec Apache, PHP et MySQL. La page `login.html` est une maquette et ne permet pas encore une authentification.
