<?php
// Routes utilisateurs : action => [page de la vue, méthode du contrôleur]
return [
    // FrontOffice
    'home'        => ['view/FrontOffice/index.php',       'aucune (page statique)'],
    'register'    => ['view/FrontOffice/register.php',    'UserController::register'],
    // BackOffice
    'admin_users' => ['view/BackOffice/admin_users.php', 'UserController::adminUsers'],
    // 'login'    => ['view/FrontOffice/login.php',   'UserController::login'],   // Partie 3
    // 'profile'  => ['view/FrontOffice/profile.php', 'UserController::profile'], // Partie 4
];
