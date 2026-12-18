"""Prépare la démo en ligne (GitHub Pages, dossier docs/) : le vrai code PHP du projet,
exécuté dans le navigateur par PHP 8.4 compilé en WebAssembly, avec une base SQLite.

Ce script écrit docs/projet.json (fichiers PHP + SQL chargés dans le PHP du navigateur)
et copie ressources/ (CSS, couvertures). La page hôte (docs/index.html) et docs/hote.js
sont construits par outils/demo-wasm/ (voir son README).

Seules différences avec l'installation sur un serveur, toutes faites ici, sans toucher src/ :
- la base est un fichier SQLite gardé dans le navigateur du visiteur ;
- les emails d'activation ne partent pas : ils arrivent dans une « boîte mail de démo » ;
- le poivre des mots de passe est une valeur de démo (elle est publique de toute façon,
  puisque tout le code s'exécute chez le visiteur)."""
import json, re, shutil
from pathlib import Path

RACINE = Path(__file__).resolve().parent.parent
DOCS = RACINE / "docs"
fichiers = {}

for p in sorted((RACINE / "src").rglob("*")):
    if p.is_file() and p.suffix in (".php", ".ini"):
        fichiers["src/" + p.relative_to(RACINE / "src").as_posix()] = p.read_text(encoding="utf-8")
fichiers["web/controleurFrontal.php"] = (RACINE / "web" / "controleurFrontal.php").read_text(encoding="utf-8")

# Configuration : base SQLite dans le dossier persistant du navigateur
fichiers["src/Configuration/ConfigurationBaseDeDonnees.ini"] = "sqlite = /persist/base.sqlite\n"

# Poivre de démo
mdp = fichiers["src/Lib/MotDePasse.php"]
mdp2 = re.sub(r'(\$poivre = )"[^"]*"', r'\1"poivre-de-la-demo-en-ligne"', mdp)
assert mdp2 != mdp
fichiers["src/Lib/MotDePasse.php"] = mdp2

# Emails : déposés dans la boîte mail de démo au lieu de mail()
ve = fichiers["src/Lib/VerificationEmail.php"]
appel = "return mail($utilisateur->getEmail(), $sujet, $corpsEmail, $entetes);"
assert appel in ve
fichiers["src/Lib/VerificationEmail.php"] = ve.replace(appel, """// Démo en ligne : pas de serveur mail, l'email est déposé dans la boîte mail de démo
        @mkdir('/persist/boite', 0777, true);
        return file_put_contents('/persist/boite/' . microtime(true) . '.json', json_encode([
            'a' => $utilisateur->getEmail(),
            'sujet' => "Activation de votre compte Site Manga",
            'corps' => $corpsEmail,
            'date' => date('d/m/Y H:i'),
        ])) !== false;""")

# Sessions gardées dans le dossier persistant
fc = fichiers["web/controleurFrontal.php"]
fichiers["web/controleurFrontal.php"] = fc.replace("<?php\n", "<?php\n@mkdir('/persist/sessions', 0777, true);\nini_set('session.save_path', '/persist/sessions');\ndate_default_timezone_set('Europe/Paris');\n", 1)

# SQL : schéma SQLite + données (sans les comptes, recréés avec le poivre de démo)
fichiers["sql/creation-sqlite.sql"] = (RACINE / "sql" / "creation-sqlite.sql").read_text(encoding="utf-8")
donnees = (RACINE / "sql" / "donnees.sql").read_text(encoding="utf-8")
donnees = re.sub(r"^SET NAMES.*$", "", donnees, flags=re.M)
donnees = re.sub(r"INSERT INTO `p_utilisateur`.*?;\n", "", donnees, flags=re.S)
fichiers["sql/donnees-demo.sql"] = donnees

fichiers["init-demo.php"] = r"""<?php
date_default_timezone_set('Europe/Paris');
// Crée la base de la démo au premier chargement (et à chaque réinitialisation).
require_once __DIR__ . '/src/Lib/Psr4AutoloaderClass.php';
$chargeur = new App\Manga\Lib\Psr4AutoloaderClass(false);
$chargeur->register();
$chargeur->addNamespace('App\Manga', __DIR__ . '/src');

@mkdir('/persist', 0777, true);
@unlink('/persist/base.sqlite');
$pdo = App\Manga\Modele\Repository\ConnexionBaseDeDonnees::getPdo();
$pdo->exec(file_get_contents(__DIR__ . '/sql/creation-sqlite.sql'));
$pdo->exec("PRAGMA foreign_keys = OFF"); // les commandes d'exemple sont insérées avant leurs comptes
$pdo->exec(file_get_contents(__DIR__ . '/sql/donnees-demo.sql'));

$comptes = [
    ['admin', 'Martin', 'Alice', 'admin.manga@yopmail.com', 'admin-demo', 1],
    ['lecteur', 'Durand', 'Paul', 'lecteur.manga@yopmail.com', 'lecteur-demo', 0],
    ['otaku', 'Petit', 'Lina', 'otaku.manga@yopmail.com', 'otaku-demo', 0],
];
$requete = $pdo->prepare("INSERT INTO p_utilisateur (login, nom, prenom, email, mdpHache, emailAValider, nonce, estAdmin)
                          VALUES (?, ?, ?, ?, ?, 0, NULL, ?)");
foreach ($comptes as [$login, $nom, $prenom, $email, $mdp, $admin]) {
    $requete->execute([$login, $nom, $prenom, $email, App\Manga\Lib\MotDePasse::hacher($mdp), $admin]);
}
$pdo->exec("PRAGMA foreign_keys = ON");
echo count($pdo->query("PRAGMA foreign_key_check")->fetchAll()) === 0 ? "ok" : "erreur";
"""

DOCS.mkdir(exist_ok=True)
(DOCS / "projet.json").write_text(json.dumps(fichiers, ensure_ascii=False), encoding="utf-8")
if (DOCS / "ressources").exists():
    shutil.rmtree(DOCS / "ressources")
shutil.copytree(RACINE / "ressources", DOCS / "ressources", ignore=shutil.ignore_patterns(".htaccess"))
print(len(fichiers), "fichiers dans docs/projet.json")
