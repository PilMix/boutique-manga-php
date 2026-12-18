<?php
namespace App\Manga\Controleur;

use App\Manga\Lib\MessageFlash;

class ControleurGenerique {
    protected static function afficherVue(string $cheminVue, array $parametres = []): void {
        extract($parametres);
        require __DIR__ . "/../vue/$cheminVue";
    }

    public static function afficherErreur(string $messageErreur = ''): never {
        self::redirigerAvecMessage("danger", $messageErreur, 'manga', 'afficherListe');
    }

    protected static function redirectionVersURL(string $url): never {
        header("Location: $url");
        exit();
    }

    protected static function redirigerVers(string $controleur, string $action, array $parametres = []): never {
        $requete = http_build_query(['controleur' => $controleur, 'action' => $action] + $parametres);
        self::redirectionVersURL("controleurFrontal.php?$requete");
    }

    protected static function redirigerAvecMessage(string $type, string $message, string $controleur, string $action, array $parametres = []): never {
        MessageFlash::ajouter($type, $message);
        self::redirigerVers($controleur, $action, $parametres);
    }
}
