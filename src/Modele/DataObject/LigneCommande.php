<?php

namespace App\Manga\Modele\DataObject;

class LigneCommande extends AbstractDataObject {
    private int $idCommande;
    private int $idManga;
    private int $quantite;
    private float $prixUnitaire;

    public function __construct(int $idCommande, int $idManga, int $quantite, float $prixUnitaire)
    {
        $this->idCommande = $idCommande;
        $this->idManga = $idManga;
        $this->quantite = $quantite;
        $this->prixUnitaire = $prixUnitaire;
    }

    public function getIdCommande() : int {
        return $this->idCommande;
    }
    public function getIdManga() : int {
        return $this->idManga;
    }

    public function getQuantite() : int {
        return $this->quantite;
    }
    public function getPrixUnitaire() : float {
        return $this->prixUnitaire;
    }

    public function setIdCommande(int $idCommande) {
        $this->idCommande = $idCommande;
    }

    public function setIdManga(int $idManga) {
        $this->idManga = $idManga;
    }

    public function setQuantite(int $quantite) {
        $this->quantite = $quantite;
    }

    public function setPrixUnitaire(float $prixUnitaire) {
        $this->prixUnitaire = $prixUnitaire;
    }


}