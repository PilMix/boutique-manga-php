// Page hôte de la démo : charge PHP 8.4 (WebAssembly), y dépose le code du projet,
// puis affiche les pages PHP dans un cadre en interceptant liens et formulaires.
import { PHP, PHPRequestHandler, HttpCookieStore } from '@php-wasm/universal';
import { loadWebRuntime } from '@php-wasm/web';

const PREFIXE = new URL('./', location.href).pathname;          // ex. /boutique-manga-php/
const ENTREE = PREFIXE + 'web/controleurFrontal.php';
const RACINE = '/projet';
const $ = (s) => document.querySelector(s);
const cadre = $('#vue');
let php, gestionnaire, cookies;

// ---------- Stockage dans le navigateur (IndexedDB) ----------
const idb = new Promise((ok, ko) => {
  const r = indexedDB.open('demo-boutique-manga', 1);
  r.onupgradeneeded = () => r.result.createObjectStore('kv');
  r.onsuccess = () => ok(r.result);
  r.onerror = () => ko(r.error);
});
async function idbLire(cle) {
  const db = await idb;
  return new Promise((ok, ko) => { const r = db.transaction('kv').objectStore('kv').get(cle); r.onsuccess = () => ok(r.result); r.onerror = () => ko(r.error); });
}
async function idbEcrire(cle, valeur) {
  const db = await idb;
  return new Promise((ok, ko) => { const t = db.transaction('kv', 'readwrite'); t.objectStore('kv').put(valeur, cle); t.oncomplete = ok; t.onerror = () => ko(t.error); });
}

function lister(dossier) {
  if (!php.isDir(dossier)) return [];
  return php.listFiles(dossier).flatMap((n) => {
    const p = dossier + '/' + n;
    return php.isDir(p) ? lister(p) : [p];
  });
}
async function sauvegarder() {
  const fichiers = {};
  for (const p of lister('/persist')) fichiers[p] = php.readFileAsBuffer(p);
  await idbEcrire('persist', fichiers);
  await idbEcrire('cookies', { ...cookies.cookies });
  majBoite();
}
async function restaurer() {
  const fichiers = await idbLire('persist');
  if (!fichiers || !fichiers['/persist/base.sqlite']) return false;
  for (const [p, contenu] of Object.entries(fichiers)) {
    php.mkdir(p.slice(0, p.lastIndexOf('/')));
    php.writeFile(p, contenu);
  }
  Object.assign(cookies.cookies, (await idbLire('cookies')) || {});
  return true;
}
async function initialiserBase() {
  if (php.isDir('/persist')) php.rmdir('/persist', { recursive: true });
  for (const k of Object.keys(cookies.cookies)) delete cookies.cookies[k];
  const r = await php.run({ scriptPath: RACINE + PREFIXE + 'init-demo.php' });
  if (r.text.trim() !== 'ok') throw new Error('Initialisation de la base : ' + r.text + r.errors);
  await sauvegarder();
}

// ---------- Navigation ----------
function versChemin(url) {
  const u = new URL(url, location.origin);
  return u.pathname + u.search;
}
async function naviguer(chemin, { methode = 'GET', corps, historique = true } = {}) {
  $('#chargement-page').hidden = false;
  try {
    let reponse, sauts = 0;
    for (;;) {
      reponse = await gestionnaire.request({ url: chemin, method: methode, body: corps });
      const loc = reponse.headers.location?.[0];
      if (reponse.httpStatusCode >= 300 && reponse.httpStatusCode < 400 && loc && sauts++ < 10) {
        chemin = versChemin(new URL(loc, location.origin + chemin).href);
        methode = 'GET'; corps = undefined;
        continue;
      }
      break;
    }
    await sauvegarder();
    afficher(reponse.text, chemin);
    if (historique) history.pushState({ chemin }, '', '#' + chemin.slice(PREFIXE.length));
    $('#adresse').textContent = location.origin + chemin;
  } catch (e) {
    console.error(e);
    afficher(`<h1>Erreur</h1><pre>${String(e).replace(/</g, '&lt;')}</pre>`, chemin);
  } finally {
    $('#chargement-page').hidden = true;
  }
}

