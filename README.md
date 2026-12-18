# Boutique de mangas en PHP — Projet R3.01

Boutique en ligne de mangas (tomes individuels), développée en **PHP natif, sans framework**, en reprenant l'architecture MVC vue en TD. Projet de 2e année de BUT Informatique (IUT de Montpellier-Sète), réalisé en trinôme.

**Démo en ligne** : https://pilmix.github.io/boutique-manga-php/

La démo fait tourner le vrai code PHP du projet directement dans le navigateur (PHP 8.4 compilé en WebAssembly, base SQLite gardée sur l'appareil du visiteur) : catalogue, panier, inscription avec validation par email, connexion, commandes et administration. Comptes de test : `admin` / `admin-demo`, `lecteur` / `lecteur-demo`, `otaku` / `otaku-demo`. Sans serveur, les emails d'activation arrivent dans une « boîte mail de démo » affichée par la page.

Pour la reconstruire : `python3 outils/generer_demo.py` puis `sh outils/demo-wasm/construire.sh` (résultat dans `docs/`).

![Le catalogue](docs/php-catalogue.webp)

## Fonctionnalités
- **Catalogue** : liste des mangas et fiche détaillée, accessibles à tous.
- **Panier** en session, utilisable sans être connecté (gestion des quantités et vérification du stock).
- **Comptes** : inscription, connexion, déconnexion, consultation, modification et suppression de son compte.
- **Validation de l'adresse email** : envoi d'un mail de confirmation.
- **Commande** : validation du panier par un utilisateur connecté, dans une transaction PDO (mise à jour des stocks, panier vidé).
- **Historique** des commandes et détail de chaque commande.
- **Administration** : création, modification et suppression des mangas ; gestion des comptes ; attribution du rôle administrateur.
- **Messages flash** pour informer l'utilisateur après chaque action.

![La fiche d'un tome](docs/php-detail.webp)

## Installation
1. Exécuter `sql/creation.sql`, puis `sql/donnees.sql` (MariaDB / MySQL).
2. Copier `src/Configuration/ConfigurationBaseDeDonnees.ini.exemple` en `ConfigurationBaseDeDonnees.ini` et y mettre ses accès (ce fichier n'est pas versionné).
3. Remplacer le poivre de `src/Lib/MotDePasse.php` par une chaîne secrète propre à l'installation.
4. Ouvrir `web/controleurFrontal.php` avec un serveur PHP 8.

Les comptes de démonstration de `sql/donnees.sql` ont été hachés avec le poivre d'origine, qui n'est pas publié : il faut créer de nouveaux comptes (et passer l'un d'eux administrateur en base).

## Choix techniques
- **Architecture des TD** : contrôleur frontal, MVC, DataObject et Repository génériques, autoloader PSR-4, vue générique `vueGenerale.php`.
- **Sécurité** : requêtes préparées PDO, échappement HTML et URL, vérifications côté serveur, contrôle d'accès sur toutes les pages utilisateur et administrateur.
- **Mots de passe** : hachés et salés avec `password_hash`, et poivrés avec un HMAC.
- **Base de données** : tables préfixées `p_`, clés étrangères, contraintes UNIQUE et CHECK.
- **Commande** : transaction PDO ; le stock n'est diminué que s'il est suffisant, et tout est annulé en cas d'erreur ; le prix est recopié dans chaque ligne de commande.
- **Historique** : requête avec jointure entre la table d'association `p_ligne_commande` et `p_manga`.
- **Navigation** : menus déroulants en HTML natif (`<details>` / `<summary>`), sans JavaScript.

## Ma part du travail
Travail réparti à parts égales (un tiers chacun). Ma part : mise en place du projet, base de données, catalogue, commandes et historique, navigation, corrections et relecture.

## Remarques
- Le panier gère des quantités, alors que les consignes ne l'exigeaient pas.
- Un utilisateur qui a passé des commandes ne peut pas être supprimé (clé étrangère), afin de conserver l'historique.
- Le site était hébergé sur le serveur de l'IUT, qui ferme ; ce dépôt en conserve le code.
