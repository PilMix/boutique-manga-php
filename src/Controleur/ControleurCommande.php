<?php

namespace App\Manga\Controleur;

use App\Manga\Lib\ConnexionUtilisateur;
use App\Manga\Lib\Panier;
use App\Manga\Modele\DataObject\Commande;
use App\Manga\Modele\Repository\CommandeRepository;
use App\Manga\Modele\Repository\LigneCommandeRepository;
use App\Manga\Modele\Repository\UtilisateurRepository;
use Exception;
use PDOException;

class ControleurCommande extends ControleurGenerique {

    public static function passerCommande(): void {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::redirigerAvecMessage("warning", "Vous devez être connecté pour passer commande",
                'utilisateur', 'afficherFormulaireConnexion');
        }

        if (Panier::estVide()) {
            self::redirigerAvecMessage("info", "Votre panier est vide", 'panier', 'afficherPanier');
        }

        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire(
            ConnexionUtilisateur::getLoginUtilisateurConnecte()
        );
        if ($utilisateur === null) {
            self::redirigerAvecMessage("danger", "Votre compte est introuvable", 'manga', 'afficherListe');
        }

        try {
            $idCommande = new CommandeRepository()->enregistrerCommande($utilisateur, Panier::lire());
        } catch (PDOException $e) {
            self::redirigerAvecMessage("danger", "La commande n'a pas été enregistrée", 'panier', 'afficherPanier');
        } catch (Exception $e) {
            self::redirigerAvecMessage("warning", $e->getMessage(), 'panier', 'afficherPanier');
        }

        Panier::vider();
        self::redirigerAvecMessage("success", "Votre commande a bien été enregistrée",
            'commande', 'afficherDetail', ['idCommande' => $idCommande]);
    }

    public static function afficherHistorique(): void {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::redirigerAvecMessage("warning", "Vous devez être connecté pour voir vos commandes",
                'utilisateur', 'afficherFormulaireConnexion');
        }

        $commandes = new CommandeRepository()->recupererParLogin(
            ConnexionUtilisateur::getLoginUtilisateurConnecte()
        );

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Mes commandes',
            'cheminCorpsVue' => 'commande/historique.php',
            'commandes' => $commandes,
        ]);
    }

    public static function afficherDetail(): void {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::redirigerAvecMessage("warning", "Vous devez être connecté pour voir vos commandes",
                'utilisateur', 'afficherFormulaireConnexion');
        }

        if (!isset($_GET['idCommande'])) {
            self::redirigerAvecMessage("danger", "Aucune commande n'a été indiquée", 'commande', 'afficherHistorique');
        }

        $commande = new CommandeRepository()->recupererParClePrimaire($_GET['idCommande']);

        if ($commande === null
            || $commande->getUtilisateur()->getLogin() !== ConnexionUtilisateur::getLoginUtilisateurConnecte()) {
            self::redirigerAvecMessage("danger", "Cette commande n'existe pas", 'commande', 'afficherHistorique');
        }

        $details = new LigneCommandeRepository()->recupererDetailsCommande($commande->getIdCommande());

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Commande n°' . $commande->getIdCommande(),
            'cheminCorpsVue' => 'commande/detail.php',
            'commande' => $commande,
            'details' => $details,
        ]);
    }
}
