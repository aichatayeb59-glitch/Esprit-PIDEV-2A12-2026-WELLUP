<?php
require_once __DIR__ . '/../../controllers/ConseilController.php';
require_once __DIR__ . '/layout.php';

$conseils = $conseilModel->getAll();
frontHeader('Conseils bien-être | WELLUP', 'conseils');
?>
<main class="container page">
    <section id="conseils">
        <div class="page-head">
            <h1>Conseils bien-être</h1>
            <p class="muted">Retrouvez nos conseils pour prendre soin de vous au quotidien.</p>
        </div>

        <div class="filter">
            <label for="filtre-categorie"><strong>Catégorie :</strong></label>
            <select id="filtre-categorie" style="max-width:260px;">
                <option value="">Toutes</option>
                <?php foreach (Conseil::CATEGORIES as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grid" id="liste-conseils">
            <?php foreach ($conseils as $c): ?>
                <article class="card" data-categorie="<?= htmlspecialchars($c['categorie']) ?>">
                    <span class="tag"><?= htmlspecialchars($c['categorie']) ?></span>
                    <h3><?= htmlspecialchars($c['titre']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($c['contenu'])) ?></p>
                    <p class="muted small">Ajouté le <?= date('d/m/Y', strtotime($c['created_at'])) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="empty" id="aucun-conseil" <?= count($conseils) > 0 ? 'hidden' : '' ?>>
            <p>Aucun conseil dans cette catégorie pour le moment.</p>
        </div>
    </section>

    <section id="conseils-ia" style="margin-top:48px">
        <div class="page-head">
            <h1>Conseils IA</h1>
            <p class="muted">Choisissez un objectif, nous vous proposons des conseils adaptés.</p>
        </div>

        <div class="filter" id="objectifs">
            <button type="button" class="btn btn-outline" data-objectif="Sommeil">Mieux dormir</button>
            <button type="button" class="btn btn-outline" data-objectif="Stress">Réduire le stress</button>
            <button type="button" class="btn btn-outline" data-objectif="Sport">Bouger plus</button>
            <button type="button" class="btn btn-outline" data-objectif="Nutrition">Mieux manger</button>
            <button type="button" class="btn btn-outline" data-objectif="Hydratation">Bien m'hydrater</button>
            <button type="button" class="btn btn-outline" data-objectif="Mental">Booster mon moral</button>
        </div>

        <div class="result-box" id="resultat-ia" hidden>
            <h2 id="resultat-titre"></h2>
            <div class="grid" id="resultat-liste"></div>
        </div>
    </section>
</main>
<?php frontFooter(); ?>
