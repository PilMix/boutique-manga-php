<?php

namespace App\Manga\Controleur;

use App\Manga\Lib\Panier;
use App\Manga\Modele\DataObject\Manga;
use App\Manga\Modele\Repository\MangaRepository;

class ControleurPanier extends ControleurGenerique {

    public static function afficherPanier(): void {
        $repository = new MangaRepository();
        $lignes = [];
        $total = 0.0;

        foreach (Panier::lire() as $idManga => $quantite) {
            $manga = $repository->recupererParClePrimaire((string) $idManga);

            if ($manga === null) {
                Panier::retirer($idManga);
                continue;
            }

            $sousTotal = $manga->getPrix() * $quantite;
            $total += $sousTotal;
            $lignes[] = [
                'manga' => $manga,
                'quantite' => $quantite,
                'sousTotal' => $sousTotal,
            ];
        }

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Mon panier',
            'cheminCorpsVue' => 'panier/panier.php',
            'lignes' => $lignes,
            'total' => $total,
        ]);
    }

    public static function ajouter(): void {
        $manga = self::recupererMangaDepuisPost();

        $quantite = max(1, (int) ($_POST['quantite'] ?? 1));
        $dejaDansPanier = Panier::getQuantite($manga->getIdManga());

        if ($dejaDansPanier + $quantite > $manga->getStock()) {
            self::redirigerAvecMessage("warning",
                "Stock insuffisant pour « {$manga->getNom()} » "
                . "(stock : {$manga->getStock()}, déjà dans le panier : $dejaDansPanier)",
                'manga', 'afficherDetail', ['idManga' => $manga->getIdManga()]);
        }

        Panier::ajouter($manga->getIdManga(), $quantite);
        self::redirigerAvecMessage("success", "« {$manga->getNom()} » a été ajouté au panier", 'panier', 'afficherPanier');
    }

    public static function modifierQuantite(): void {
        $manga = self::recupererMangaDepuisPost();

        $quantite = (int) ($_POST['quantite'] ?? 0);

        if ($quantite > $manga->getStock()) {
            self::redirigerAvecMessage("warning",
                "Stock insuffisant pour « {$manga->getNom()} » (stock : {$manga->getStock()})",
                'panier', 'afficherPanier');
        }

        Panier::modifierQuantite($manga->getIdManga(), $quantite);

        if ($quantite <= 0) {
            self::redirigerAvecMessage("success", "« {$manga->getNom()} » a été retiré du panier", 'panier', 'afficherPanier');
        }
        self::redirigerAvecMessage("success", "La quantité de « {$manga->getNom()} » a été mise à jour", 'panier', 'afficherPanier');
    }

    public static function retirer(): void {
        $manga = self::recupererMangaDepuisPost();

        Panier::retirer($manga->getIdManga());
        self::redirigerAvecMessage("success", "« {$manga->getNom()} » a été retiré du panier", 'panier', 'afficherPanier');
    }

    public static function vider(): void {
        Panier::vider();
        self::redirigerAvecMessage("success", "Votre panier a été vidé", 'panier', 'afficherPanier');
    }

    private static function recupererMangaDepuisPost(): Manga {
        if (!isset($_POST['idManga'])) {
            self::redirigerAvecMessage("danger", "Aucun manga n'a été indiqué", 'panier', 'afficherPanier');
        }

        $idManga = (int) $_POST['idManga'];
        $manga = new MangaRepository()->recupererParClePrimaire((string) $idManga);

        if ($manga === null) {
            Panier::retirer($idManga);
            self::redirigerAvecMessage("danger", "Ce manga n'existe pas", 'panier', 'afficherPanier');
        }
        return $manga;
    }
}
