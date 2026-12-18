<?php

namespace App\Manga\Modele\Repository;

use App\Manga\Modele\DataObject\AbstractDataObject;
use App\Manga\Modele\DataObject\Utilisateur;

/** @extends AbstractRepository<Utilisateur> */
class UtilisateurRepository extends AbstractRepository {
    protected function getNomTable(): string {
        return 'p_utilisateur';
    }

    protected function getNomClePrimaire(): string {
        return 'login';
    }

    /** @return string[] */
    protected function getNomsColonnes(): array {
        return ['login', 'nom', 'prenom', 'email', 'mdpHache', 'emailAValider', 'nonce', 'estAdmin'];
    }

    protected function construireDepuisTableauSQL(array $utilisateurFormatTableau): Utilisateur {
        return new Utilisateur(
            $utilisateurFormatTableau['login'],
            $utilisateurFormatTableau['nom'],
            $utilisateurFormatTableau['prenom'],
            $utilisateurFormatTableau['email'],
            $utilisateurFormatTableau['mdpHache'],
            (bool) $utilisateurFormatTableau['emailAValider'],
            $utilisateurFormatTableau['nonce'],
            (bool) $utilisateurFormatTableau['estAdmin']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $utilisateur): array {
        /** @var Utilisateur $utilisateur */
        return [
            'loginTag' => $utilisateur->getLogin(),
            'nomTag' => $utilisateur->getNom(),
            'prenomTag' => $utilisateur->getPrenom(),
            'emailTag' => $utilisateur->getEmail(),
            'mdpHacheTag' => $utilisateur->getMdpHache(),
            'emailAValiderTag' => (int) $utilisateur->getEmailAValider(),
            'nonceTag' => $utilisateur->getNonce(),
            'estAdminTag' => (int) $utilisateur->getEstAdmin()
        ];
    }
}
