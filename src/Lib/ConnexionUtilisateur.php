<?php

namespace App\Manga\Lib;

use App\Manga\Modele\HTTP\Session;
use App\Manga\Modele\Repository\UtilisateurRepository;

class ConnexionUtilisateur {
    private static string $cleConnexion = "_utilisateurConnecte";

    public static function connecter(string $loginUtilisateur): void {
        Session::getInstance()->enregistrer(self::$cleConnexion, $loginUtilisateur);
        session_regenerate_id(true); // évite le vol de session
    }

    public static function estConnecte(): bool {
        return Session::getInstance()->contient(self::$cleConnexion);
    }

    public static function deconnecter(): void {
        Session::getInstance()->supprimer(self::$cleConnexion);
    }

    public static function getLoginUtilisateurConnecte(): ?string {
        return Session::getInstance()->lire(self::$cleConnexion);
    }

    public static function estAdministrateur(): bool {
        if (!self::estConnecte()) {
            return false;
        }

        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire(self::getLoginUtilisateurConnecte());
        return $utilisateur !== null && $utilisateur->getEstAdmin();
    }

    public static function estUtilisateur(string $login): bool {
        return self::estConnecte() && self::getLoginUtilisateurConnecte() === $login;
    }
}