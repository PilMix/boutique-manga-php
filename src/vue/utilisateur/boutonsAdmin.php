<?php
/**
 * À inclure dans detail.php, juste après le formulaire « Ajouter au panier » :
 *     <?php require __DIR__ . '/boutonsAdmin.php'; ?>
 * @var App\Manga\Modele\DataObject\Manga $manga
 */
use App\Manga\Lib\ConnexionUtilisateur;

if (ConnexionUtilisateur::estAdministrateur()) :
    $urlModifier = 'controleurFrontal.php?controleur=manga&action=afficherFormulaireMiseAJour&idManga='
        . rawurlencode((string) $manga->getIdManga());
    ?>
    <div class="admin-actions">
        <a class="bouton-admin" href="<?= htmlspecialchars($urlModifier) ?>">Modifier</a>

        <form method="post" action="controleurFrontal.php?controleur=manga&action=supprimer"
              onsubmit="return confirm('Supprimer définitivement ce manga ?');">
            <input type="hidden" name="idManga" value="<?= (int) $manga->getIdManga() ?>">
            <button type="submit" class="bouton-admin danger">Supprimer</button>
        </form>
    </div>
<?php endif; ?>
