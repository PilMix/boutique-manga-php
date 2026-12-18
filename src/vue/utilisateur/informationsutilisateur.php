<?php
/** @var App\Manga\Modele\DataObject\Utilisateur $utilisateur */
$estSonPropreCompte = \App\Manga\Lib\ConnexionUtilisateur::estUtilisateur($utilisateur->getLogin());
?>
<div class="form-carte">
    <h1><?= $estSonPropreCompte ? 'Mon compte' : 'Compte de ' . htmlspecialchars($utilisateur->getLogin()) ?></h1>
    <p><strong>Identifiant :</strong> <?= htmlspecialchars($utilisateur->getLogin()) ?></p>
    <p><strong>Prénom :</strong> <?= htmlspecialchars($utilisateur->getPrenom()) ?></p>
    <p><strong>Nom :</strong> <?= htmlspecialchars($utilisateur->getNom()) ?></p>
    <p>
        <strong>Email :</strong> <?= htmlspecialchars($utilisateur->getEmail()) ?>
        <?php if ($utilisateur->getEmailAValider()) : ?>
            <span class="etiquette attente">non validé</span>
        <?php endif; ?>
    </p>
    <p><strong>Rôle :</strong> <?= $utilisateur->getEstAdmin() ? 'Administrateur' : 'Client' ?></p>

    <div class="admin-actions">
        <a class="bouton-admin" href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireMiseAJour&login=<?= rawurlencode($utilisateur->getLogin()) ?>">Modifier</a>
        <form method="post" action="controleurFrontal.php?controleur=utilisateur&action=supprimer">
            <input type="hidden" name="login" value="<?= htmlspecialchars($utilisateur->getLogin()) ?>">
            <button type="submit" class="bouton-admin danger"><?= $estSonPropreCompte ? 'Supprimer mon compte' : 'Supprimer ce compte' ?></button>
        </form>
    </div>
</div>
