<div class="form-carte">
    <h1>Créer un compte</h1>

    <form method="post" action="controleurFrontal.php?controleur=utilisateur&action=creerDepuisFormulaire">
        <div class="form-groupe">
            <label for="login">Identifiant</label>
            <input type="text" id="login" name="login" maxlength="50" required autocomplete="username">
        </div>

        <div class="form-groupe">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" required autocomplete="given-name">
        </div>

        <div class="form-groupe">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required autocomplete="family-name">
        </div>

        <div class="form-groupe">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" required autocomplete="email">
            <p class="form-aide">Un email d'activation vous sera envoyé. Sur webinfo, seules les adresses @yopmail.com reçoivent les emails.</p>
        </div>

        <div class="form-groupe">
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" minlength="8" required autocomplete="new-password">
            <p class="form-aide">8 caractères minimum.</p>
        </div>

        <div class="form-groupe">
            <label for="mdp2">Confirmer le mot de passe</label>
            <input type="password" id="mdp2" name="mdp2" minlength="8" required autocomplete="new-password">
        </div>

        <button type="submit" class="form-bouton">Créer mon compte</button>
    </form>

    <p class="form-lien">
        Déjà un compte ?
        <a href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireConnexion">Se connecter</a>
    </p>
</div>
