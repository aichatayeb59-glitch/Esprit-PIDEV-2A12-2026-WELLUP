<?php require __DIR__ . '/_header.php'; ?>
<div class="page-head">
    <h1>Conseils IA</h1>
    <p>Discutez avec l'assistant WELLUP : dites-lui votre objectif et il vous répond avec des conseils et des astuces.</p>
</div>

<section class="chat" id="chat"
         data-url="index.php?action=ia_message"
         data-csrf="<?= $e($csrf) ?>"
         data-history="<?= $e(json_encode($historique, JSON_UNESCAPED_UNICODE)) ?>"
         data-categories="<?= $e(json_encode(array_column($categories, 'nom'), JSON_UNESCAPED_UNICODE)) ?>">
    <div class="chat__bar">
        <span class="chat__title"><span class="chat__dot"></span> Assistant WELLUP</span>
        <form method="post" action="index.php?action=ia_reset" onsubmit="return confirm('Effacer la conversation ?');">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <button type="submit" class="btn btn--ghost btn--sm">Nouvelle conversation</button>
        </form>
    </div>

    <div class="chat__profil" id="chatProfil" hidden></div>
    <div class="chat__log" id="chatLog" aria-live="polite"></div>
    <div class="chat__chips" id="chatChips"></div>

    <form class="chat__form" id="chatForm" novalidate>
        <input type="text" id="chatInput" maxlength="500" autocomplete="off"
               placeholder="Ex. : je dors mal, j'ai 10 minutes, je veux bouger…" aria-label="Votre message">
        <button type="submit" class="btn btn--primary" id="chatSend">Envoyer</button>
    </form>
    <small class="error chat__error" id="chatError" hidden></small>
</section>
<p class="note">Assistant en mode simulé : il s'appuie sur les conseils et astuces de la base de données (aucune API IA connectée).</p>

<script src="assets/js/chat.js"></script>
<?php require __DIR__ . '/_footer.php'; ?>
