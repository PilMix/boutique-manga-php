<?php
/** @var App\Manga\Modele\DataObject\Manga $manga */
/** @var App\Manga\Modele\DataObject\Genre|null $genre */

$nom = htmlspecialchars($manga->getNom());
$auteur = htmlspecialchars($manga->getAuteur());
$description = nl2br(htmlspecialchars($manga->getDescription()));
$editeur = htmlspecialchars($manga->getEditeur());
$isbn = htmlspecialchars($manga->getIsbn());
$image = htmlspecialchars($manga->getImageCouverture());
$prix = number_format($manga->getPrix(), 2, ',', ' ') . ' €';
$datePublication = $manga->getDatePublication()->format('d/m/Y');
$stock = $manga->getStock();
?>

<a class="detail-retour" href="controleurFrontal.php?controleur=manga&action=afficherListe">← Retour au catalogue</a>

<article class="detail-carte">
    <div class="detail-image">
        <img src="../ressources/img/<?= $image ?>" alt="Couverture de <?= $nom ?>">
    </div>

    <div class="detail-infos">
        <h1><?= $nom ?></h1>
        <p class="detail-auteur"><?= $auteur ?></p>

        <?php if ($stock <= 0): ?>
            <p class="detail-stock rupture">Rupture de stock</p>
        <?php elseif ($stock <= 5): ?>
            <p class="detail-stock faible">Plus que <?= $stock ?> exemplaire<?= $stock > 1 ? 's' : '' ?></p>
        <?php else: ?>
            <p class="detail-stock ok">En stock</p>
        <?php endif; ?>

        <p class="detail-prix"><?= $prix ?></p>

        <p class="detail-description"><?= $description ?></p>

        <ul class="detail-fiche">
            <?php if ($genre !== null): ?>
                <li><strong>Genre :</strong> <?= htmlspecialchars($genre->getNomGenre()) ?></li>
            <?php endif; ?>

            <li><strong>Éditeur :</strong> <?= $editeur ?></li>
            <li><strong>Date de publication :</strong> <?= $datePublication ?></li>
            <li><strong>ISBN :</strong> <?= $isbn ?></li>
        </ul>

        <form method="post" action="controleurFrontal.php?controleur=panier&action=ajouter">
            <input type="hidden" name="idManga" value="<?= (int) $manga->getIdManga() ?>">
            <button type="submit" class="detail-bouton" <?= $stock <= 0 ? 'disabled' : '' ?>>
                Ajouter au panier
            </button>
        </form>

        <?php if (\App\Manga\Lib\ConnexionUtilisateur::estAdministrateur()): ?>
            <?php $idEncode = rawurlencode((string) $manga->getIdManga()); ?>
            <div class="admin-actions">
                <a class="bouton-admin"
                   href="controleurFrontal.php?controleur=manga&action=afficherFormulaireModifier&idManga=<?= $idEncode ?>">
                    Modifier
                </a>
                <a class="bouton-admin danger"
                   href="controleurFrontal.php?controleur=manga&action=afficherConfirmationSuppression&idManga=<?= $idEncode ?>">
                    Supprimer
                </a>
            </div>
        <?php endif; ?>
    </div>
</article>
