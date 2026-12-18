<?php

namespace App\Manga\Modele\Repository;

use App\Manga\Modele\DataObject\AbstractDataObject;
use App\Manga\Modele\DataObject\Genre;

class GenreRepository extends AbstractRepository {

    protected function getNomTable(): string {
        return 'p_genre';
    }

    protected function getNomClePrimaire(): string {
        return 'idGenre';
    }

    protected function getNomsColonnes(): array {
        return ['idGenre', 'nomGenre'];
    }

    protected function construireDepuisTableauSQL(array $genreFormatTableau): Genre {
        return new Genre(
            $genreFormatTableau['idGenre'],
            $genreFormatTableau['nomGenre']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $genre): array {
        return [
            'idGenreTag' => $genre->getIdGenre(),
            'nomGenreTag' => $genre->getNomGenre(),
        ];
    }
}