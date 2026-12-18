<?php
/** @var App\Manga\Modele\DataObject\Utilisateur $utilisateur */
$estSonPropreCompte = \App\Manga\Lib\ConnexionUtilisateur::estUtilisateur($utilisateur->getLogin());
?>

<div class="form-carte">
    <h1>Modifier mes informations</h1>

    <form method="post" action="controleurFrontal.php?controleur=utilisateur&action=mettreAJour">
        <div class="form-groupe">
            <label for="login">Identifiant</label>
            <input type="text" id="login" name="login" value="<?= htmlspecialchars($utilisateur->getLogin()) ?>" readonly>
            <p class="form-aide">L'identifiant ne peut pas être modifié.</p>
        </div>

        <div class="form-groupe">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" required autocomplete="given-name"
                   value="<?= htmlspecialchars($utilisateur->getPrenom()) ?>">
        </div>

        <div class="form-groupe">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required autocomplete="family-name"
                   value="<?= htmlspecialchars($utilisateur->getNom()) ?>">
        </div>

        <div class="form-groupe">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" required autocomplete="email"
                   value="<?= htmlspecialchars($utilisateur->getEmail()) ?>">
        </div>

        <div class="form-groupe">
            <label for="mdp">Nouveau mot de passe</label>
            <input type="password" id="mdp" name="mdp" minlength="8" autocomplete="new-password">
            <p class="form-aide">Laisser vide pour conserver le mot de passe actuel.</p>
        </div>

        <div class="form-groupe">
            <label for="mdp2">Confirmer le nouveau mot de passe</label>
            <input type="password" id="mdp2" name="mdp2" minlength="8" autocomplete="new-password">
        </div>

        <?php if ($estSonPropreCompte): ?>
            <div class="form-groupe">
                <label for="ancienMdp">Mot de passe actuel</label>
                <input type="password" id="ancienMdp" name="ancienMdp" required autocomplete="current-password">
                <p class="form-aide">Obligatoire pour enregistrer les modifications.</p>
            </div>
        <?php endif; ?>

        <button type="submit" class="form-bouton">Enregistrer les modifications</button>
    </form>

    <p class="form-lien">
        <a href="controleurFrontal.php?controleur=utilisateur&action=afficherCompte">← Retour à mon compte</a>
    </p>
</div>