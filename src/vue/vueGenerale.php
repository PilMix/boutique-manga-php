<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <?php /** @var string $titre */ ?>
        <title><?= htmlspecialchars($titre) ?></title>
        <link rel="stylesheet" href="../ressources/css/navstyle.css">
        <link rel="stylesheet" href="../ressources/css/Admin.css">
    </head>

    <body>
        <header>
            <nav>
                <a class="logo" href="controleurFrontal.php">Site Manga</a>
                <div class="nav-liens">
                    <a href="controleurFrontal.php?controleur=manga&amp;action=afficherListe">Catalogue</a>
                    <a href="controleurFrontal.php?controleur=panier&amp;action=afficherPanier">Panier (<?= \App\Manga\Lib\Panier::nombreArticles() ?>)</a>

                    <?php if (\App\Manga\Lib\ConnexionUtilisateur::estConnecte()): ?>

                        <?php if (\App\Manga\Lib\ConnexionUtilisateur::estAdministrateur()): ?>
                            <details class="menu-deroulant" name="menu-nav">
                                <summary>Administration</summary>
                                <div class="menu-contenu">
                                    <a href="controleurFrontal.php?controleur=manga&amp;action=afficherFormulaireCreation">Ajouter un manga</a>
                                    <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherListe">Gestion des comptes</a>
                                </div>
                            </details>
                        <?php endif; ?>

                        <details class="menu-deroulant" name="menu-nav">
                            <summary><?= htmlspecialchars(\App\Manga\Lib\ConnexionUtilisateur::getLoginUtilisateurConnecte()) ?></summary>
                            <div class="menu-contenu">
                                <a href="controleurFrontal.php?controleur=commande&amp;action=afficherHistorique">Mes commandes</a>
                                <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherCompte">Mon compte</a>
                                <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireMiseAJour">Modifier mes informations</a>
                                <a class="deconnexion" href="controleurFrontal.php?controleur=utilisateur&amp;action=deconnecter">Se déconnecter</a>
                            </div>
                        </details>

                    <?php else: ?>
                        <a href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireConnexion">Connexion</a>
                        <a class="bouton-nav" href="controleurFrontal.php?controleur=utilisateur&amp;action=afficherFormulaireCreation">Créer un compte</a>
                    <?php endif; ?>
                </div>
            </nav>
        </header>

        <main>
            <?php foreach (\App\Manga\Lib\MessageFlash::lireTousMessages() as $type => $messagesFlash): ?>
                <?php foreach ($messagesFlash as $messageFlash): ?>
                    <div class="alert alert-<?= $type ?>"><?= htmlspecialchars($messageFlash) ?></div>
                <?php endforeach; ?>
            <?php endforeach; ?>

            <?php
            /** @var string $cheminCorpsVue */
            require __DIR__ . "/{$cheminCorpsVue}";
            ?>
        </main>

        <footer>
            <p>Site de vente de Mangas</p>
        </footer>
    </body>
</html>