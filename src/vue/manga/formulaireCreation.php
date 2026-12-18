<?php
/** @var App\Manga\Modele\DataObject\Genre[] $genres */
?>
<div class="form-carte">
    <h1>Ajouter un manga</h1>

    <form method="post" action="controleurFrontal.php?controleur=manga&action=creerDepuisFormulaire">
        <div class="form-groupe">
            <label for="nom">Titre</label>
            <input type="text" id="nom" name="nom" maxlength="150" required>
        </div>

        <div class="form-ligne">
            <div class="form-groupe">
                <label for="auteur">Auteur</label>
                <input type="text" id="auteur" name="auteur" maxlength="100" required>
            </div>
            <div class="form-groupe">
                <label for="editeur">Éditeur</label>
                <input type="text" id="editeur" name="editeur" maxlength="100" required>
            </div>
        </div>

        <div class="form-groupe">
            <label for="description">Description</label>
            <textarea id="description" name="description" required></textarea>
        </div>

        <div class="form-ligne">
            <div class="form-groupe">
                <label for="idGenre">Genre</label>
                <select id="idGenre" name="idGenre" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($genres as $genre) : ?>
                        <option value="<?= (int) $genre->getIdGenre() ?>">
                            <?= htmlspecialchars($genre->getNomGenre()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-groupe">
                <label for="datePublication">Date de publication</label>
                <input type="date" id="datePublication" name="datePublication" required>
            </div>
        </div>

        <div class="form-ligne">
            <div class="form-groupe">
                <label for="prix">Prix (€)</label>
                <input type="number" id="prix" name="prix" min="0" step="0.01" required>
            </div>
            <div class="form-groupe">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" min="0" step="1" required>
            </div>
        </div>

        <div class="form-ligne">
            <div class="form-groupe">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" maxlength="20" required>
            </div>
            <div class="form-groupe">
                <label for="imageCouverture">Image de couverture</label>
                <input type="text" id="imageCouverture" name="imageCouverture" maxlength="255" required>
                <p class="form-aide">Nom du fichier placé dans ressources/img (ex. naruto1.jpg).</p>
            </div>
        </div>

        <button type="submit" class="form-bouton">Ajouter le manga</button>
    </form>

    <p class="form-lien">
        <a href="controleurFrontal.php?controleur=manga&action=afficherListe">← Retour au catalogue</a>
    </p>
</div>
