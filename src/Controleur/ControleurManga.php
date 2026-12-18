<?php

namespace App\Manga\Controleur;

use App\Manga\Modele\Repository\GenreRepository;
use App\Manga\Modele\Repository\MangaRepository;
use DateTime;
use Exception;
use PDOException;
use App\Manga\Modele\DataObject\Manga;
use App\Manga\Lib\ConnexionUtilisateur;

class ControleurManga extends ControleurGenerique {
    public static function afficherListe(): void {
        $mangas = new MangaRepository()->recuperer();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Catalogue',
            'cheminCorpsVue' => 'manga/liste.php',
            'mangas' => $mangas,
        ]);
    }

    public static function afficherDetail(): void {
        if (!isset($_GET['idManga'])) {
            self::redirigerAvecMessage("danger", "Aucun manga n'a été indiqué", 'manga', 'afficherListe');
        }

        $manga = new MangaRepository()->recupererParClePrimaire($_GET['idManga']);

        if ($manga === null) {
            self::redirigerAvecMessage("danger", "Ce manga n'existe pas", 'manga', 'afficherListe');
        }

        $genre = new GenreRepository()->recupererParClePrimaire($manga->getIdGenre());

        self::afficherVue('vueGenerale.php', [
            'titre' => $manga->getNom(),
            'cheminCorpsVue' => 'manga/detail.php',
            'manga' => $manga,
            'genre' => $genre,
        ]);
    }

    public static function afficherFormulaireCreation(): void {
        self::verifierAdministrateur();

        $genres = new GenreRepository()->recuperer();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Ajouter un manga',
            'cheminCorpsVue' => 'manga/formulaireCreation.php',
            'genres' => $genres,
        ]);
    }

    public static function afficherFormulaireModifier(): void {
        self::verifierAdministrateur();
        $manga = self::recupererMangaExistant($_GET['idManga'] ?? null);

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Modifier un manga',
            'cheminCorpsVue' => 'manga/formulaireModification.php',
            'manga' => $manga,
            'genres' => new GenreRepository()->recuperer(),
        ]);
    }

    public static function creerDepuisFormulaire(): void {
        self::verifierAdministrateur();

        $manga = self::construireDepuisFormulaire(null, 'afficherFormulaireCreation', []);

        if (!new MangaRepository()->ajouter($manga)) {
            self::redirigerAvecMessage("warning", "Le manga n'a pas pu être ajouté, l'ISBN existe déjà",
                'manga', 'afficherFormulaireCreation');
        }

        self::redirigerAvecMessage("success", "Le manga « {$manga->getNom()} » a bien été ajouté",
            'manga', 'afficherListe');
    }

    public static function mettreAJour(): void {
        self::verifierAdministrateur();
        $idManga = self::recupererMangaExistant($_POST['idManga'] ?? null)->getIdManga();

        $manga = self::construireDepuisFormulaire($idManga, 'afficherFormulaireModifier', ['idManga' => $idManga]);

        if (!new MangaRepository()->mettreAJour($manga)) {
            self::redirigerAvecMessage("warning", "Le manga n'a pas pu être modifié, l'ISBN existe déjà",
                'manga', 'afficherFormulaireModifier', ['idManga' => $idManga]);
        }

        self::redirigerAvecMessage("success", "Le manga « {$manga->getNom()} » a bien été modifié",
            'manga', 'afficherDetail', ['idManga' => $idManga]);
    }

    public static function afficherConfirmationSuppression(): void
    {
        self::verifierAdministrateur();
        $manga = self::recupererMangaExistant($_GET['idManga'] ?? null);

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Supprimer un manga',
            'cheminCorpsVue' => 'manga/confirmationSuppression.php',
            'manga' => $manga,
            'genres' => new GenreRepository()->recuperer(),
        ]);
    }

    public static function supprimer(): void {
        self::verifierAdministrateur();
        $manga = self::recupererMangaExistant($_POST['idManga'] ?? null);

        try {
            new MangaRepository()->supprimer((string) $manga->getIdManga());
        } catch (PDOException $e) {
            self::redirigerAvecMessage("warning", "Ce manga ne peut pas être supprimé car il figure dans une commande",
                'manga', 'afficherDetail', ['idManga' => $manga->getIdManga()]);
        }

        self::redirigerAvecMessage("success", "Le manga « {$manga->getNom()} » a bien été supprimé",
            'manga', 'afficherListe');
    }

    private static function verifierAdministrateur(): void {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            self::redirigerAvecMessage("danger", "Cette action est réservée aux administrateurs",
                'manga', 'afficherListe');
        }
    }

    private static function recupererMangaExistant(?string $idManga): Manga {
        if ($idManga === null || $idManga === '') {
            self::redirigerAvecMessage("danger", "Aucun manga n'a été indiqué", 'manga', 'afficherListe');
        }

        $manga = new MangaRepository()->recupererParClePrimaire((string) (int) $idManga);

        if ($manga === null) {
            self::redirigerAvecMessage("danger", "Ce manga n'existe pas", 'manga', 'afficherListe');
        }
        return $manga;
    }

    private static function construireDepuisFormulaire(?int $idManga, string $actionFormulaire, array $parametres): Manga {
        $champs = ['nom', 'auteur', 'idGenre', 'description', 'imageCouverture',
            'prix', 'editeur', 'datePublication', 'isbn', 'stock'];
        foreach ($champs as $champ) {
            if (!isset($_POST[$champ]) || trim($_POST[$champ]) === '') {
                self::redirigerAvecMessage("warning", "Le champ $champ est obligatoire",
                    'manga', $actionFormulaire, $parametres);
            }
        }

        if (!is_numeric($_POST['prix']) || !ctype_digit($_POST['stock'])) {
            self::redirigerAvecMessage("warning", "Le prix doit être un nombre et le stock un entier positif",
                'manga', $actionFormulaire, $parametres);
        }

        $idGenre = (int) $_POST['idGenre'];
        $prix = (float) $_POST['prix'];
        $stock = (int) $_POST['stock'];

        if ($prix < 0) {
            self::redirigerAvecMessage("warning", "Le prix doit être positif",
                'manga', $actionFormulaire, $parametres);
        }

        if (new GenreRepository()->recupererParClePrimaire((string) $idGenre) === null) {
            self::redirigerAvecMessage("warning", "Genre inconnu",
                'manga', $actionFormulaire, $parametres);
        }

        try {
            $datePublication = new DateTime($_POST['datePublication']);
        } catch (Exception $e) {
            self::redirigerAvecMessage("warning", "Date de publication invalide",
                'manga', $actionFormulaire, $parametres);
        }

        return new Manga(
            $idManga,
            $_POST['nom'],
            $_POST['auteur'],
            $_POST['description'],
            $_POST['imageCouverture'],
            $prix,
            $idGenre,
            $_POST['editeur'],
            $datePublication,
            $_POST['isbn'],
            $stock
        );
    }
}
