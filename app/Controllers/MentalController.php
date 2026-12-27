<?php
require_once __DIR__ . '/../Models/Mental/Humeur.php';
require_once __DIR__ . '/../Models/Mental/Journal.php';
require_once __DIR__ . '/../Models/Mental/Bilan.php';

/** Reçoit les demandes, vérifie les saisies, appelle les modèles puis affiche la vue. */
class MentalController
{
    private const PAGES = ['humeurs', 'journaux', 'historique', 'bilan', 'admin'];

    private Humeur $humeurs;
    private Journal $journaux;
    private string $page;
    private array $erreurs = [];

    public function __construct()
    {
        $this->humeurs = new Humeur();
        $this->journaux = new Journal();
    }

    public function executer(): void
    {
        $page = $this->valeur($_GET, 'page');
        $this->page = in_array($page, self::PAGES, true) ? $page : 'humeurs';
        if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }   // jeton des formulaires

        // Formulaires vides par défaut (id = 0 : ajout ; sinon : modification)
        $humeurForm = ['id_humeur' => 0, 'emotion' => '', 'date_humeur' => date('Y-m-d'), 'niveau_stress' => ''];
        $journalForm = ['id_journal' => 0, 'id_humeur' => 0, 'titre' => '', 'commentaire' => '', 'date_journal' => date('Y-m-d')];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals($_SESSION['csrf'], $this->valeur($_POST, 'csrf'))) { $this->rediriger('Formulaire expiré, veuillez réessayer.', 'erreur'); }
            $action = $this->valeur($_POST, 'action');
            if ($action === 'connexion') { $this->connecter(); }
            if ($action === 'deconnexion') { $this->deconnecter(); }
            // Sans connexion, le Back Office ignore l'action envoyée et affiche le formulaire de connexion
            if ($this->page === 'admin' && !$this->estAdmin()) { $action = ''; }
            switch ($action) {
                case 'enregistrer_humeur':  $humeurForm = $this->enregistrerHumeur(); break;
                case 'enregistrer_journal': $journalForm = $this->enregistrerJournal(); break;
                case 'supprimer_humeur':    $this->supprimerHumeur(); break;
                case 'supprimer_journal':   $this->supprimerJournal(); break;
            }
        } else {
            // Clic sur « Modifier » : on remplit le formulaire, avec la ligne trouvée
            $humeurForm = $this->humeurs->trouver((int) $this->valeur($_GET, 'modifier_humeur')) ?? $humeurForm;
            $journalForm = $this->journaux->trouver((int) $this->valeur($_GET, 'modifier_journal')) ?? $journalForm;
        }
        $this->afficher($humeurForm, $journalForm);
    }

    // ---------- Connexion de l'administrateur (identifiants fictifs, pour la démonstration) ----------

    private function estAdmin(): bool
    {
        return !empty($_SESSION['admin_connecte']);
    }

    private function connecter(): void
    {
        $this->page = 'admin';
        if ($this->valeur($_POST, 'identifiant') === 'anas' && $this->valeur($_POST, 'mot_de_passe') === 'anas') {
            session_regenerate_id(true);   // nouvel identifiant de session (contre le vol de session)
            $_SESSION['admin_connecte'] = true;
            $this->rediriger("Bienvenue dans l'espace administrateur.");
        }
        $this->erreurs[] = 'Identifiant ou mot de passe incorrect.';
    }

    private function deconnecter(): void
    {
        unset($_SESSION['admin_connecte']);
        $this->page = 'humeurs';
        $this->rediriger('Vous êtes déconnecté.');
    }

    // ---------- Enregistrements et suppressions ----------

    /** Enregistre l'humeur puis redirige. En cas d'erreur, renvoie la saisie pour la réafficher. */
    private function enregistrerHumeur(): array
    {
        $id = (int) $this->valeur($_POST, 'id_humeur');
        $emotion = $this->valeur($_POST, 'emotion');
        $date = $this->valeur($_POST, 'date_humeur');
        $stress = $this->valeur($_POST, 'niveau_stress');

        if ($id !== 0 && !$this->humeurs->trouver($id)) { $this->rediriger('Humeur introuvable.', 'erreur'); }

        if (!in_array($emotion, Humeur::EMOTIONS, true)) { $this->erreurs[] = "L'émotion est obligatoire."; }
        $this->verifierDate($date, "de l'humeur");
        // ctype_digit : uniquement des chiffres, donc un entier positif et non vide
        if (!ctype_digit($stress) || (int) $stress > 10) { $this->erreurs[] = 'Le niveau de stress doit être un entier entre 0 et 10.'; }

        if (!$this->erreurs) {
            $id === 0 ? $this->humeurs->ajouter($emotion, $date, (int) $stress)
                      : $this->humeurs->modifier($id, $emotion, $date, (int) $stress);
            $this->rediriger("L'humeur a bien été enregistrée.");
        }
        return ['id_humeur' => $id, 'emotion' => $emotion, 'date_humeur' => $date, 'niveau_stress' => $stress];
    }

    private function enregistrerJournal(): array
    {
        $id = (int) $this->valeur($_POST, 'id_journal');
        $idHumeur = (int) $this->valeur($_POST, 'id_humeur');
        $titre = $this->valeur($_POST, 'titre');
        $commentaire = $this->valeur($_POST, 'commentaire');
        $date = $this->valeur($_POST, 'date_journal');

        if ($id !== 0 && !$this->journaux->trouver($id)) { $this->rediriger('Journal introuvable.', 'erreur'); }
        if (!$this->humeurs->trouver($idHumeur)) { $this->erreurs[] = "L'humeur associée est obligatoire et doit exister."; }
        if ($titre === '' || mb_strlen($titre) > 100) { $this->erreurs[] = 'Le titre est obligatoire (100 caractères maximum).'; }
        if ($commentaire === '' || mb_strlen($commentaire) > 5000) { $this->erreurs[] = 'Le commentaire est obligatoire (5000 caractères maximum).'; }
        $this->verifierDate($date, 'du journal');

        if (!$this->erreurs) {
            $id === 0 ? $this->journaux->ajouter($idHumeur, $titre, $commentaire, $date)
                      : $this->journaux->modifier($id, $idHumeur, $titre, $commentaire, $date);
            $this->rediriger('Le journal a bien été enregistré.');
        }
        return ['id_journal' => $id, 'id_humeur' => $idHumeur, 'titre' => $titre, 'commentaire' => $commentaire, 'date_journal' => $date];
    }

    private function supprimerHumeur(): void
    {
        $ok = $this->humeurs->supprimer((int) $this->valeur($_POST, 'id_humeur'));
        $this->rediriger($ok ? "L'humeur et ses journaux ont bien été supprimés." : 'Humeur introuvable.', $ok ? 'succes' : 'erreur');
    }

    private function supprimerJournal(): void
    {
        $id = (int) $this->valeur($_POST, 'id_journal');
        if (!$this->journaux->trouver($id)) { $this->rediriger('Journal introuvable.', 'erreur'); }
        $this->journaux->supprimer($id);
        $this->rediriger('Le journal a bien été supprimé.');
    }

    // ---------- Affichage ----------

    private function afficher(array $humeurForm, array $journalForm): void
    {
        $adminConnecte = $this->estAdmin();
        $page = $this->page === 'admin' && !$adminConnecte ? 'connexion' : $this->page;
        $erreurs = $this->erreurs;
        $bilan = new Bilan();
        $alerte = in_array($page, ['humeurs', 'bilan'], true) && $bilan->alerteStress();
        $listeHumeurs = $this->humeurs->liste();

        if ($page === 'journaux' || $page === 'admin') {
            $listeJournaux = $this->journaux->liste();
        }
        if ($page === 'historique') {
            $filtre = $this->valeur($_GET, 'emotion');
            if (!in_array($filtre, Humeur::EMOTIONS, true)) { $filtre = ''; }
            $historique = $this->humeurs->historique($filtre);
            $stressMoyen = $this->humeurs->stressMoyen($filtre);
        }
        if ($page === 'bilan') {
            // Semaine actuelle = aujourd'hui et les 6 jours d'avant ; précédente = les 7 jours d'avant
            $score = $bilan->score(Bilan::ilYA(6), Bilan::ilYA(0));
            $scorePrecedent = $bilan->score(Bilan::ilYA(13), Bilan::ilYA(7));
            $tendance = Bilan::tendance($score, $scorePrecedent);
            $derniereHumeur = $listeHumeurs[0] ?? null;   // liste triée de la plus récente à la plus ancienne
            $stressJours = $bilan->stressParJour();
            $repartition = $bilan->repartition(Bilan::ilYA(29));
        }
        if ($page === 'admin') {
            $stressMoyen = $this->humeurs->stressMoyen();
            $jourStressant = $bilan->jourLePlusStressant();
            $repartition = $bilan->repartition('1000-01-01');   // toutes les humeurs
        }

        $flash = $_SESSION['flash'] ?? null;   // message affiché une seule fois
        unset($_SESSION['flash']);
        $champCsrf = '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';

        // Fonctions d'affichage utilisées dans les vues ($e protège contre les failles XSS)
        $e = fn($texte) => htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
        $dateFr = fn($date) => date('d/m/Y', strtotime($date));                    // 2026-12-09 -> 09/12/2026
        $nombreFr = fn($nombre) => number_format((float) $nombre, 1, ',', '');     // 6.5 -> 6,5

        require __DIR__ . '/../Views/mental/_entete.php';
        require __DIR__ . '/../Views/mental/' . $page . '.php';   // $page vient de la liste PAGES (ou 'connexion')
        require __DIR__ . '/../Views/mental/_pied.php';
    }

    // ---------- Outils ----------

    /** Valeur d'un champ sans espaces autour ('' s'il n'existe pas). */
    private function valeur(array $tableau, string $nom): string
    {
        return isset($tableau[$nom]) && is_string($tableau[$nom]) ? trim($tableau[$nom]) : '';
    }

    /** Date au format AAAA-MM-JJ, réelle (le 30 février est refusé) et pas dans le futur. */
    private function verifierDate(string $date, string $dequoi): void
    {
        $objet = DateTime::createFromFormat('Y-m-d', $date);
        if (!$objet || $objet->format('Y-m-d') !== $date || $date < '2000-01-01') {
            $this->erreurs[] = "La date $dequoi est obligatoire et doit être valide.";
        } elseif ($date > date('Y-m-d')) {
            $this->erreurs[] = "La date $dequoi ne doit pas être dans le futur.";
        }
    }

    /** Garde un message puis recharge la page (évite de renvoyer le formulaire en actualisant). */
    private function rediriger(string $message, string $type = 'succes'): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header('Location: index.php?page=' . $this->page);
        exit;
    }
}
