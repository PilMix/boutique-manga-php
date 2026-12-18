<?php ?>

<section class="commande-carte">
    <div class="commande-entete">
        <h1>Mes commandes</h1>
    </div>

    <?php if (empty($commandes)): ?>
        <p class="commande-vide">Vous n'avez pas encore passé de commande.</p>
        <a class="lien-retour" href="controleurFrontal.php?controleur=manga&amp;action=afficherListe">← Parcourir le catalogue</a>
    <?php else: ?>
        <table class="table-commande">
            <thead>
            <tr>
                <th>N°</th>
                <th>Date</th>
                <th class="nombre">Total</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($commandes as $commande): ?>
                <tr>
                    <td>Commande n°<?= $commande->getIdCommande() ?></td>
                    <td><?= $commande->getDateCommande()->format('d/m/Y à H:i') ?></td>
                    <td class="nombre"><?= number_format($commande->getPrixTotal(), 2, ',', ' ') ?> €</td>
                    <td class="nombre">
                        <a class="lien-detail" href="controleurFrontal.php?controleur=commande&amp;action=afficherDetail&amp;idCommande=<?= rawurlencode($commande->getIdCommande()) ?>">Voir le détail</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>