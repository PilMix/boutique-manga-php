<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

use App\Manga\Controleur\ControleurGenerique;

$chargeurDeClasse = new App\Manga\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
$chargeurDeClasse->addNamespace('App\Manga', __DIR__ . '/../src');
\App\Manga\Modele\HTTP\Session::getInstance();

$action = $_GET['action'] ?? 'afficherListe';
$controleur = $_GET['controleur'] ?? 'manga';

$nomDeClasseControleur = 'App\\Manga\\Controleur\\Controleur' . ucfirst($controleur);

if (!class_exists($nomDeClasseControleur)) {
    ControleurGenerique::afficherErreur("Le contrôleur $controleur n'existe pas");
    return;
}

$methodesControleur = get_class_methods($nomDeClasseControleur);

if (!in_array($action, $methodesControleur, true)) {
    ControleurGenerique::afficherErreur("L'action $action n'existe pas");
    return;
}

$nomDeClasseControleur::$action();