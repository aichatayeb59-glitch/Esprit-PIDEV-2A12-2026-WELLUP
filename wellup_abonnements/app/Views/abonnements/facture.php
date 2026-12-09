<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Facture <?= ab_e($numero) ?> — WELLUP</title>
  <link rel="stylesheet" href="assets/css/abonnements.css">
  <style>
    body{background:#fff}
    .invoice{max-width:760px;margin:24px auto;padding:32px;border:1px solid var(--bord);border-radius:10px}
    .inv-head{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;border-bottom:3px solid var(--vert-fonce);padding-bottom:14px;margin-bottom:20px}
    .inv-head h1{margin:0;color:var(--vert-fonce)}
    .inv-total{font-size:1.4rem;text-align:right;margin-top:16px}
    .noprint{text-align:center;margin:16px}
    @media print{.noprint{display:none}.invoice{border:0;margin:0;padding:0}}
  </style>
</head>
<body>
<div class="noprint">
  <button class="btn" onclick="window.print()">Imprimer / Enregistrer en PDF</button>
  <a class="btn btn-ghost" href="historique_paiements.php">Retour</a>
</div>
<main class="invoice">
  <div class="inv-head">
    <div><h1>WELLUP</h1><span class="muted">Plateforme de bien-être</span></div>
    <div style="text-align:right"><strong>FACTURE</strong><br><span class="mono"><?= ab_e($numero) ?></span><br>
      Date : <?= ab_e(ab_dateFr($p['verified_at'] ?: $p['created_at'])) ?></div>
  </div>
  <p><strong>Client :</strong> n° <?= (int)$p['user_id'] ?></p>
  <div class="scroll"><table>
    <thead><tr><th>Désignation</th><th>Durée</th><th>Montant</th></tr></thead>
    <tbody><tr>
      <td>Abonnement WELLUP — <?= ab_e($p['offre_nom']) ?></td>
      <td><?= (int)$p['duree_jours'] ?> jours</td>
      <td><?= ab_e(ab_money($p['montant'], $p['devise'])) ?></td>
    </tr></tbody>
  </table></div>
  <p class="inv-total">Total payé : <strong><?= ab_e(ab_money($p['montant'], $p['devise'])) ?></strong></p>
  <p class="muted">Payé par transfert D17<?= $p['ref_d17'] ? ' — transaction ' . ab_e($p['ref_d17']) : '' ?>.
    Référence de paiement : <span class="mono"><?= ab_e($p['reference']) ?></span>.</p>
</main>
</body>
</html>
