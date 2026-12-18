<?php ?>

<section class="commande-carte">
    <div class="commande-entete">
        <h1>Commande n°<?= $commande->getIdCommande() ?></h1>
        <p class="commande-date">Passée le <?= $commande->getDateCommande()->format('d/m/Y à H:i') ?></p>
    </div>

    <table class="table-commande">
        <thead>
        <tr>
            <th>Manga</th>
            <th class="nombre">Prix unitaire</th>
            <th class="nombre">Quantité</th>
            <th class="nombre">Sous-total</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($details as $detail):
            /** @var App\Manga\Modele\DataObject\LigneCommande $ligne */
            $ligne = $detail['ligne'];
            $nom = htmlspecialchars($detail['nomManga']);
            ?>
            <tr>
                <td>
                    <div class="commande-produit">
                        <img src="../ressources/img/<?= htmlspecialchars($detail['imageCouverture']) ?>"
                             alt="Couverture de <?= $nom ?>">
                        <a href="controleurFrontal.php?controleur=manga&amp;action=afficherDetail&amp;idManga=<?= rawurlencode($ligne->getIdManga()) ?>"><?= $nom ?></a>
                    </div>
                </td>
                <td class="nombre"><?= number_format($ligne->getPrixUnitaire(), 2, ',', ' ') ?> €</td>
                <td class="nombre"><?= $ligne->getQuantite() ?></td>
                <td class="nombre"><?= number_format($ligne->getPrixUnitaire() * $ligne->getQuantite(), 2, ',', ' ') ?> €</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr>
            <td colspan="3">Total</td>
            <td class="nombre"><?= number_format($commande->getPrixTotal(), 2, ',', ' ') ?> €</td>
        </tr>
        </tfoot>
    </table>

    <a class="lien-retour" href="controleurFrontal.php?controleur=commande&amp;action=afficherHistorique">← Mes commandes</a>
</section>