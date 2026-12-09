# WELLUP — Module 08 : Abonnements & paiements (D17 manuel)

## Installation (XAMPP, PHP 7.4 compatible)
1. Copier le contenu de ce dossier dans `htdocs/wellup_utilisateur/`.
2. phpMyAdmin > base `wellup` > Import :
   - si une ancienne version du module est déjà importée : d'abord `sql/reinitialiser_module.sql` (supprime ses données de test) ;
   - puis `sql/abonnements.sql`.
3. Vérifier `app/Core/AbDb.php` et `app/Core/AbAuth.php` (`$_SESSION['user_id']`, `$_SESSION['role']`, page de login).
4. Se connecter en **admin** et ouvrir `admin_paiements.php` : ajouter un compte D17 et cliquer « Choisir ce compte ».
   Sans compte actif, les paiements payants sont refusés.
5. Se connecter en utilisateur : `abonnements.php`.

## Flux
1. L'utilisateur choisit une offre payante -> `paiement.php` (récapitulatif) -> « Continuer ».
2. `confirmation_paiement.php` affiche le compte D17 destinataire choisi par l'admin, le montant et une référence WU-XXXXXXXX.
3. Après le transfert dans l'application D17, l'utilisateur saisit le n° de transaction et son numéro D17.
   Le n° de transaction est unique : il ne peut pas servir deux fois.
4. L'admin voit la demande dans `admin_paiements.php`, vérifie dans son D17 qu'il a bien reçu le montant,
   puis clique **Confirmer** (abonnement activé) ou **Rejeter** (avec motif).
5. Seule la confirmation de l'admin active l'abonnement. Les offres gratuites s'activent directement.

## Réserver une page aux abonnés Premium
Dans n'importe quelle page d'un autre module, après avoir chargé `app/abonnements_bootstrap.php` (adapter le chemin) :
```php
AbAuth::requirePremium();   // redirige vers abonnements.php si pas d'abonnement payant actif (l'admin passe toujours)
```
Pour afficher un cadenas sans rediriger : `Abonnement::hasPremium($userId)` renvoie true/false.

## Facture
`facture.php?ref=WU-XXXXXXXX` : facture imprimable (bouton « Imprimer / Enregistrer en PDF »), disponible seulement
pour un paiement confirmé et uniquement pour son propriétaire.

## Validation JavaScript
`assets/js/abonnements.js` valide les formulaires de déclaration de transfert, de compte D17 et d'offre.
Le serveur refait toutes les vérifications (le JavaScript ne sert qu'au confort).

## Remarques
- Le compte de réception est celui affiché au moment de la demande ; changer de compte actif n'affecte pas les demandes en cours.
- Aucune donnée de carte n'est stockée ni demandée.
- Pour un usage commercial réel, un transfert vers un compte personnel n'est pas adapté : prévoir un compte marchand
  ou une passerelle (Konnect, Flouci, Paymee).
