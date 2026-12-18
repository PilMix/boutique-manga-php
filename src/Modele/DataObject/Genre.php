<?php

namespace App\Manga\Modele\DataObject;
class Genre extends AbstractDataObject {

    public function __construct(
        private ?int $idGenre,
        private string $nomGenre
    ) {}

    public function getIdGenre(): ?int {
        return $this->idGenre;
    }

    public function getNomGenre(): string {
        return $this->nomGenre;
    }
}