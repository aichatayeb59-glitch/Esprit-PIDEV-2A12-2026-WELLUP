<?php
require_once __DIR__ . '/account.php';
require_once __DIR__ . '/../models/ActiviteModel.php';

$activiteModel = new ActiviteModel($pdo);
$actFlashMessage = '';
$actFlashType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add_activite') {
        $type       = trim($_POST['type_activite'] ?? '');
        $duree      = (int)($_POST['duree_minutes'] ?? 0);
        $intensite  = $_POST['intensite'] ?? 'Modérée';
        $calories   = (int)($_POST['calories'] ?? 0);
        $dateSeance = trim($_POST['date_seance'] ?? date('Y-m-d'));
        $notes      = trim($_POST['notes'] ?? '');

        if ($type === '' || $duree <= 0 || !in_array($intensite, ['Faible', 'Modérée', 'Élevée'], true)) {
            $actFlashMessage = "Veuillez renseigner un type d'activité et une durée valide (> 0 min).";
            $actFlashType = "error";
        } else {
            if ($calories <= 0) {
                $mult = $intensite === 'Élevée' ? 9 : ($intensite === 'Modérée' ? 6 : 4);
                $calories = $duree * $mult;
            }
            if ($activiteModel->create((int)$currentUser['id'], $type, $duree, $intensite, $calories, $dateSeance, $notes)) {
                $actFlashMessage = "Activité enregistrée avec succès.";
                $actFlashType = "success";
            } else {
                $actFlashMessage = "Impossible d'enregistrer l'activité.";
                $actFlashType = "error";
            }
        }
    }

    if ($_POST['action'] === 'delete_activite') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0 && $activiteModel->delete($id, (int)$currentUser['id'])) {
            $actFlashMessage = "Séance supprimée.";
            $actFlashType = "success";
        }
    }
}

$activites = $activiteModel->getByUser((int)$currentUser['id']);
$stats = $activiteModel->getStatsByUser((int)$currentUser['id']);
