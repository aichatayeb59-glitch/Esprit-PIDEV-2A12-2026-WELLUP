<?php
require_once __DIR__ . '/../../controllers/ActiviteController.php';
require_once __DIR__ . '/layout.php';

frontHeader('WELLUP - Activités & Progrès', 'activites');

$objectifHebdo = 150; // 150 min/semaine recommandés
$totalMinutes = (int)($stats['total_minutes'] ?? 0);
$pctObjectif = min(100, (int)round(($totalMinutes / $objectifHebdo) * 100));
?>
<main class="container page">
    <section id="progres" style="margin-bottom:36px;">
        <div class="page-head">
            <h1>Suivre mes progrès</h1>
            <p class="muted">Synthèse de vos séances enregistrées et atteinte de votre objectif bien-être (150 min).</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['total_seances'] ?? 0) ?></div>
                <div class="stat-label">Séances enregistrées</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $totalMinutes ?> min</div>
                <div class="stat-label">Durée totale cumulée</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['total_calories'] ?? 0) ?> kcal</div>
                <div class="stat-label">Énergie estimée dépensée</div>
            </div>
        </div>

        <div class="panel" style="max-width:100%;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <strong>Progression vers l'objectif (<?= $totalMinutes ?> / <?= $objectifHebdo ?> min)</strong>
                <span class="tag"><?= $pctObjectif ?> %</span>
            </div>
            <div class="progress-bar-wrap">
                <div class="progress-bar-fill" style="width: <?= $pctObjectif ?>%;"></div>
            </div>
        </div>
    </section>

    <section id="ajouter" style="margin-bottom:36px;">
        <div class="page-head">
            <h1>Enregistrer une activité</h1>
            <p class="muted">Ajoutez une nouvelle séance physique à votre journal personnel.</p>
        </div>

        <?php if ($actFlashMessage): ?>
            <div class="alert alert-<?= htmlspecialchars($actFlashType) ?>"><?= htmlspecialchars($actFlashMessage) ?></div>
        <?php endif; ?>

        <form class="panel" method="post" action="activites.php" id="activiteForm" novalidate>
            <input type="hidden" name="action" value="add_activite">
            <small class="error-msg" id="activiteError" style="margin-bottom:10px;"></small>

            <div class="field">
                <label for="type_activite">Type d'activité</label>
                <input type="text" id="type_activite" name="type_activite" placeholder="Ex : Course à pied, Marche rapide, Natation, Vélo..." required>
            </div>

            <div class="field">
                <label for="duree_minutes">Durée (en minutes)</label>
                <input type="text" id="duree_minutes" name="duree_minutes" value="30" required>
            </div>

            <div class="field">
                <label for="intensite">Niveau d'intensité</label>
                <select id="intensite" name="intensite">
                    <option value="Faible">Faible</option>
                    <option value="Modérée" selected>Modérée</option>
                    <option value="Élevée">Élevée</option>
                </select>
            </div>

            <div class="field">
                <label for="date_seance">Date de la séance</label>
                <input type="text" id="date_seance" name="date_seance" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="field">
                <label for="notes">Notes (optionnel)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Sensations, parcours, fréquence cardiaque..."></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Enregistrer l'activité</button>
                <a href="user_space.php" class="btn btn-outline">Retour au tableau de bord</a>
            </div>
        </form>
    </section>

    <section id="historique">
        <div class="page-head">
            <h2>Historique de mes séances</h2>
        </div>

        <?php if (!empty($activites)): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Activité</th>
                            <th>Durée</th>
                            <th>Intensité</th>
                            <th>Calories</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activites as $a): ?>
                            <tr>
                                <td><?= htmlspecialchars($a['date_seance']) ?></td>
                                <td><strong><?= htmlspecialchars($a['type_activite']) ?></strong></td>
                                <td><?= (int)$a['duree_minutes'] ?> min</td>
                                <td><span class="tag"><?= htmlspecialchars($a['intensite']) ?></span></td>
                                <td><?= (int)$a['calories'] ?> kcal</td>
                                <td>
                                    <form class="inline" method="post" action="activites.php" data-confirm="Supprimer cette séance ?">
                                        <input type="hidden" name="action" value="delete_activite">
                                        <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty">
                <p>Aucune séance enregistrée pour le moment. Utilisez le formulaire ci-dessus pour démarrer !</p>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php frontFooter(); ?>
