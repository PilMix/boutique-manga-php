<?php

namespace App\Manga\Lib;

use App\Manga\Modele\DataObject\Utilisateur;
use App\Manga\Modele\Repository\UtilisateurRepository;

class VerificationEmail {
    public static function envoiEmailValidation(Utilisateur $utilisateur): bool {
        $lienValidation = self::getURLAbsolue() . '?' . http_build_query([
            'controleur' => 'utilisateur',
            'action' => 'validerEmail',
            'login' => $utilisateur->getLogin(),
            'nonce' => $utilisateur->getNonce(),
        ]);

        $prenom = htmlspecialchars($utilisateur->getPrenom());
        $lienHTML = htmlspecialchars($lienValidation);
        $corpsEmail = "<p>Bonjour $prenom,</p>"
            . "<p>Cliquez sur le lien suivant pour activer votre compte sur Site Manga :</p>"
            . "<p><a href=\"$lienHTML\">Activer mon compte</a></p>";

        $sujet = '=?UTF-8?B?' . base64_encode("Activation de votre compte Site Manga") . '?=';
        $entetes = "MIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8";

        return mail($utilisateur->getEmail(), $sujet, $corpsEmail, $entetes);
    }

    public static function traiterEmailValidation(string $login, string $nonce): bool {
        $repository = new UtilisateurRepository();
        /** @var Utilisateur|null $utilisateur */
        $utilisateur = $repository->recupererParClePrimaire($login);

        if ($utilisateur === null
            || self::aValideEmail($utilisateur)
            || $utilisateur->getNonce() === null
            || !hash_equals($utilisateur->getNonce(), $nonce)) {
            return false;
        }

        $utilisateur->setEmailAValider(false);
        $utilisateur->setNonce(null);
        return $repository->mettreAJour($utilisateur);
    }

    public static function aValideEmail(Utilisateur $utilisateur): bool {
        return !$utilisateur->getEmailAValider();
    }

    public static function genererNonce(): string {
        return bin2hex(random_bytes(16));
    }

    private static function getURLAbsolue(): string {
        $protocole = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
        return "$protocole://{$_SERVER['HTTP_HOST']}{$_SERVER['SCRIPT_NAME']}";
    }
}
