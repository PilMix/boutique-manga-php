<?php
/** @var App\Manga\Modele\DataObject\Utilisateur[] $utilisateurs */
use App\Manga\Lib\ConnexionUtilisateur;

$loginConnecte = ConnexionUtilisateur::getLoginUtilisateurConnecte();
?>
<div class="table-carte">
    <h1>Gestion des comptes</h1>

    <?php if (empty($utilisateurs)) : ?>
        <p>Aucun utilisateur.</p>
    <?php else : ?>
        <table class="table-admin">
            <thead>
            <tr>
                <th>Identifiant</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($utilisateurs as $u) :
                $login = $u->getLogin();
                $estMoi = ($login === $loginConnecte);
                ?>
                <tr>
                    <td>
                        <a href="controleurFrontal.php?controleur=utilisateur&action=afficherDetail&login=<?= rawurlencode($login) ?>"><?= htmlspecialchars($login) ?></a><?= $estMoi ? ' (vous)' : '' ?>
                    </td>
                    <td><?= htmlspecialchars($u->getPrenom() . ' ' . $u->getNom()) ?></td>
                    <td>
                        <?= htmlspecialchars($u->getEmail()) ?>
                        <?php if ($u->getEmailAValider()) : ?>
                            <span class="etiquette attente">non validé</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($u->getEstAdmin()) : ?>
                            <span class="etiquette admin">Admin</span>
                        <?php else : ?>
                            <span class="etiquette client">Client</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!$estMoi) : ?>
                            <div class="admin-actions">
                                <form method="post" action="controleurFrontal.php?controleur=utilisateur&action=modifierRole">
                                    <input type="hidden" name="login" value="<?= htmlspecialchars($login) ?>">
                                    <input type="hidden" name="estAdmin" value="<?= $u->getEstAdmin() ? '0' : '1' ?>">
                                    <button type="submit" class="bouton-admin secondaire">
                                        <?= $u->getEstAdmin() ? 'Retirer admin' : 'Rendre admin' ?>
                                    </button>
                                </form>

                                <form method="post" action="controleurFrontal.php?controleur=utilisateur&action=supprimerParAdmin"
                                      onsubmit="return confirm('Supprimer le compte <?= htmlspecialchars($login, ENT_QUOTES) ?> ?');">
                                    <input type="hidden" name="login" value="<?= htmlspecialchars($login) ?>">
                                    <button type="submit" class="bouton-admin danger">Supprimer</button>
                                </form>
                            </div>
                        <?php else : ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
