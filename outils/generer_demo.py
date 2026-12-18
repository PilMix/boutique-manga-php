"""Génère la démo statique (GitHub Pages, dossier docs/) à partir de sql/donnees.sql
et des vues PHP. Catalogue, fiches et panier (stocké dans le navigateur).
Les comptes, les commandes et l'administration demandent le serveur PHP."""
import html, re, shutil
from datetime import date
from pathlib import Path

RACINE = Path(__file__).resolve().parent.parent
SORTIE = RACINE / "docs"
sql = (RACINE / "sql" / "donnees.sql").read_text(encoding="utf-8")

genres = re.findall(r"\('(\w+)'\)", sql.split("INSERT INTO `p_manga`")[0].split("INSERT INTO `p_genre`")[1])
bloc = sql.split("INSERT INTO `p_manga`")[1].split(";")[0]
mangas = []
for i, l in enumerate(re.findall(r"^\s*\((.*)\),?\s*$", bloc.split("VALUES", 1)[1], re.M), 1):
    v = [x.replace("''", "'") if x.startswith("'") is False else x[1:-1].replace("''", "'")
         for x in re.findall(r"'(?:[^']|'')*'|[\d.]+", l)]
    nom, auteur, desc, img, prix, idg, edit, datep, isbn, stock = v
    mangas.append(dict(id=i, nom=nom, auteur=auteur, desc=desc, img=img, prix=float(prix),
                       genre=genres[int(idg) - 1], editeur=edit, date=date.fromisoformat(datep), isbn=isbn, stock=int(stock)))

e = html.escape
prix = lambda p: f"{p:,.2f}".replace(",", " ").replace(".", ",") + " €"

def page(titre, corps):
    return f"""<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{e(titre)}</title>
        <link rel="stylesheet" href="ressources/css/navstyle.css">
        <link rel="stylesheet" href="ressources/css/Admin.css">
    </head>
    <body>
        <header>
            <nav>
                <a class="logo" href="index.html">Site Manga</a>
                <div class="nav-liens">
                    <a href="index.html">Catalogue</a>
                    <a href="panier.html">Panier (<span data-nb-panier>0</span>)</a>
                    <a href="compte.html">Connexion</a>
                    <a class="bouton-nav" href="compte.html">Créer un compte</a>
                </div>
            </nav>
        </header>
        <main>
            <div class="alert alert-info">Démo statique du projet R3.01 : catalogue et panier fonctionnent dans le navigateur. Les comptes, commandes et l'administration demandent le serveur PHP (<a href="https://github.com/PilMix/boutique-manga-php">code sur GitHub</a>).</div>
{corps}
        </main>
        <footer>
            <p>Site de vente de Mangas</p>
        </footer>
        <script>var MANGAS = {MANGAS_JS};</script>
        <script src="ressources/panier.js"></script>
    </body>
</html>
"""

import json
MANGAS_JS = json.dumps({m["id"]: dict(nom=m["nom"], img=m["img"], prix=m["prix"], stock=m["stock"]) for m in mangas}, ensure_ascii=False)

if SORTIE.joinpath("ressources").exists():
    shutil.rmtree(SORTIE / "ressources")
shutil.copytree(RACINE / "ressources", SORTIE / "ressources", ignore=shutil.ignore_patterns(".htaccess"))

cartes = "".join(f"""
        <div class="carte-manga">
            <a href="manga-{m['id']}.html"><img src="ressources/img/{e(m['img'])}" alt="{e(m['nom'])}"></a>
            <h2><a href="manga-{m['id']}.html">{e(m['nom'])}</a></h2>
            <p class="auteur">{e(m['auteur'])}</p>
            <p class="prix">{prix(m['prix'])}</p>
            {'<p class="en-stock">En stock</p>' if m['stock'] > 0 else '<p class="indisponible">Indisponible</p>'}
        </div>""" for m in mangas)
(SORTIE / "index.html").write_text(page("Catalogue", f'<h1>Catalogue</h1>\n<div class="catalogue">{cartes}\n</div>'), encoding="utf-8")

for m in mangas:
    s = m["stock"]
    etat = ('<p class="detail-stock rupture">Rupture de stock</p>' if s <= 0 else
            f'<p class="detail-stock faible">Plus que {s} exemplaire{"s" if s > 1 else ""}</p>' if s <= 5 else
            '<p class="detail-stock ok">En stock</p>')
    corps = f"""<a class="detail-retour" href="index.html">← Retour au catalogue</a>
<article class="detail-carte">
    <div class="detail-image"><img src="ressources/img/{e(m['img'])}" alt="Couverture de {e(m['nom'])}"></div>
    <div class="detail-infos">
        <h1>{e(m['nom'])}</h1>
        <p class="detail-auteur">{e(m['auteur'])}</p>
        {etat}
        <p class="detail-prix">{prix(m['prix'])}</p>
        <p class="detail-description">{e(m['desc'])}</p>
        <ul class="detail-fiche">
            <li><strong>Genre :</strong> {e(m['genre'])}</li>
            <li><strong>Éditeur :</strong> {e(m['editeur'])}</li>
            <li><strong>Date de publication :</strong> {m['date']:%d/%m/%Y}</li>
            <li><strong>ISBN :</strong> {e(m['isbn'])}</li>
        </ul>
        <button type="button" class="detail-bouton" data-ajouter="{m['id']}" {'disabled' if s <= 0 else ''}>Ajouter au panier</button>
    </div>
</article>"""
    (SORTIE / f"manga-{m['id']}.html").write_text(page(m["nom"], corps), encoding="utf-8")

