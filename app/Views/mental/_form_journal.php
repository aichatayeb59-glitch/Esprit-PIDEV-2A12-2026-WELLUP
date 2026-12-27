<form class="carte" method="post" action="index.php?page=<?= $page ?>" onsubmit="return verifierJournal()" novalidate>
    <h3><?= $journalForm['id_journal'] == 0 ? 'Ajouter' : 'Modifier' ?> un journal</h3>
    <?= $champCsrf ?>
    <input type="hidden" name="action" value="enregistrer_journal">
    <input type="hidden" name="id_journal" value="<?= (int) $journalForm['id_journal'] ?>">
    <?php if (!$listeHumeurs): ?><p>Ajoutez d'abord une humeur dans <a href="index.php?page=humeurs">Mes humeurs</a> : un journal est toujours lié à une humeur.</p><?php endif; ?>
    <div class="grille">
        <label>Humeur associée * <select id="id_humeur_journal" name="id_humeur"><option value="">-- Choisir --</option>
            <?php foreach ($listeHumeurs as $humeur): ?><option value="<?= (int) $humeur['id_humeur'] ?>" <?= $humeur['id_humeur'] == $journalForm['id_humeur'] ? 'selected' : '' ?>><?= $dateFr($humeur['date_humeur']) ?> — <?= $e($humeur['emotion']) ?></option><?php endforeach; ?>
        </select></label>
        <label>Date * <input type="date" id="date_journal" name="date_journal" max="<?= date('Y-m-d') ?>" value="<?= $e($journalForm['date_journal']) ?>"></label>
    </div>
    <label>Titre * <input id="titre" name="titre" maxlength="100" value="<?= $e($journalForm['titre']) ?>"></label>
    <label>Commentaire * <textarea id="commentaire" name="commentaire" maxlength="5000"><?= $e($journalForm['commentaire']) ?></textarea></label>
    <button class="btn">Enregistrer</button>
    <?php if ($journalForm['id_journal'] != 0): ?><a class="btn btn-secondaire" href="index.php?page=<?= $page ?>">Annuler</a><?php endif; ?>
</form>
