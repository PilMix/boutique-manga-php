<div class="form-carte">
    <h1>Se connecter</h1>

    <form method="post" action="controleurFrontal.php?controleur=utilisateur&action=connecter">
        <div class="form-groupe">
            <label for="login">Identifiant</label>
            <input type="text" id="login" name="login" maxlength="50" required autocomplete="username">
        </div>

        <div class="form-groupe">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" required autocomplete="current-password">
        </div>

        <button type="submit" class="form-bouton">Se connecter</button>
    </form>

    <p class="form-lien">
        Pas encore de compte ?
        <a href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireCreation">Créer un compte</a>
    </p>
</div>