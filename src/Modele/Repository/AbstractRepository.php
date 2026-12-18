<?php

namespace App\Manga\Modele\Repository;

use App\Manga\Modele\DataObject\AbstractDataObject;
use PDOException;

/** @template T of AbstractDataObject */
abstract class AbstractRepository {
    protected abstract function getNomTable(): string;

    protected abstract function getNomClePrimaire(): string;

    /** @return string[] */
    protected abstract function getNomsColonnes(): array;

    /** @return T */
    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject;

    /**
     * @param T $objet
     * @return array<string, mixed>
     */
    protected abstract function formatTableauSQL(AbstractDataObject $objet): array;

    /** @return array<T> */
    public function recuperer(): array {
        $nomTable = $this->getNomTable();
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query("SELECT * FROM $nomTable");

        $objets = [];
        foreach ($pdoStatement as $objetFormatTableau) {
            $objets[] = $this->construireDepuisTableauSQL($objetFormatTableau);
        }

        return $objets;
    }

    /** @return T|null */
    public function recupererParClePrimaire(string $valeurClePrimaire): ?AbstractDataObject {
        $nomTable = $this->getNomTable();
        $nomClePrimaire = $this->getNomClePrimaire();

        $sql = "SELECT * FROM $nomTable WHERE $nomClePrimaire = :clePrimaireTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(["clePrimaireTag" => $valeurClePrimaire]);

        $objetFormatTableau = $pdoStatement->fetch();
        if ($objetFormatTableau === false) {
            return null;
        }

        return $this->construireDepuisTableauSQL($objetFormatTableau);
    }

    public function supprimer(string $valeurClePrimaire): bool {
        $nomTable = $this->getNomTable();
        $nomClePrimaire = $this->getNomClePrimaire();

        $sql = "DELETE FROM $nomTable WHERE $nomClePrimaire = :clePrimaireTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(["clePrimaireTag" => $valeurClePrimaire]);

        return $pdoStatement->rowCount() > 0;
    }

    /** @param T $objet */
    public function ajouter(AbstractDataObject $objet): bool {
        $nomTable = $this->getNomTable();
        $nomsColonnes = $this->getNomsColonnes();

        $nomsColonnesSQL = join(', ', $nomsColonnes);
        $tagsSQL = join(', ', array_map(
            fn(string $nomColonne): string => ':' . $nomColonne . 'Tag',
            $nomsColonnes
        ));

        $sql = "INSERT INTO $nomTable ($nomsColonnesSQL) VALUES ($tagsSQL)";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        try {
            $pdoStatement->execute($this->formatTableauSQL($objet));
        } catch (PDOException $exception) {
            return false;
        }

        return true;
    }

    /** @param T $objet */
    public function mettreAJour(AbstractDataObject $objet): bool {
        $nomTable = $this->getNomTable();
        $nomClePrimaire = $this->getNomClePrimaire();
        $nomsColonnes = $this->getNomsColonnes();

        $affectations = join(', ', array_map(
            fn(string $nomColonne): string => "$nomColonne = :{$nomColonne}Tag",
            $nomsColonnes
        ));

        $sql = "UPDATE $nomTable SET $affectations WHERE $nomClePrimaire = :{$nomClePrimaire}Tag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);

        try {
            $pdoStatement->execute($this->formatTableauSQL($objet));
        } catch (PDOException $exception) {
            return false;
        }

        return true;
    }
}
