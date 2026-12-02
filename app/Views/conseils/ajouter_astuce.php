<?php require __DIR__ . '/_header_admin.php'; ?>
<div class="page-head">
    <h1>Ajouter une astuce</h1>
    <p>Les champs marqués d'un <span class="req">*</span> sont obligatoires.</p>
</div>
<form method="post" action="index.php?action=ajouter_astuce" class="panel form" data-validate novalidate>
    <?php require __DIR__ . '/_form_astuce_fields.php'; ?>
    <div class="form__actions">
        <button type="submit" class="btn btn--primary">Enregistrer</button>
        <a href="index.php?action=astuces" class="btn btn--ghost">Annuler</a>
    </div>
</form>
<?php require __DIR__ . '/_footer_admin.php'; ?>
