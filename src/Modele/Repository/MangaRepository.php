<?php

namespace App\Manga\Modele\Repository;

use App\Manga\Modele\DataObject\AbstractDataObject;
use App\Manga\Modele\DataObject\Manga;
use DateTime;

class MangaRepository extends AbstractRepository {

    protected function getNomTable(): string {
        return 'p_manga';
    }

    protected function getNomClePrimaire(): string {
        return 'idManga';
    }

    protected function getNomsColonnes(): array {
        return [
            'idManga', 'nom', 'auteur', 'description', 'imageCouverture',
            'prix', 'idGenre', 'editeur', 'datePublication', 'isbn', 'stock'
        ];
    }

    protected function construireDepuisTableauSQL(array $mangaFormatTableau): Manga {
        return new Manga(
            $mangaFormatTableau['idManga'],
            $mangaFormatTableau['nom'],
            $mangaFormatTableau['auteur'],
            $mangaFormatTableau['description'],
            $mangaFormatTableau['imageCouverture'],
            (float) $mangaFormatTableau['prix'],
            $mangaFormatTableau['idGenre'],
            $mangaFormatTableau['editeur'],
            new DateTime($mangaFormatTableau['datePublication']),
            $mangaFormatTableau['isbn'],
            $mangaFormatTableau['stock']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $manga): array {
        return [
            'idMangaTag' => $manga->getIdManga(),
            'nomTag' => $manga->getNom(),
            'auteurTag' => $manga->getAuteur(),
            'descriptionTag' => $manga->getDescription(),
            'imageCouvertureTag' => $manga->getImageCouverture(),
            'prixTag' => $manga->getPrix(),
            'idGenreTag' => $manga->getIdGenre(),
            'editeurTag' => $manga->getEditeur(),
            'datePublicationTag' => $manga->getDatePublication()->format('Y-m-d'),
            'isbnTag' => $manga->getIsbn(),
            'stockTag' => $manga->getStock(),
        ];
    }
}