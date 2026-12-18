<?php

namespace App\Manga\Modele\Repository;

use App\Manga\Modele\DataObject\AbstractDataObject;
use App\Manga\Modele\DataObject\Commande;
use App\Manga\Modele\DataObject\LigneCommande;
use App\Manga\Modele\DataObject\Utilisateur;
use DateTime;
use Exception;
use PDO;

class CommandeRepository extends AbstractRepository {
    protected function getNomTable(): string {
        return 'p_commande';
    }

    protected function getNomClePrimaire(): string {
        return 'idCommande';
    }

    protected function getNomsColonnes(): array {
        return [
            'idCommande', 'dateCommande', 'login', 'prixTotal'
        ];
    }

    protected function construireDepuisTableauSQL(array $commandeFormatTableau): Commande {
        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire($commandeFormatTableau['login']);

        return new Commande(
            $commandeFormatTableau['idCommande'],
            new DateTime($commandeFormatTableau['dateCommande']),
            $utilisateur,
            (float) $commandeFormatTableau['prixTotal']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $commande): array {
        return [
            'idCommandeTag' => $commande->getIdCommande(),
            'dateCommandeTag' => $commande->getDateCommande()->format('Y-m-d H:i:s'),
            'loginTag' => $commande->getUtilisateur()->getLogin(),
            'prixTotalTag' => $commande->getPrixTotal(),
        ];
    }

    public function recupererParLogin(string $login): array {
        $sql = "SELECT * FROM p_commande WHERE login = :loginTag ORDER BY dateCommande DESC";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(['loginTag' => $login]);

        $commandes = [];
        foreach ($pdoStatement as $commandeFormatTableau) {
            $commandes[] = $this->construireDepuisTableauSQL($commandeFormatTableau);
        }
        return $commandes;
    }

    public function enregistrerCommande(Utilisateur $utilisateur, array $panier): int {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $mangaRepository = new MangaRepository();

        $pdo->beginTransaction();

        try {
            $lignes = [];
            $total = 0.0;

            foreach ($panier as $idManga => $quantite) {
                $manga = $mangaRepository->recupererParClePrimaire((string) $idManga);
                if ($manga === null) {
                    throw new Exception("Un manga de votre panier n'existe pas");
                }
                $lignes[] = ['manga' => $manga, 'quantite' => (int) $quantite];
                $total += $manga->getPrix() * $quantite;
            }

            $sqlStock = "UPDATE p_manga SET stock = stock - :quantiteTag
                         WHERE idManga = :idMangaTag AND stock >= :quantiteMinTag";
            $pdoStatementStock = $pdo->prepare($sqlStock);

            foreach ($lignes as $ligne) {
                $pdoStatementStock->execute([
                    'quantiteTag' => $ligne['quantite'],
                    'quantiteMinTag' => $ligne['quantite'],
                    'idMangaTag' => $ligne['manga']->getIdManga(),
                ]);
                if ($pdoStatementStock->rowCount() === 0) {
                    throw new Exception("Stock insuffisant pour « " . $ligne['manga']->getNom() . " »");
                }
            }

            $commande = new Commande(null, new DateTime(), $utilisateur, round($total, 2));
            if (!$this->ajouter($commande)) {
                throw new Exception("La commande n'a pas pu être créée");
            }
            $idCommande = (int) $pdo->lastInsertId();

            $ligneRepository = new LigneCommandeRepository();
            foreach ($lignes as $ligne) {
                $ligneCommande = new LigneCommande(
                    $idCommande,
                    $ligne['manga']->getIdManga(),
                    $ligne['quantite'],
                    $ligne['manga']->getPrix()
                );
                if (!$ligneRepository->ajouter($ligneCommande)) {
                    throw new Exception("Une ligne de la commande n'a pas pu être créée");
                }
            }

            $pdo->commit();
            return $idCommande;

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}