<?php

namespace App\Manga\Lib;

class MotDePasse {
    private static string $poivre = "A_REMPLACER_PAR_UNE_CHAINE_SECRETE"; // poivre propre à chaque installation, ne pas versionner la vraie valeur

    public static function hacher(string $mdpClair): string {
        $mdpPoivre = hash_hmac("sha256", $mdpClair, self::$poivre);
        return password_hash($mdpPoivre, PASSWORD_DEFAULT);
    }

    public static function verifier(string $mdpClair, string $mdpHache): bool {
        $mdpPoivre = hash_hmac("sha256", $mdpClair, self::$poivre);
        return password_verify($mdpPoivre, $mdpHache);
    }
}
