<?php

namespace App\Manga\Modele\HTTP;

use Exception;

class Session {
    private static ?Session $instance = null;

    /**
    * @throws Exception
    */
    private function __construct() {
        if (session_start() === false) {
            throw new Exception("La session n'a pas réussi à démarrer.");
        }
    }

    public static function getInstance(): Session {
        if (is_null(Session::$instance)) {
            Session::$instance = new Session();
            Session::$instance->verifierDerniereActivite();
        }
        return Session::$instance;
    }

    public function contient(string $nom): bool {
        return isset($_SESSION[$nom]);
    }

    public function enregistrer(string $nom, mixed $valeur): void {
        $_SESSION[$nom] = $valeur;
    }

    public function lire(string $nom): mixed {
        if ($this->contient($nom)) {
            return $_SESSION[$nom];
        }
        return null;
    }

    public function supprimer(string $nom): void {
        unset($_SESSION[$nom]);
    }

    public function detruire() : void {
        Cookie::supprimer(session_name(), "/"); // supprime le cookie de session
        session_unset();     // vide $_SESSION, equivalent à $_SESSION = []
        session_destroy();   // supprime les données de session stockées
        Session::$instance = null;
    }

    public function verifierDerniereActivite(): void {
        $configSite = parse_ini_file(__DIR__ . '/../../Configuration/ConfigurationSite.ini');
        $dureeExpiration = (int) $configSite['duree_expiration'];

        if ($dureeExpiration === 0) {
            return;
        }

        if (isset($_SESSION['derniere_activite']) && (time() - $_SESSION['derniere_activite'] > $dureeExpiration)) {
            session_unset();
        }

        $_SESSION['derniere_activite'] = time();
    }
}