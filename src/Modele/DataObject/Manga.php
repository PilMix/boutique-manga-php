<?php

namespace App\Manga\Modele\DataObject;

use DateTime;

class Manga extends AbstractDataObject {
    private ?int $idManga;
    private string $nom;
    private string $auteur;
    private string $description;
    private string $imageCouverture;
    private float $prix;
    private int $idGenre;
    private string $editeur;
    private DateTime $datePublication;
    private string $isbn;
    private int $stock;

    public function __construct(
        ?int $idManga,
        string $nom,
        string $auteur,
        string $description,
        string $imageCouverture,
        float $prix,
        int $idGenre,
        string $editeur,
        DateTime $datePublication,
        string $isbn,
        int $stock
    ) {
        $this->idManga = $idManga;
        $this->nom = $nom;
        $this->auteur = $auteur;
        $this->description = $description;
        $this->imageCouverture = $imageCouverture;
        $this->prix = $prix;
        $this->idGenre = $idGenre;
        $this->editeur = $editeur;
        $this->datePublication = $datePublication;
        $this->isbn = $isbn;
        $this->stock = $stock;
    }
    public function getIdManga() {
        return $this->idManga;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getAuteur() {
        return $this->auteur;
    }

    public function getDescription() {
        return $this->description;
    }

    public function getImageCouverture() {
        return $this->imageCouverture;
    }

    public function getPrix() {
        return $this->prix;
    }

    public function getIdGenre() {
        return $this->idGenre;
    }

    public function getEditeur() {
        return $this->editeur;
    }
    public function getDatePublication() {
        return $this->datePublication;
    }
    public function getIsbn() {
        return $this->isbn;
    }
    public function getStock() {
        return $this->stock;
    }

    public function setIdManga($idManga) {
        $this->idManga = $idManga;
    }

    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function setAuteur($auteur) {
        $this->auteur = $auteur;
    }

    public function setDescription($description) {
        $this->description = $description;
    }

    public function setImageCouverture($imageCouverture) {
        $this->imageCouverture = $imageCouverture;
    }

    public function setPrix($prix) {
        $this->prix = $prix;
    }
    public function setIdGenre($idGenre) {
        $this->idGenre = $idGenre;
    }
    public function setEditeur($editeur) {
        $this->editeur = $editeur;
    }
    public function setDatePublication($datePublication) {
        $this->datePublication = $datePublication;
    }

    public function setIsbn($isbn) {
        $this->isbn = $isbn;
    }
    public function setStock($stock) {
        $this->stock = $stock;
    }


}