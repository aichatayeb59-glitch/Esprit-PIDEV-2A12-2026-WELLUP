<form class="carte" method="post" action="index.php?page=admin" onsubmit="return verifierConnexion()" novalidate>
    <h3>Connexion administrateur</h3>
    <?= $champCsrf ?>
    <input type="hidden" name="action" value="connexion">
    <label>Identifiant * <input id="identifiant" name="identifiant" autocomplete="username"></label>
    <label>Mot de passe * <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password"></label>
    <button class="btn">Se connecter</button>
</form>
