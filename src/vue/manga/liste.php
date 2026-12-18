<?php
?>

<h1>Catalogue</h1>

<?php if (empty($mangas)) : ?>
    <p>Aucun manga disponible</p>

<?php else : ?>
    <div class="catalogue">
        <?php foreach ($mangas as $manga) : ?>
            <?php
            $urlDetail = 'controleurFrontal.php?controleur=manga&action=afficherDetail&idManga=' . rawurlencode($manga->getIdManga());
            ?>
            <div class="carte-manga">
                <a href="<?= htmlspecialchars($urlDetail) ?>">
                    <img src="../ressources/img/<?= htmlspecialchars($manga->getImageCouverture()) ?>"
                         alt="<?= htmlspecialchars($manga->getNom()) ?>">
                </a>

                <h2>
                    <a href="<?= htmlspecialchars($urlDetail) ?>">
                        <?= htmlspecialchars($manga->getNom()) ?>
                    </a>
                </h2>

                <p class="auteur"><?= htmlspecialchars($manga->getAuteur()) ?></p>

                <p class="prix"><?= number_format($manga->getPrix(), 2, ',', ' ') ?> €</p>

                <?php if ($manga->getStock() > 0) : ?>
                    <p class="en-stock">En stock</p>
                <?php else : ?>
                    <p class="indisponible">Indisponible</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>