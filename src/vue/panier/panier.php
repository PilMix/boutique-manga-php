<?php
/** @var array $lignes */
/** @var float $total */

$formaterPrix = fn(float $prix): string => number_format($prix, 2, ',', ' ') . ' €';
?>

<section class="panier">
    <h1>Mon panier</h1>

    <?php if (empty($lignes)): ?>
        <p class="panier-vide">
            Votre panier est vide.
            <a href="controleurFrontal.php?controleur=manga&action=afficherListe">Parcourir le catalogue</a>
        </p>
    <?php else: ?>
        <table class="panier-table">
            <thead>
                <tr>
                    <th>Manga</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne):
                    $manga = $ligne['manga'];
                    $id = (int) $manga->getIdManga();
                    $nom = htmlspecialchars($manga->getNom());
                ?>
                    <tr>
                        <td>
                            <div class="panier-produit">
                                <img src="../ressources/img/<?= htmlspecialchars($manga->getImageCouverture()) ?>" alt="Couverture de <?= $nom ?>">
                                <a href="controleurFrontal.php?controleur=manga&action=afficherDetail&idManga=<?= $id ?>"><?= $nom ?></a>
                            </div>
                        </td>
                        <td><?= $formaterPrix($manga->getPrix()) ?></td>
                        <td>
                            <form class="panier-quantite" method="post" action="controleurFrontal.php?controleur=panier&action=modifierQuantite">
                                <input type="hidden" name="idManga" value="<?= $id ?>">
                                <input type="number" name="quantite" min="0" max="<?= (int) $manga->getStock() ?>" value="<?= (int) $ligne['quantite'] ?>">
                                <button type="submit" class="bouton-maj">OK</button>
                            </form>
                        </td>
                        <td><?= $formaterPrix($ligne['sousTotal']) ?></td>
                        <td>
                            <form method="post" action="controleurFrontal.php?controleur=panier&action=retirer">
                                <input type="hidden" name="idManga" value="<?= $id ?>">
                                <button type="submit" class="bouton-retirer">Retirer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="panier-total">Total : <?= $formaterPrix($total) ?></p>

        <?php if (\App\Manga\Lib\ConnexionUtilisateur::estConnecte()): ?>
            <form method="post" action="controleurFrontal.php?controleur=commande&amp;action=passerCommande" class="panier-total">
                <button type="submit" class="bouton-valider">Valider la commande</button>
            </form>
        <?php else: ?>
            <p class="panier-total">
                <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireConnexion">Connectez-vous pour commander</a>
            </p>
        <?php endif; ?>

        <div class="panier-actions">
            <a class="panier-retour" href="controleurFrontal.php?controleur=manga&action=afficherListe">← Continuer mes achats</a>
            <form method="post" action="controleurFrontal.php?controleur=panier&action=vider">
                <button type="submit" class="bouton-vider">Vider le panier</button>
            </form>
        </div>
    <?php endif; ?>
</section>
