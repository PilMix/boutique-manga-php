<?php
/** @var App\Manga\Modele\DataObject\Manga $manga */
$urlRetour = 'controleurFrontal.php?controleur=manga&action=afficherDetail&idManga='
    . rawurlencode((string) $manga->getIdManga());
?>
<div class="form-carte">
    <h1>Supprimer un manga</h1>

    <div style="display:flex; gap:1.2rem; align-items:flex-start; margin-bottom:1.5rem;">
        <img src="../ressources/img/<?= htmlspecialchars($manga->getImageCouverture()) ?>"
             alt="Couverture de <?= htmlspecialchars($manga->getNom()) ?>"
             style="width:110px; height:auto; border-radius:6px;">
        <div>
            <p style="margin:0 0 .3rem; font-size:1.2rem; font-weight:700; color:#1a1a2e;">
                <?= htmlspecialchars($manga->getNom()) ?>
            </p>
            <p style="margin:0 0 .3rem; color:#555;"><?= htmlspecialchars($manga->getAuteur()) ?></p>
            <p style="margin:0; color:#555;">ISBN : <?= htmlspecialchars($manga->getIsbn()) ?></p>
        </div>
    </div>

    <p style="background:#fde8ea; color:#a11f1f; padding:.8rem 1rem; border-radius:8px; margin:0 0 1.2rem;">
        Cette action est définitive. Un manga déjà présent dans une commande ne peut pas être supprimé.
    </p>

    <form method="post" action="controleurFrontal.php?controleur=manga&action=supprimer">
        <input type="hidden" name="idManga" value="<?= (int) $manga->getIdManga() ?>">
        <button type="submit" class="form-bouton">Confirmer la suppression</button>
    </form>

    <p class="form-lien">
        <a href="<?= htmlspecialchars($urlRetour) ?>">Annuler et revenir à la fiche</a>
    </p>
</div>
