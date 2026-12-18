<?php

namespace App\Manga\Modele\Repository;

use App\Manga\Modele\DataObject\AbstractDataObject;
use App\Manga\Modele\DataObject\LigneCommande;

class LigneCommandeRepository extends AbstractRepository {
    protected function getNomTable(): string {
        return 'p_ligne_commande';
    }

    protected function getNomClePrimaire(): string {
        return 'idCommande';
    }

    protected function getNomsColonnes(): array {
        return ['idCommande', 'idManga', 'quantite', 'prixUnitaire'];
    }

    protected function construireDepuisTableauSQL(array $ligneFormatTableau): LigneCommande {
        return new LigneCommande(
            $ligneFormatTableau['idCommande'],
            $ligneFormatTableau['idManga'],
            $ligneFormatTableau['quantite'],
            (float) $ligneFormatTableau['prixUnitaire']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $ligne): array {
        return [
            'idCommandeTag' => $ligne->getIdCommande(),
            'idMangaTag' => $ligne->getIdManga(),
            'quantiteTag' => $ligne->getQuantite(),
            'prixUnitaireTag' => $ligne->getPrixUnitaire(),
        ];
    }

    public function recupererDetailsCommande(int $idCommande): array {
        $sql = "SELECT lc.idCommande, lc.idManga, lc.quantite, lc.prixUnitaire,
                       m.nom AS nomManga, m.imageCouverture
                FROM p_ligne_commande lc
                INNER JOIN p_manga m ON m.idManga = lc.idManga
                WHERE lc.idCommande = :idCommandeTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['idCommandeTag' => $idCommande]);

        $details = [];
        foreach ($pdoStatement as $ligneFormatTableau) {
            $details[] = [
                'ligne' => $this->construireDepuisTableauSQL($ligneFormatTableau),
                'nomManga' => $ligneFormatTableau['nomManga'],
                'imageCouverture' => $ligneFormatTableau['imageCouverture'],
            ];
        }
        return $details;
    }

}