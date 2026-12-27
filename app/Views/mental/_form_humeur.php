<!-- novalidate : ce sont nos fonctions JavaScript qui vérifient, puis PHP vérifie encore -->
<form class="carte" method="post" action="index.php?page=<?= $page ?>" onsubmit="return verifierHumeur()" novalidate>
    <h3><?= $humeurForm['id_humeur'] == 0 ? 'Ajouter' : 'Modifier' ?> une humeur</h3>
    <?= $champCsrf ?>
    <input type="hidden" name="action" value="enregistrer_humeur">
    <input type="hidden" name="id_humeur" value="<?= (int) $humeurForm['id_humeur'] ?>">
    <div class="grille">
        <label>Émotion * <select id="emotion" name="emotion"><option value="">-- Choisir --</option>
            <?php foreach (Humeur::EMOTIONS as $emotion): ?><option <?= $emotion === $humeurForm['emotion'] ? 'selected' : '' ?>><?= $emotion ?></option><?php endforeach; ?>
        </select></label>
        <label>Date * <input type="date" id="date_humeur" name="date_humeur" max="<?= date('Y-m-d') ?>" value="<?= $e($humeurForm['date_humeur']) ?>"></label>
        <label>Niveau de stress (0 à 10) * <input type="number" id="niveau_stress" name="niveau_stress" min="0" max="10" value="<?= $e($humeurForm['niveau_stress']) ?>"></label>
    </div>
    <button class="btn">Enregistrer</button>
    <?php if ($humeurForm['id_humeur'] != 0): ?><a class="btn btn-secondaire" href="index.php?page=<?= $page ?>">Annuler</a><?php endif; ?>
</form>
