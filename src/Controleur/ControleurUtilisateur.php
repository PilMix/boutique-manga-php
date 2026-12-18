<?php

namespace App\Manga\Controleur;

use App\Manga\Modele\DataObject\Utilisateur;
use App\Manga\Modele\Repository\UtilisateurRepository;
use App\Manga\Modele\HTTP\Session;
use App\Manga\Lib\MotDePasse;
use App\Manga\Lib\ConnexionUtilisateur;
use App\Manga\Lib\VerificationEmail;
use PDOException;

class ControleurUtilisateur extends ControleurGenerique {
    public static function afficherListe(): void {
        self::verifierAdministrateur();

        $utilisateurs = new UtilisateurRepository()->recuperer();
        self::afficherVue('vueGenerale.php', [
            'titre' => 'Gestion des comptes',
            'cheminCorpsVue' => 'utilisateur/listeAdmin.php',
            'utilisateurs' => $utilisateurs,
        ]);
    }

    public static function afficherDetail(): void {
        if (!isset($_GET['login'])) {
            self::redirigerAvecMessage("danger", "Aucun login n'a été fourni", 'manga', 'afficherListe');
        }

        $login = $_GET['login'];

        if (!self::peutAccederAuCompte($login)) {
            self::redirigerAvecMessage("danger", "Vous n'avez pas accès à ce compte", 'manga', 'afficherListe');
        }

        $utilisateur = self::recupererUtilisateurExistant($login);

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Détail utilisateur',
            'cheminCorpsVue' => 'utilisateur/informationsutilisateur.php',
            'utilisateur' => $utilisateur,
        ]);
    }

    public static function afficherFormulaireCreation(): void {
        self::verifierNonConnecte();

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Création utilisateur',
            'cheminCorpsVue' => 'utilisateur/formulaireInscription.php',
        ]);
    }

    public static function creerDepuisFormulaire(): void {
        self::verifierNonConnecte();

        foreach (['login', 'nom', 'prenom', 'email', 'mdp', 'mdp2'] as $champ) {
            if (empty($_POST[$champ])) {
                self::redirigerVersInscription("Tous les champs sont obligatoires");
            }
        }

        if ($_POST['mdp'] !== $_POST['mdp2']) {
            self::redirigerVersInscription("Les deux mots de passe ne correspondent pas");
        }

        if (strlen($_POST['mdp']) < 8) {
            self::redirigerVersInscription("Le mot de passe doit contenir au moins 8 caractères");
        }

        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            self::redirigerVersInscription("L'adresse email n'est pas valide");
        }

        $utilisateur = self::construireDepuisFormulaire($_POST);
        if (!new UtilisateurRepository()->ajouter($utilisateur)) {
            self::redirigerVersInscription("Ce login ou cette adresse email est déjà utilisé");
        }

        if (!VerificationEmail::envoiEmailValidation($utilisateur)) {
            self::redirigerAvecMessage("warning", "Votre compte a été créé, mais l'email d'activation n'a pas pu être envoyé",
                'manga', 'afficherListe');
        }

        self::redirigerAvecMessage("success",
            "Votre compte a bien été créé. Un email d'activation a été envoyé à {$utilisateur->getEmail()}, "
            . "cliquez sur le lien qu'il contient pour pouvoir vous connecter",
            'utilisateur', 'afficherFormulaireConnexion');
    }

    public static function validerEmail(): void {
        if (empty($_GET['login']) || empty($_GET['nonce'])) {
            self::redirigerAvecMessage("danger", "Le lien de validation est incomplet", 'manga', 'afficherListe');
        }

        if (!VerificationEmail::traiterEmailValidation($_GET['login'], $_GET['nonce'])) {
            self::redirigerAvecMessage("danger", "Ce lien de validation n'est pas valide ou a déjà été utilisé",
                'manga', 'afficherListe');
        }

        if (ConnexionUtilisateur::estConnecte()) {
            self::redirigerAvecMessage("success", "Votre adresse email a bien été validée", 'manga', 'afficherListe');
        }

        self::redirigerAvecMessage("success", "Votre adresse email a bien été validée, vous pouvez maintenant vous connecter",
            'utilisateur', 'afficherFormulaireConnexion');
    }

    public static function supprimer(): void {
        if (!isset($_POST['login'])) {
            self::redirigerAvecMessage("danger", "Aucun login n'a été fourni", 'manga', 'afficherListe');
        }

        $login = $_POST['login'];

        if (!self::peutAccederAuCompte($login)) {
            self::redirigerAvecMessage("danger", "Vous n'avez pas le droit de supprimer ce compte", 'manga', 'afficherListe');
        }

        $estSonPropreCompte = ConnexionUtilisateur::estUtilisateur($login);

        try {
            $supprime = new UtilisateurRepository()->supprimer($login);
        } catch (PDOException $e) {
            self::redirigerAvecMessage("warning", "Ce compte possède des commandes, il ne peut pas être supprimé",
                'utilisateur', 'afficherDetail', ['login' => $login]);
        }

        if (!$supprime) {
            self::redirigerAvecMessage("danger", "Le login $login ne correspond à aucun utilisateur", 'manga', 'afficherListe');
        }

        if ($estSonPropreCompte) {
            ConnexionUtilisateur::deconnecter();
            self::redirigerAvecMessage("success", "Votre compte a bien été supprimé", 'manga', 'afficherListe');
        }

        self::redirigerAvecMessage("success", "Le compte $login a bien été supprimé", 'utilisateur', 'afficherListe');
    }

    public static function afficherFormulaireMiseAJour(): void {
        $login = $_GET['login'] ?? ConnexionUtilisateur::getLoginUtilisateurConnecte();

        if ($login === null) {
            self::redirigerAvecMessage("warning", "Vous devez être connecté pour modifier un compte",
                'utilisateur', 'afficherFormulaireConnexion');
        }

        if (!self::peutAccederAuCompte($login)) {
            self::redirigerAvecMessage("danger", "Vous n'avez pas le droit de modifier ce compte", 'manga', 'afficherListe');
        }

        $utilisateur = self::recupererUtilisateurExistant($login);

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Mise à jour utilisateur',
            'cheminCorpsVue' => 'utilisateur/formulaireMiseAJour.php',
            'utilisateur' => $utilisateur,
        ]);
    }

    public static function mettreAJour(): void {
        if (empty($_POST['login'])) {
            self::redirigerAvecMessage("danger", "Aucun login n'a été fourni", 'manga', 'afficherListe');
        }

        $login = $_POST['login'];

        if (!self::peutAccederAuCompte($login)) {
            self::redirigerAvecMessage("danger", "Vous n'avez pas le droit de modifier ce compte", 'manga', 'afficherListe');
        }

        foreach (['nom', 'prenom', 'email'] as $champ) {
            if (empty($_POST[$champ])) {
                self::redirigerVersMiseAJour($login, "Les champs nom, prénom et email sont obligatoires");
            }
        }

        $repository = new UtilisateurRepository();
        $utilisateur = self::recupererUtilisateurExistant($login);

        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            self::redirigerVersMiseAJour($login, "L'adresse email n'est pas valide");
        }

        if (ConnexionUtilisateur::estUtilisateur($login)
            && (empty($_POST['ancienMdp']) || !MotDePasse::verifier($_POST['ancienMdp'], $utilisateur->getMdpHache()))) {
            self::redirigerVersMiseAJour($login, "L'ancien mot de passe est incorrect");
        }

        $mdpHache = $utilisateur->getMdpHache();
        $emailModifie = $_POST['email'] !== $utilisateur->getEmail();

        if (!empty($_POST['mdp'])) {
            if ($_POST['mdp'] !== ($_POST['mdp2'] ?? '')) {
                self::redirigerVersMiseAJour($login, "Les deux mots de passe ne correspondent pas");
            }

            if (strlen($_POST['mdp']) < 8) {
                self::redirigerVersMiseAJour($login, "Le mot de passe doit contenir au moins 8 caractères");
            }

            $mdpHache = MotDePasse::hacher($_POST['mdp']);
        }

        $utilisateurMisAJour = new Utilisateur(
            $login,
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['email'],
            $mdpHache,
            $emailModifie || $utilisateur->getEmailAValider(),
            $emailModifie ? VerificationEmail::genererNonce() : $utilisateur->getNonce(),
            $utilisateur->getEstAdmin()
        );

        if (!$repository->mettreAJour($utilisateurMisAJour)) {
            self::redirigerVersMiseAJour($login, "Cette adresse email est déjà utilisée");
        }

        if ($emailModifie) {
            if (!VerificationEmail::envoiEmailValidation($utilisateurMisAJour)) {
                self::redirigerAvecMessage("warning",
                    "Le compte $login a été modifié, mais l'email de validation de la nouvelle adresse n'a pas pu être envoyé",
                    'utilisateur', 'afficherDetail', ['login' => $login]);
            }

            self::redirigerAvecMessage("success",
                "Le compte $login a bien été modifié. Un email de validation a été envoyé à {$utilisateurMisAJour->getEmail()}",
                'utilisateur', 'afficherDetail', ['login' => $login]);
        }

        self::redirigerAvecMessage("success", "Le compte $login a bien été modifié",
            'utilisateur', 'afficherDetail', ['login' => $login]);
    }

    private static function construireDepuisFormulaire(array $tableauDonneesFormulaire): Utilisateur {
        return new Utilisateur(
            $tableauDonneesFormulaire['login'],
            $tableauDonneesFormulaire['nom'],
            $tableauDonneesFormulaire['prenom'],
            $tableauDonneesFormulaire['email'],
            MotDePasse::hacher($tableauDonneesFormulaire['mdp']),
            true,
            VerificationEmail::genererNonce(),
            false
        );
    }

    private static function peutAccederAuCompte(string $login): bool {
        return ConnexionUtilisateur::estUtilisateur($login) || ConnexionUtilisateur::estAdministrateur();
    }

    private static function recupererUtilisateurExistant(string $login): Utilisateur {
        /** @var Utilisateur|null $utilisateur */
        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire($login);

        if ($utilisateur === null) {
            self::redirigerAvecMessage("danger", "Le login $login ne correspond à aucun utilisateur", 'manga', 'afficherListe');
        }
        return $utilisateur;
    }

    private static function verifierAdministrateur(): void {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            self::redirigerAvecMessage("danger", "Cette action est réservée aux administrateurs", 'manga', 'afficherListe');
        }
    }

    private static function verifierNonConnecte(): void {
        if (ConnexionUtilisateur::estConnecte()) {
            self::redirigerAvecMessage("info", "Vous êtes déjà connecté", 'manga', 'afficherListe');
        }
    }

    private static function redirigerVersInscription(string $message): never {
        self::redirigerAvecMessage("warning", $message, 'utilisateur', 'afficherFormulaireCreation');
    }

    private static function redirigerVersMiseAJour(string $login, string $message): never {
        self::redirigerAvecMessage("warning", $message, 'utilisateur', 'afficherFormulaireMiseAJour', ['login' => $login]);
    }

    public static function afficherFormulaireConnexion(): void
    {
        self::verifierNonConnecte();

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Connexion',
            'cheminCorpsVue' => 'utilisateur/formulaireConnexion.php',
        ]);
    }

    public static function connecter(): void {
        self::verifierNonConnecte();

        if (empty($_POST['login']) || empty($_POST['mdp'])) {
            self::redirigerAvecMessage("warning", "Login ou mot de passe manquant",
                'utilisateur', 'afficherFormulaireConnexion');
        }

        /** @var Utilisateur|null $utilisateur */
        $utilisateur = new UtilisateurRepository()->recupererParClePrimaire($_POST['login']);

        // même message dans les deux cas : on ne révèle pas si le login existe
        if ($utilisateur === null || !MotDePasse::verifier($_POST['mdp'], $utilisateur->getMdpHache())) {
            self::redirigerAvecMessage("warning", "Login ou mot de passe incorrect",
                'utilisateur', 'afficherFormulaireConnexion');
        }

        if (!VerificationEmail::aValideEmail($utilisateur)) {
            self::redirigerAvecMessage("warning",
                "Vous devez valider votre adresse email avant de vous connecter, "
                . "cliquez sur le lien envoyé à {$utilisateur->getEmail()}",
                'utilisateur', 'afficherFormulaireConnexion');
        }

        ConnexionUtilisateur::connecter($utilisateur->getLogin());
        self::redirigerAvecMessage("success", "Bienvenue " . $utilisateur->getPrenom() . ", vous êtes connecté",
            'manga', 'afficherListe');
    }

    public static function deconnecter(): void {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::redirigerAvecMessage("info", "Vous n'êtes pas connecté", 'manga', 'afficherListe');
        }

        ConnexionUtilisateur::deconnecter();
        self::redirigerAvecMessage("success", "Vous êtes déconnecté", 'manga', 'afficherListe');
    }

    public static function afficherCompte(): void {
        if (!ConnexionUtilisateur::estConnecte()) {
            self::redirigerAvecMessage("warning", "Vous devez être connecté pour accéder à votre compte",
                'utilisateur', 'afficherFormulaireConnexion');
        }

        $utilisateur = self::recupererUtilisateurExistant(ConnexionUtilisateur::getLoginUtilisateurConnecte());

        self::afficherVue('vueGenerale.php', [
            'titre' => 'Mon compte',
            'cheminCorpsVue' => 'utilisateur/informationsutilisateur.php',
            'utilisateur' => $utilisateur,
        ]);
    }

    public static function modifierRole(): void {
        self::verifierAdministrateur();

        if (!isset($_POST['login'], $_POST['estAdmin'])) {
            self::redirigerAvecMessage("danger", "Données manquantes", 'utilisateur', 'afficherListe');
        }

        $login = $_POST['login'];
        if ($login === ConnexionUtilisateur::getLoginUtilisateurConnecte()) {
            self::redirigerAvecMessage("warning", "Vous ne pouvez pas modifier votre propre rôle", 'utilisateur', 'afficherListe');
        }

        $repository = new UtilisateurRepository();
        /** @var Utilisateur|null $utilisateur */
        $utilisateur = $repository->recupererParClePrimaire($login);
        if ($utilisateur === null) {
            self::redirigerAvecMessage("danger", "Utilisateur inexistant", 'utilisateur', 'afficherListe');
        }

        $estAdmin = $_POST['estAdmin'] === '1';
        $utilisateur->setEstAdmin($estAdmin);
        if (!$repository->mettreAJour($utilisateur)) {
            self::redirigerAvecMessage("danger", "Le rôle n'a pas pu être modifié", 'utilisateur', 'afficherListe');
        }

        $message = $estAdmin ? "$login est maintenant administrateur" : "$login n'est plus administrateur";
        self::redirigerAvecMessage("success", $message, 'utilisateur', 'afficherListe');
    }

    public static function supprimerParAdmin(): void {
        self::verifierAdministrateur();

        if (!isset($_POST['login'])) {
            self::redirigerAvecMessage("danger", "Aucun login n'a été fourni", 'utilisateur', 'afficherListe');
        }

        $login = $_POST['login'];

        if ($login === ConnexionUtilisateur::getLoginUtilisateurConnecte()) {
            self::redirigerAvecMessage("warning", "Vous ne pouvez pas supprimer votre propre compte depuis cette page",
                'utilisateur', 'afficherListe');
        }

        try {
            $supprime = new UtilisateurRepository()->supprimer($login);
        } catch (PDOException $e) {
            self::redirigerAvecMessage("warning", "Ce compte possède des commandes, il ne peut pas être supprimé",
                'utilisateur', 'afficherListe');
        }

        if (!$supprime) {
            self::redirigerAvecMessage("danger", "Utilisateur inexistant", 'utilisateur', 'afficherListe');
        }

        self::redirigerAvecMessage("success", "Le compte $login a bien été supprimé", 'utilisateur', 'afficherListe');
    }
}
