<?php

namespace App\Manga\Modele\Repository;

use \PDO as PDO;

class ConnexionBaseDeDonnees {

    private static ?ConnexionBaseDeDonnees $instance = null;

    private PDO $pdo;

    private function __construct() {
        $configurationBaseDeDonnees = parse_ini_file(
            __DIR__ . '/../../Configuration/ConfigurationBaseDeDonnees.ini',
            false,
            INI_SCANNER_RAW
        );

        // Démo en ligne : base SQLite (PHP tourne dans le navigateur, sans serveur MariaDB)
        if (!empty($configurationBaseDeDonnees['sqlite'])) {
            $this->pdo = new PDO("sqlite:" . $configurationBaseDeDonnees['sqlite']);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->exec("PRAGMA foreign_keys = ON");
            return;
        }

        $nomHote = $configurationBaseDeDonnees['nomHote'];
        $port = $configurationBaseDeDonnees['port'];
        $nomBaseDeDonnees = $configurationBaseDeDonnees['nomBaseDeDonnees'];
        $login = $configurationBaseDeDonnees['login'];
        $motDePasse = $configurationBaseDeDonnees['motDePasse'];

        $this->pdo = new PDO(
            "mysql:host=$nomHote;port=$port;dbname=$nomBaseDeDonnees;charset=utf8mb4",
            $login,
            $motDePasse
        );

        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    private static function getInstance(): ConnexionBaseDeDonnees {
        if (is_null(ConnexionBaseDeDonnees::$instance)) {
            ConnexionBaseDeDonnees::$instance = new ConnexionBaseDeDonnees();
        }

        return ConnexionBaseDeDonnees::$instance;
    }

    public static function getPdo(): PDO {
        return ConnexionBaseDeDonnees::getInstance()->pdo;
    }
}
