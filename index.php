<?php
// Module 4 : Bien-être mental (Anas), en MVC. Page = ?page=humeurs | journaux | historique | bilan | admin
// Modèles : app/Models/Mental, contrôleur : app/Controllers/MentalController.php, vues : app/Views/mental
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict']);
require_once __DIR__ . '/app/Controllers/MentalController.php';
try {
    (new MentalController())->executer();
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    echo 'Base de données inaccessible : démarrez MySQL dans XAMPP et importez database.sql.';
}