function afficher(html, chemin) {
  const base = location.origin + chemin.slice(0, chemin.lastIndexOf('/') + 1);
  html = /<head[^>]*>/i.test(html)
    ? html.replace(/<head[^>]*>/i, (m) => `${m}<base href="${base}"><meta name="viewport" content="width=device-width, initial-scale=1">`)
    : `<base href="${base}">${html}`;
  const doc = cadre.contentDocument;
  doc.open(); doc.write(html); doc.close();
  cadre.contentWindow.scrollTo(0, 0);
  doc.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a) return;
    const u = new URL(a.href);
    if (u.origin === location.origin && u.pathname.endsWith('.php')) {
      e.preventDefault();
      naviguer(u.pathname + u.search);
    } else if (u.origin !== location.origin || !u.pathname.startsWith(PREFIXE)) {
      a.target = '_blank'; a.rel = 'noopener';
    }
  });
  doc.addEventListener('submit', (e) => {
    e.preventDefault();
    const f = e.target;
    const donnees = new FormData(f, e.submitter);
    const action = new URL(f.getAttribute('action') || chemin, base);
    if ((f.getAttribute('method') || 'get').toLowerCase() === 'get') {
      action.search = new URLSearchParams(donnees).toString();
      naviguer(action.pathname + action.search);
    } else {
      naviguer(action.pathname + action.search, { methode: 'POST', corps: Object.fromEntries(donnees) });
    }
  });
}

addEventListener('popstate', (e) => {
  if (e.state?.chemin) naviguer(e.state.chemin, { historique: false });
});

// ---------- Boîte mail de démo ----------
function emails() {
  return lister('/persist/boite').sort().reverse().map((p) => JSON.parse(php.readFileAsText(p)));
}
function majBoite() {
  $('#nb-emails').textContent = lister('/persist/boite').length;
}
function ouvrirBoite() {
  const liste = $('#liste-emails');
  const tous = emails();
  liste.innerHTML = tous.length ? '' : '<p class="vide">Aucun email pour l\'instant. Créez un compte sur le site : l\'email d\'activation arrivera ici.</p>';
  for (const m of tous) {
    const art = document.createElement('article');
    art.className = 'email';
    const tete = document.createElement('header');
    tete.innerHTML = '<strong></strong><span></span><small></small>';
    tete.children[0].textContent = m.sujet;
    tete.children[1].textContent = 'À : ' + m.a;
    tete.children[2].textContent = m.date;
    const corps = document.createElement('div');
    corps.innerHTML = m.corps; // HTML produit par le code PHP du projet (texte échappé par htmlspecialchars)
    corps.querySelectorAll('a[href]').forEach((a) => a.addEventListener('click', (e) => {
      e.preventDefault();
      $('#boite').close();
      naviguer(versChemin(a.href));
    }));
    art.append(tete, corps);
    liste.append(art);
  }
  $('#boite').showModal();
}

// ---------- Démarrage ----------
async function demarrer() {
  const etat = $('#etat');
  etat.textContent = 'Téléchargement de PHP 8.4 (WebAssembly)…';
  php = new PHP(await loadWebRuntime('8.4'));
  etat.textContent = 'Installation du site…';
  const fichiers = await (await fetch('projet.json')).json();
  for (const [p, contenu] of Object.entries(fichiers)) {
    const complet = RACINE + PREFIXE + p;
    php.mkdir(complet.slice(0, complet.lastIndexOf('/')));
    php.writeFile(complet, contenu);
  }
  cookies = new HttpCookieStore();
  gestionnaire = new PHPRequestHandler({ php, documentRoot: RACINE, absoluteUrl: location.origin, cookieStore: cookies });
  if (!(await restaurer())) {
    etat.textContent = 'Création de la base de données…';
    await initialiserBase();
  }
  majBoite();
  $('#demarrage').hidden = true;
  const depart = location.hash.length > 1 ? PREFIXE + location.hash.slice(1) : ENTREE;
  await naviguer(depart, { historique: false });
  history.replaceState({ chemin: depart }, '', location.hash || '#' + ENTREE.slice(PREFIXE.length));
}

$('#bouton-boite').addEventListener('click', ouvrirBoite);
$('#bouton-comptes').addEventListener('click', () => $('#comptes').showModal());
document.querySelectorAll('dialog [data-fermer]').forEach((b) => b.addEventListener('click', () => b.closest('dialog').close()));
$('#bouton-reinit').addEventListener('click', async () => {
  if (!confirm('Remettre la démo à zéro ? Les comptes, commandes et modifications faits dans ce navigateur seront effacés.')) return;
  await initialiserBase();
  naviguer(ENTREE);
});
demarrer().catch((e) => {
  console.error(e);
  $('#etat').textContent = 'Impossible de démarrer PHP dans ce navigateur : ' + e.message;
});
