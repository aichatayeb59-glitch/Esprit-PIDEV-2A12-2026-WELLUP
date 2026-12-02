<?php
/** En-tête du Back Office (espace administrateur) : barre latérale. */
$e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$action = $_GET['action'] ?? 'admin';
$inConseils = in_array($action, ['admin', 'ajouter', 'modifier'], true);
$inAstuces  = in_array($action, ['astuces', 'ajouter_astuce', 'modifier_astuce'], true);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($title ?? 'Administration') ?> — WELLUP Back Office</title>
    <link rel="stylesheet" href="assets/css/conseils.css">
</head>
<body class="bo">
<div class="bo__layout">
    <aside class="bo__side">
        <a class="brand brand--light" href="index.php?action=admin">WELL<span>UP</span></a>
        <small class="bo__tag">Back Office</small>
        <nav class="bo__nav">
            <a href="index.php?action=admin" class="<?= $inConseils ? 'is-active' : '' ?>">Conseils</a>
            <a href="index.php?action=astuces" class="<?= $inAstuces ? 'is-active' : '' ?>">Astuces</a>
            <a href="index.php?action=index">← Voir le site (Front Office)</a>
        </nav>
    </aside>
    <main class="bo__main">
<?php if (!empty($flash)): ?>
        <div class="alert alert--<?= $e($flash['type']) ?>" role="status"><?= $e($flash['message']) ?></div>
<?php endif; ?>
