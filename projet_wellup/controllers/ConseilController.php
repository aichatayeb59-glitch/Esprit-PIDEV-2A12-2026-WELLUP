<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Conseil.php';

$conseilModel = new Conseil($pdo);
$flashMessage = '';
$flashType = '';
$formErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'create_conseil') {
        $titre     = $_POST['titre'] ?? '';
        $categorie = $_POST['categorie'] ?? '';
        $contenu   = $_POST['contenu'] ?? '';
        $formErrors = Conseil::validate($titre, $categorie, $contenu);

        if (empty($formErrors)) {
            if ($conseilModel->create($titre, $categorie, $contenu)) {
                $flashMessage = 'Conseil ajouté avec succès.';
                $flashType = 'success';
            } else {
                $flashMessage = 'Erreur lors de l\'ajout du conseil.';
                $flashType = 'error';
            }
        }
    }

    if ($action === 'update_conseil') {
        $id        = (int)($_POST['id'] ?? 0);
        $titre     = $_POST['titre'] ?? '';
        $categorie = $_POST['categorie'] ?? '';
        $contenu   = $_POST['contenu'] ?? '';
        $formErrors = Conseil::validate($titre, $categorie, $contenu);

        if ($id > 0 && empty($formErrors)) {
            if ($conseilModel->update($id, $titre, $categorie, $contenu)) {
                $flashMessage = 'Conseil mis à jour avec succès.';
                $flashType = 'success';
            } else {
                $flashMessage = 'Erreur lors de la modification du conseil.';
                $flashType = 'error';
            }
        }
    }

    if ($action === 'delete_conseil') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0 && $conseilModel->delete($id)) {
            $flashMessage = 'Conseil supprimé.';
            $flashType = 'success';
        }
    }
}
