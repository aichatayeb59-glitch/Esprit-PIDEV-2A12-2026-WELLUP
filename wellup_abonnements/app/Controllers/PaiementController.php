<?php
final class PaiementController
{
    /** paiement.php : récapitulatif (GET), puis création du paiement à régler par D17 (POST). */
    public function checkout(): void
    {
        $uid = AbAuth::requireLogin();
        $offre = Offre::findActive((int)($_REQUEST['offre_id'] ?? 0));
        if (!$offre) { ab_flash('Offre introuvable.', 'error'); ab_redirect('abonnements.php'); }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            ab_render('paiement', ['offre' => $offre]);
            return;
        }
        AbAuth::checkCsrf();

        // Offre gratuite : pas de paiement, activation directe.
        if ((float)$offre['prix'] <= 0) {
            Abonnement::activate(Abonnement::createPending($uid, (int)$offre['id']));
            ab_flash('Votre abonnement ' . $offre['nom'] . ' est actif.', 'success');
            ab_redirect('mon_abonnement.php');
        }

        // Une demande déjà ouverte pour cette offre : on la reprend au lieu d'en créer une autre.
        $existing = Paiement::pendingFor($uid, (int)$offre['id']);
        if ($existing) { ab_redirect('confirmation_paiement.php?ref=' . urlencode($existing['reference'])); }

        $compte = Compte::active();
        if (!$compte) {
            ab_flash('Le paiement n’est pas disponible pour le moment : aucun compte de réception n’est configuré.', 'error');
            ab_redirect('paiement.php?offre_id=' . (int)$offre['id']);
        }

        $abId = Abonnement::createPending($uid, (int)$offre['id']);
        $ref = 'WU-' . strtoupper(bin2hex(random_bytes(4)));
        Paiement::create($uid, $abId, $offre, $ref, (int)$compte['id']);
        ab_redirect('confirmation_paiement.php?ref=' . urlencode($ref));
    }

    /** confirmation_paiement.php?ref= : consignes de transfert, déclaration, puis suivi du statut. */
    public function confirmation(): void
    {
        $uid = AbAuth::requireLogin();
        $p = Paiement::findByReference((string)($_GET['ref'] ?? ''), $uid);
        if (!$p) { http_response_code(404); ab_flash('Paiement introuvable.', 'error'); ab_redirect('historique_paiements.php'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AbAuth::checkCsrf();
            $refD17 = trim((string)($_POST['ref_d17'] ?? ''));
            $exp = preg_replace('/\s+/', '', (string)($_POST['expediteur'] ?? ''));
            if (!preg_match('/^[A-Za-z0-9\-]{6,40}$/', $refD17) || !preg_match('/^\d{8}$/', $exp)) {
                ab_flash('Indiquez le numéro de transaction D17 (6 à 40 caractères) et votre numéro D17 à 8 chiffres.', 'error');
            } else {
                try {
                    $ok = Paiement::declare((int)$p['id'], $uid, $refD17, $exp);
                    ab_flash($ok ? 'Merci ! Votre transfert est en cours de vérification par l’administrateur.' : 'Ce paiement n’est plus modifiable.', $ok ? 'success' : 'error');
                } catch (PDOException $e) {
                    if ($e->getCode() === '23000') {
                        ab_flash('Ce numéro de transaction D17 a déjà été utilisé.', 'error');
                    } else { throw $e; }
                }
            }
            ab_redirect('confirmation_paiement.php?ref=' . urlencode($p['reference']));
        }
        ab_render('confirmation_paiement', ['p' => $p]);
    }

    /** facture.php?ref= : facture imprimable d'un paiement confirmé. */
    public function facture(): void
    {
        $uid = AbAuth::requireLogin();
        $p = Paiement::findByReference((string)($_GET['ref'] ?? ''), $uid);
        if (!$p || $p['statut'] !== 'reussi') {
            http_response_code(404);
            ab_flash('Aucune facture disponible pour ce paiement.', 'error');
            ab_redirect('historique_paiements.php');
        }
        $numero = 'F-' . date('Y', strtotime($p['verified_at'] ?: $p['created_at'])) . '-' . str_pad((string)$p['id'], 5, '0', STR_PAD_LEFT);
        require AB_PATH . '/Views/abonnements/facture.php';   // page autonome, sans menu
    }

    /** historique_paiements.php */
    public function historique(): void
    {
        $uid = AbAuth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AbAuth::checkCsrf();
            $ok = Abonnement::deletePending($uid, (int)($_POST['abonnement_id'] ?? 0));
            ab_flash($ok ? 'Demande annulée.' : 'Impossible d’annuler cette demande.', $ok ? 'success' : 'error');
            ab_redirect('historique_paiements.php');
        }
        ab_render('historique_paiements', ['paiements' => Paiement::historyFor($uid)]);
    }

    /** admin_paiements.php : choix du compte de réception, confirmation / rejet des paiements. */
    public function adminPaiements(): void
    {
        $adminId = AbAuth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            AbAuth::checkCsrf();
            switch ((string)($_POST['action'] ?? '')) {
                case 'save_compte':
                    $lib = trim((string)($_POST['libelle'] ?? ''));
                    $tit = trim((string)($_POST['titulaire'] ?? ''));
                    $num = preg_replace('/\s+/', '', (string)($_POST['numero_d17'] ?? ''));
                    if ($lib === '' || $tit === '' || !preg_match('/^\d{8,20}$/', $num)) {
                        ab_flash('Libellé, titulaire et numéro D17 (8 à 20 chiffres) sont obligatoires.', 'error');
                    } else {
                        Compte::save(((int)($_POST['id'] ?? 0)) ?: null, $lib, $tit, $num);
                        ab_flash('Compte enregistré.', 'success');
                    }
                    break;
                case 'activer_compte':
                    Compte::activate((int)($_POST['id'] ?? 0));
                    ab_flash('Ce compte recevra désormais les nouveaux paiements.', 'success');
                    break;
                case 'confirmer':
                    $ok = Paiement::confirm((int)($_POST['id'] ?? 0), $adminId);
                    ab_flash($ok ? 'Paiement confirmé, abonnement activé.' : 'Ce paiement a déjà été traité.', $ok ? 'success' : 'error');
                    break;
                case 'rejeter':
                    $motif = trim((string)($_POST['motif'] ?? ''));
                    if ($motif === '') {
                        ab_flash('Indiquez le motif du rejet.', 'error');
                    } else {
                        $ok = Paiement::reject((int)($_POST['id'] ?? 0), $adminId, mb_substr($motif, 0, 255));
                        ab_flash($ok ? 'Paiement rejeté.' : 'Ce paiement a déjà été traité.', $ok ? 'success' : 'error');
                    }
                    break;
            }
            ab_redirect('admin_paiements.php');
        }

        $statut = $_GET['statut'] ?? null;
        $q = trim((string)($_GET['q'] ?? ''));
        ab_render('admin_paiements', [
            'paiements' => Paiement::search($statut, $q),
            'statut' => $statut,
            'q' => $q,
            'comptes' => Compte::all(),
            'editCompte' => isset($_GET['edit']) ? Compte::find((int)$_GET['edit']) : null,
        ]);
    }
}
