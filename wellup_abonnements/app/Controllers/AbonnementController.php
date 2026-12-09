<?php
final class AbonnementController
{
    /** abonnements.php */
    public function index(): void
    {
        AbAuth::requireLogin();
        ab_render('abonnements', ['offres' => Offre::actives()]);
    }

    /** details_abonnement.php?id= */
    public function details(): void
    {
        AbAuth::requireLogin();
        $offre = Offre::findActive((int)($_GET['id'] ?? 0));
        if (!$offre) { ab_flash('Cette offre n’existe pas ou n’est plus disponible.', 'error'); ab_redirect('abonnements.php'); }
        ab_render('details_abonnement', ['offre' => $offre]);
    }

    /** mon_abonnement.php (+ POST : demande d'annulation) */
    public function mon(): void
    {
        $uid = AbAuth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AbAuth::checkCsrf();
            $ok = Abonnement::requestCancel($uid, (int)($_POST['abonnement_id'] ?? 0));
            ab_flash($ok ? 'Annulation demandée. Votre abonnement reste actif jusqu’à sa date de fin.' : 'Action impossible.', $ok ? 'success' : 'error');
            ab_redirect('mon_abonnement.php');
        }
        ab_render('mon_abonnement', ['ab' => Abonnement::activeFor($uid)]);
    }

    /** admin_abonnements.php : gestion des offres (+ liste des abonnements) */
    public function adminOffres(): void
    {
        AbAuth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AbAuth::checkCsrf();
            if (($_POST['action'] ?? '') === 'toggle') {
                Offre::toggle((int)$_POST['id']);
                ab_flash('Statut de l’offre modifié.', 'success');
            } elseif (($_POST['action'] ?? '') === 'delete') {
                $ok = Offre::delete((int)($_POST['id'] ?? 0));
                ab_flash($ok ? 'Offre supprimée.' : 'Suppression impossible : des abonnements utilisent cette offre. Désactivez-la plutôt.', $ok ? 'success' : 'error');
            } elseif (($_POST['action'] ?? '') === 'abo_update') {
                $d = DateTime::createFromFormat('Y-m-d', (string)($_POST['date_fin'] ?? ''));
                if (!$d) {
                    ab_flash('Date de fin invalide.', 'error');
                } else {
                    $ok = Abonnement::adminUpdate((int)($_POST['id'] ?? 0), (string)($_POST['statut'] ?? ''), $d->format('Y-m-d') . ' 23:59:59');
                    ab_flash($ok ? 'Abonnement modifié.' : 'Modification impossible.', $ok ? 'success' : 'error');
                }
            } elseif (($_POST['action'] ?? '') === 'abo_delete') {
                $ok = Abonnement::adminDelete((int)($_POST['id'] ?? 0));
                ab_flash($ok ? 'Abonnement supprimé.' : 'Suppression impossible : un paiement confirmé est lié à cet abonnement.', $ok ? 'success' : 'error');
            }
            else {
                $nom = trim((string)($_POST['nom'] ?? ''));
                $prix = (float)str_replace(',', '.', (string)($_POST['prix'] ?? '0'));
                $duree = (int)($_POST['duree_jours'] ?? 0);
                if ($nom === '' || $prix < 0 || $duree < 1) {
                    ab_flash('Nom, prix (≥ 0) et durée (≥ 1 jour) sont obligatoires.', 'error');
                } else {
                    Offre::save(((int)($_POST['id'] ?? 0)) ?: null, [
                        'nom' => $nom,
                        'description' => trim((string)($_POST['description'] ?? '')),
                        'prix' => $prix,
                        'devise' => 'TND',
                        'duree_jours' => $duree,
                        'avantages' => trim((string)($_POST['avantages'] ?? '')),
                    ]);
                    ab_flash('Offre enregistrée.', 'success');
                }
            }
            ab_redirect('admin_abonnements.php');
        }
        $edit = isset($_GET['edit']) ? Offre::find((int)$_GET['edit']) : null;
        ab_render('admin_abonnements', ['offres' => Offre::all(), 'edit' => $edit, 'abonnements' => Abonnement::listAll()]);
    }
}
