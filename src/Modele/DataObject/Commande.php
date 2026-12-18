<?php

namespace App\Manga\Modele\DataObject;

use DateTime;

class Commande extends AbstractDataObject {
    private ?int $idCommande;
    private DateTime $dateCommande;
    private Utilisateur $utilisateur;
    private float $prixTotal;

    public function __construct(?int $idCommande, DateTime $dateCommande, Utilisateur $utilisateur, float $prixTotal)
    {
        $this->idCommande = $idCommande;
        $this->dateCommande = $dateCommande;
        $this->utilisateur = $utilisateur;
        $this->prixTotal = $prixTotal;
    }

    public function getIdCommande() : ?int {
        return $this->idCommande;
    }

    public function getDateCommande() : DateTime {
        return $this->dateCommande;
    }

        public function getUtilisateur() : Utilisateur {
            return $this->utilisateur;
        }

    public function getPrixTotal() : float {
        return $this->prixTotal;
    }

    public function setPrixTotal(float $prixTotal) {
        $this->prixTotal = $prixTotal;
    }

    public function setDateCommande(DateTime $dateCommande) {
        $this->dateCommande = $dateCommande;
    }

    public function setUtilisateur(Utilisateur $utilisateur) {
        $this->utilisateur = $utilisateur;
    }


    public function setIdCommande(int $idCommande): void
    {
        $this->idCommande = $idCommande;
    }
}