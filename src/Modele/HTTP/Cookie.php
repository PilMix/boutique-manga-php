<?php
namespace App\Manga\Modele\HTTP;

class Cookie {

    public static function enregistrer(string $cle, mixed $valeur, ?int $dureeExpiration = null): void {
        $valeurTexte = serialize($valeur);
        $expiration = ($dureeExpiration === null) ? 0 : time() + $dureeExpiration;
        setcookie($cle, $valeurTexte, $expiration);
    }

    public static function lire(string $cle): mixed {
        if (self::contient($cle)) {
            return unserialize($_COOKIE[$cle]);
        }
        return null;
    }

    public static function contient(string $cle): bool {
        return isset($_COOKIE[$cle]);
    }

    public static function supprimer(string $cle, string $path = "") : void {
        unset($_COOKIE[$cle]);
        setcookie($cle, "", ["expires" => 1, "path" => $path]);
    }
}