(SORTIE / "panier.html").write_text(page("Mon panier", '<section class="panier" data-panier><h1>Mon panier</h1></section>'), encoding="utf-8")
(SORTIE / "compte.html").write_text(page("Comptes", """<section class="panier"><h1>Comptes et commandes</h1>
<p class="panier-vide">Dans cette démo statique, l'inscription (avec validation de l'adresse email), la connexion, les commandes et l'administration ne sont pas disponibles : elles reposent sur PHP et une base MariaDB. Le code est sur <a href="https://github.com/PilMix/boutique-manga-php">GitHub</a>.</p>
<p class="panier-vide"><a href="index.html">← Retour au catalogue</a></p></section>"""), encoding="utf-8")

(SORTIE / "ressources" / "panier.js").write_text(r"""/* Panier de la démo statique : même comportement que le panier en session PHP, stocké dans le navigateur. */
(function () {
  var CLE = "panier-manga";
  var lire = function () { try { return JSON.parse(localStorage.getItem(CLE)) || {}; } catch (e) { return {}; } };
  var ecrire = function (p) { localStorage.setItem(CLE, JSON.stringify(p)); majCompteur(); };
  var prix = function (x) { return x.toFixed(2).replace(".", ",") + " €"; };
  var majCompteur = function () {
    var p = lire(), n = 0;
    for (var k in p) n += p[k];
    document.querySelectorAll("[data-nb-panier]").forEach(function (s) { s.textContent = n; });
  };
  var flash = function (texte) {
    var d = document.createElement("div");
    d.className = "alert alert-success";
    d.textContent = texte;
    var main = document.querySelector("main");
    main.insertBefore(d, main.children[1] || null);
    setTimeout(function () { d.remove(); }, 3000);
  };
  document.addEventListener("click", function (ev) {
    var b = ev.target.closest("[data-ajouter]");
    if (!b) return;
    var id = b.dataset.ajouter, p = lire(), m = MANGAS[id];
    if ((p[id] || 0) >= m.stock) { flash("Stock insuffisant pour " + m.nom + "."); return; }
    p[id] = (p[id] || 0) + 1; ecrire(p);
    flash(m.nom + " a été ajouté au panier.");
  });
  var zone = document.querySelector("[data-panier]");
  var afficher = function () {
    var p = lire(), ids = Object.keys(p).filter(function (k) { return MANGAS[k]; });
    var h = "<h1>Mon panier</h1>";
    if (!ids.length) {
      zone.innerHTML = h + '<p class="panier-vide">Votre panier est vide. <a href="index.html">Parcourir le catalogue</a></p>';
      return;
    }
    var total = 0, lignes = ids.map(function (id) {
      var m = MANGAS[id], q = p[id], st = m.prix * q; total += st;
      return '<tr><td><div class="panier-produit"><img src="ressources/img/' + m.img + '" alt=""><a href="manga-' + id + '.html">' + m.nom + '</a></div></td>' +
        '<td>' + prix(m.prix) + '</td><td><form class="panier-quantite" data-id="' + id + '"><input type="number" min="0" max="' + m.stock + '" value="' + q + '"><button type="submit" class="bouton-maj">OK</button></form></td>' +
        '<td>' + prix(st) + '</td><td><button type="button" class="bouton-retirer" data-retirer="' + id + '">Retirer</button></td></tr>';
    }).join("");
    zone.innerHTML = h + '<table class="panier-table"><thead><tr><th>Manga</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th><th></th></tr></thead><tbody>' + lignes + '</tbody></table>' +
      '<p class="panier-total">Total : ' + prix(total) + '</p><p class="panier-total"><a href="compte.html">Connectez-vous pour commander</a></p>' +
      '<div class="panier-actions"><a class="panier-retour" href="index.html">← Continuer mes achats</a><button type="button" class="bouton-vider" data-vider>Vider le panier</button></div>';
  };
  if (zone) {
    zone.addEventListener("submit", function (ev) {
      ev.preventDefault();
      var f = ev.target, id = f.dataset.id, p = lire();
      var q = Math.max(0, Math.min(MANGAS[id].stock, parseInt(f.querySelector("input").value, 10) || 0));
      if (q === 0) delete p[id]; else p[id] = q;
      ecrire(p); afficher();
    });
    zone.addEventListener("click", function (ev) {
      var r = ev.target.closest("[data-retirer]");
      if (r) { var p = lire(); delete p[r.dataset.retirer]; ecrire(p); afficher(); }
      if (ev.target.closest("[data-vider]")) { ecrire({}); afficher(); }
    });
    afficher();
  }
  majCompteur();
})();
""", encoding="utf-8")
(SORTIE / ".nojekyll").write_text("")
print(len(mangas), "mangas,", len(list(SORTIE.glob("*.html"))), "pages")
