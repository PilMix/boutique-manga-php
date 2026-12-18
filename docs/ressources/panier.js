/* Panier de la démo statique : même comportement que le panier en session PHP, stocké dans le navigateur. */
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
