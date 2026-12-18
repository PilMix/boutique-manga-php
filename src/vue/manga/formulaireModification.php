<?php
/** @var App\Manga\Modele\DataObject\Manga $manga */
/** @var App\Manga\Modele\DataObject\Genre[] $genres */
$urlRetour = 'controleurFrontal.php?controleur=manga&action=afficherDetail&idManga='
    . rawurlencode((string) $manga->getIdManga());
?>
<div class="form-carte">
    <h1>Modifier « <?= htmlspecialchars($manga->getNom()) ?> »</h1>

    <form method="post" action="controleurFrontal.php?controleur=manga&action=mettreAJour">
        <input type="hidden" name="idManga" value="<?= (int) $manga->getIdManga() ?>">

        <div class="form-groupe">
            <label for="nom">Titre</label>
            <input type="text" id="nom" name="nom" maxlength="150" required
                   value="<?= htmlspecialchars($manga->getNom()) ?>">
        </div>

        <div class="form-ligne">
            <div class="form-groupe">
                <label for="auteur">Auteur</label>
                <input type="text" id="auteur" name="auteur" maxlength="100" required
                       value="<?= htmlspecialchars($manga->getAuteur()) ?>">
            </div>
            <div class="form-groupe">
                <label for="editeur">Éditeur</label>
                <input type="text" id="editeur" name="editeur" maxlength="100" required
                       value="<?= htmlspecialchars($manga->getEditeur()) ?>">
            </div>
        </div>

        <div class="form-groupe">
            <label for="description">Description</label>
            <textarea id="description" name="description" required><?= htmlspecialchars($manga->getDescription()) ?></textarea>
        </div>

        <div class="form-ligne">
            <div class="form-groupe">
                <label for="idGenre">Genre</label>
                <select id="idGenre" name="idGenre" required>
                    <?php foreach ($genres as $genre) : ?>
                        <option value="<?= (int) $genre->getIdGenre() ?>"
                            <?= $genre->getIdGenre() === $manga->getIdGenre() ? 'selected' : '' ?>>
                            <?= htmlspecialchars($genre->getNomGenre()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-groupe">
                <label for="datePublication">Date de publication</label>
                <input type="date" id="datePublication" name="datePublication" required
                       value="<?= $manga->getDatePublication()->format('Y-m-d') ?>">
            </div>
        </div>

        <div class="form-ligne">
            <div class="form-groupe">
                <label for="prix">Prix (€)</label>
                <input type="number" id="prix" name="prix" min="0" step="0.01" required
                       value="<?= htmlspecialchars((string) $manga->getPrix()) ?>">
            </div>
            <div class="form-groupe">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" min="0" step="1" required
                       value="<?= (int) $manga->getStock() ?>">
            </div>
        </div>

        <div class="form-ligne">
            <div class="form-groupe">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" maxlength="20" required
                       value="<?= htmlspecialchars($manga->getIsbn()) ?>">
            </div>
            <div class="form-groupe">
                <label for="imageCouverture">Image de couverture</label>
                <input type="text" id="imageCouverture" name="imageCouverture" maxlength="255" required
                       value="<?= htmlspecialchars($manga->getImageCouverture()) ?>">
                <p class="form-aide">Nom du fichier placé dans ressources/img.</p>
            </div>
        </div>

        <button type="submit" class="form-bouton">Enregistrer les modifications</button>
    </form>

    <p class="form-lien">
        <a href="<?= htmlspecialchars($urlRetour) ?>">← Retour à la fiche</a>
    </p>
</div>
