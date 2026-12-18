<?php

namespace App\Manga\Lib;

use App\Manga\Modele\HTTP\Session;

class Panier {
    private static string $clePanier = "_panier";

    public static function lire(): array {
        return Session::getInstance()->lire(self::$clePanier) ?? [];
    }

    private static function enregistrer(array $panier): void {
        Session::getInstance()->enregistrer(self::$clePanier, $panier);
    }

    public static function getQuantite(int $idManga): int {
        return self::lire()[$idManga] ?? 0;
    }

    public static function ajouter(int $idManga, int $quantite = 1): void {
        $panier = self::lire();
        $panier[$idManga] = ($panier[$idManga] ?? 0) + $quantite;
        self::enregistrer($panier);
    }

    public static function modifierQuantite(int $idManga, int $quantite): void {
        $panier = self::lire();
        if ($quantite <= 0) {
            unset($panier[$idManga]);
        } else {
            $panier[$idManga] = $quantite;
        }
        self::enregistrer($panier);
    }

    public static function retirer(int $idManga): void {
        self::modifierQuantite($idManga, 0);
    }

    public static function vider(): void {
        Session::getInstance()->supprimer(self::$clePanier);
    }

    public static function nombreArticles(): int {
        return array_sum(self::lire());
    }

    public static function estVide(): bool {
        return self::lire() === [];
    }
}
