// Screenshots für docs/screenshots und docs/screenshots/en.
//
// Anmeldedaten kommen ausschliesslich aus Umgebungsvariablen, die DU vor dem
// Start setzt (DOKUVAULT_USER / DOKUVAULT_PASSWORD) - das Skript selbst
// enthaelt kein Passwort und tippt keins ein, das nicht von dir kommt.
//
// Aufruf:
//   DOKUVAULT_USER=admin DOKUVAULT_PASSWORD=password node docs/screenshot-tool/capture.mjs
//
// Optional: SPRACHEN=de oder SPRACHEN=en, um nur eine Sprache zu erzeugen.
// Optional: THEMA=dunkel oder THEMA=hell, ZIEL=ordner (siehe unten).
//
// Das Skript raeumt seine eigenen Anmeldungen selbst weg - siehe
// anmeldungenWegraeumen() weiter unten. Es meldet sich je Sprache einmal an,
// und das stuende sonst im Aktivitaetsprotokoll: auf protokoll.png und in
// "Letzte Aktivitaeten" auf dem Admin-Dashboard. Beide Bilder zeigten dann
// das Werkzeug statt der Anwendung.
//
// Hinterher aufzuraeumen hilft dabei nicht: Die Anmeldung steht am Anfang,
// die beiden Bilder entstehen am Ende - der Eintrag ist zum Zeitpunkt der
// Aufnahme also laengst da. Deshalb direkt nach dem Anmelden.

import puppeteer from 'puppeteer';
import { execFileSync } from 'node:child_process';
import { mkdir } from 'node:fs/promises';
import path from 'node:path';

// UTC, weil Laravel so speichert (siehe App\Support\Zeit: umgerechnet wird
// erst beim Anzeigen). Alles ab diesem Zeitpunkt stammt aus diesem Lauf.
const START_UTC = new Date().toISOString().slice(0, 19).replace('T', ' ');

const BASIS = process.env.DOKUVAULT_URL || 'http://localhost:8141';
const NUTZER = process.env.DOKUVAULT_USER;
const PASSWORT = process.env.DOKUVAULT_PASSWORD;
const SPRACHEN = (process.env.SPRACHEN || 'de,en').split(',').map((s) => s.trim());

// NUR=search,login: einzelne Bilder nachziehen, ohne die uebrigen neu zu
// schreiben. Ohne das aendert ein Lauf alle achtunddreissig Dateien - auch
// die, an denen sich nichts geaendert hat, weil relative Zeitangaben
// ("vor 1 Stunde") mitwandern.
const NUR = process.env.NUR ? process.env.NUR.split(',').map((s) => s.trim()) : null;
const gewuenscht = (datei) => !NUR || NUR.includes(datei);

// THEMA=dunkel oder THEMA=hell legt das Erscheinungsbild fest. Ohne die Angabe
// folgt die Anwendung der Systemeinstellung des Rechners, auf dem das Skript
// laeuft - die Bilder wurden dann dunkel, weil der Mac im Dark Mode war, und
// auf einem hellen System waeren sie hell geworden.
const THEMA = process.env.THEMA || null;
if (THEMA && !['dunkel', 'hell'].includes(THEMA)) {
  console.error('THEMA muss "dunkel" oder "hell" sein.');
  process.exit(1);
}

// ZIEL=pfad schreibt die Bilder woandershin als nach docs/screenshots, z. B.
// fuer die Website, ohne die eingecheckten README-Bilder anzufassen.
const ZIEL = process.env.ZIEL || 'docs/screenshots';

if (!NUTZER || !PASSWORT) {
  console.error('DOKUVAULT_USER und DOKUVAULT_PASSWORD muessen gesetzt sein.');
  console.error('Beispiel: DOKUVAULT_USER=admin DOKUVAULT_PASSWORD=password node docs/screenshot-tool/capture.mjs');
  process.exit(1);
}

// Retina, wie die bisherigen Bilder (2880x1800 = 1440x900 bei deviceScaleFactor 2).
const VIEWPORT = { width: 1440, height: 900, deviceScaleFactor: 2 };

const KUNDE = 'mustermann';

const AGENT_PFAD = `/${KUNDE}/agent`;

// Ziel je Screenshot: Pfad relativ zur Basis-URL, Dateiname ohne Endung.
const SEITEN = [
  { datei: 'login', pfad: '/login', angemeldet: false },
  { datei: 'dashboard', pfad: `/${KUNDE}` },
  // Ein IP-Anfang statt "srv": Der trifft Server, NAS, Computer, Switches -
  // und genau das behauptet die Bildunterschrift ("ueber alle Geraetetypen").
  // Mit "srv" zeigte das Bild nur die Gruppe SERVER und belegte die halbe
  // Aussage nicht.
  { datei: 'search', pfad: '/search?search=10.' },
  { datei: 'computers', pfad: `/${KUNDE}/computer` },
  { datei: 'ipam', pfad: `/${KUNDE}/ip-plan` },
  { datei: 'netzplan', pfad: `/${KUNDE}/network-map` },
  { datei: 'certificates', pfad: `/${KUNDE}/certificate` },
  { datei: 'wizard', pfad: `/${KUNDE}/assistent` },
  // scrollZu: Der Schrank-Editor beginnt mit dem Formular (Name, Ort, Notiz).
  // Interessant ist aber die Bestueckung darunter - ohne das Scrollen zeigte
  // das Bild hauptsaechlich Eingabefelder und vom Rack nur die Oberkante.
  { datei: 'rack', pfad: `/${KUNDE}/rack/1/edit`, scrollZu: '#bestueckung' },
  { datei: 'patchpanel', pfad: `/${KUNDE}/patchpanel/1/edit` },
  { datei: 'patchpanel-liste', pfad: `/${KUNDE}/patchpanel` },
  { datei: 'rackcatalog', pfad: '/admin/rackcatalogitem' },
  { datei: 'rackliste', pfad: `/${KUNDE}/rack` },
  { datei: 'server', pfad: `/${KUNDE}/server` },
  { datei: 'vms', pfad: `/${KUNDE}/vm` },
  { datei: 'loginwebsites', pfad: `/${KUNDE}/loginwebsite` },
  { datei: 'eol', pfad: '/admin/eol' },
  { datei: 'protokoll', pfad: '/admin/activity' },
  { datei: 'admin-dashboard', pfad: '/admin' },
  // Die Agenten-Uebersicht stand im README, wurde hier aber nie erzeugt - sie
  // war seit Monaten stehengeblieben und zeigte noch das alte Logo. Vor dem
  // autodoc-Schritt aufgenommen, damit kein "Screenshot Proxmox"-Token
  // darauf steht.
  { datei: 'agenten', pfad: AGENT_PFAD },
  // Installed agents with their roles, interval and the result of the last
  // run per role (DemoAgentSeeder: one silent, one failed Veeam job).
  { datei: 'agenten-installiert', pfad: AGENT_PFAD, scrollZu: '#installierte-agenten' },
  { datei: 'adgruppen', pfad: `/${KUNDE}/adgroup` },
  { datei: 'backups', pfad: '/admin/backups' },
  { datei: 'backup-einstellungen', pfad: '/admin/backup' },
  { datei: 'statistik-auslastung', pfad: '/admin/api-load' },
  { datei: 'statistik-agenten', pfad: '/admin/stats/agents' },
  { datei: 'statistik-wachstum', pfad: '/admin/stats/data-growth' },
];

async function anmelden(page) {
  await page.goto(`${BASIS}/login`, { waitUntil: 'networkidle0' });
  await page.type('input[name=username]', NUTZER, { delay: 10 });
  await page.type('input[name=password]', PASSWORT, { delay: 10 });
  await Promise.all([
    page.waitForNavigation({ waitUntil: 'networkidle0' }),
    // Nicht "button[type=submit]" allein: Die Sprachumschaltung im Layout
    // (x-locale-switch) traegt fuer jede Sprache ein eigenes <form> mit
    // button[type=submit], versteckt hinter "hidden" und im DOM VOR dem
    // Anmeldeformular. page.click() traf damit den ersten - unsichtbaren -
    // Treffer, und Puppeteer meldete "Node is either not clickable or not an
    // Element". Auf das Anmeldeformular eingegrenzt.
    page.click('form[action$="/login"] button[type=submit]'),
  ]);
}

/**
 * Die Anmeldungen dieses Laufs aus dem Aktivitaetsprotokoll entfernen.
 *
 * Everything since the start of the script (sign-ins, the autodoc token).
 * Whoever changes something in the same instance during a run loses those
 * entries - the window is the few minutes of the run, and it is a
 * development environment.
 */
function anmeldungenWegraeumen() {
  try {
    execFileSync('php', ['artisan', 'tinker', '--execute',
      // Everything since the start, not only the sign-ins: the autodoc
      // step of the first language creates and revokes a token, and those
      // entries stood in the second language's protokoll.png.
      `Spatie\\Activitylog\\Models\\Activity::where('created_at','>=','${START_UTC}')->delete();`,
    ], { stdio: 'ignore' });
  } catch (fehler) {
    console.error(`  WARNUNG: Anmeldungen nicht weggeraeumt (${fehler.message}).`);
    console.error('  protokoll.png und admin-dashboard.png zeigen dann dieses Werkzeug.');
  }
}

async function seiteEinstellen(page, sprache) {
  // /locale/{code} ist ein POST mit CSRF-Formular (siehe locale-switch.blade.php),
  // kein Link. Das vorhandene Formular im DOM absenden statt eine eigene
  // Anfrage nachzubauen - dann stimmt der CSRF-Schutz von selbst.
  const geklickt = await page.evaluate((code) => {
    const form = [...document.querySelectorAll('form')]
      .find((f) => f.action.includes(`/locale/${code}`));
    if (!form) return false;
    form.submit();
    return true;
  }, sprache);

  if (geklickt) {
    await page.waitForNavigation({ waitUntil: 'networkidle0' }).catch(() => {});
  }
}

/**
 * Screenshot der Auto-Dokumentation.
 *
 * Der interessante Zustand - Token und Script sichtbar - steht nur direkt
 * nach dem Anlegen in der Session (session('newToken'), einmalig). Ohne
 * eigenes Anlegen zeigte der Screenshot nur das leere Formular. Danach den
 * Token wieder widerrufen, damit ein zweiter Lauf des Skripts nicht einen
 * weiteren "Screenshot"-Token anhaeuft.
 */
async function autodocScreenshot(page, zielOrdner) {
  await page.goto(`${BASIS}${AGENT_PFAD}`, { waitUntil: 'networkidle0' });

  const formVorhanden = await page.evaluate(() => !!document.querySelector('form[action*="/agent"] select[name=site_id]'));
  if (!formVorhanden) {
    console.error('  FEHLER bei autodoc: kein Standort fuer den Kunden - Token-Formular fehlt.');
    return;
  }

  await page.type('input[name=name]', 'Screenshot Proxmox', { delay: 10 });
  await Promise.all([
    page.waitForNavigation({ waitUntil: 'networkidle0' }),
    // Das Anlegen-Formular postet exakt auf ".../agent" (agent.store); das
    // Widerrufen-Formular je Token auf ".../agent/{id}" (agent.destroy) -
    // "endsWith" unterscheidet die beiden zuverlaessig.
    page.evaluate(() => document.querySelector('form[action$="/agent"] button[type=submit]').click()),
  ]);

  await new Promise((r) => setTimeout(r, 400));
  await page.screenshot({ path: path.join(zielOrdner, 'autodoc.png') });
  console.log('  ' + path.join(zielOrdner, 'autodoc.png'));

  // Aufraeumen: den gerade erzeugten Token wieder widerrufen, damit ein
  // zweiter Lauf des Skripts nicht einen weiteren "Screenshot"-Token
  // anhaeuft. Der eben erzeugte Token steht als erster in der Liste "Aktive
  // Token".
  //
  // Frueher stand hier zusaetzlich page.once('dialog', ...): Die Rueckfrage
  // war ein confirm() des Browsers. Sie ist jetzt ein Blatt der Anwendung
  // (x-loeschdialog), und das Widerrufen-Formular liegt darin - per
  // requestSubmit() abgeschickt braucht es den Dialog gar nicht erst.
  // Only the revoke form of a token (".../agent/{id}", DELETE). A plain
  // 'form[action*="/agent/"]' hit "Jetzt melden" of the first installed
  // agent first (".../agent/installation/{id}/run") - the run was requested
  // and the token stayed.
  const geklickt = await page.evaluate(() => {
    // And only the one of the token just created - the demo has a real one
    // ("Zentrale Hamburg") that must stay. The revoke dialog is teleported
    // out of the token row, so the id comes from the "Erneuern" form, which
    // stays in the row (".../agent/{id}/erneuern").
    const erneuern = [...document.querySelectorAll('form')].find((f) => {
      if (!/\/agent\/\d+\/erneuern$/.test(new URL(f.action).pathname)) return false;
      for (let el = f.parentElement, i = 0; el && i < 8; el = el.parentElement, i++) {
        if (el.textContent.includes('Screenshot Proxmox')) return !el.textContent.includes('Zentrale Hamburg');
      }
      return false;
    });
    const id = erneuern && new URL(erneuern.action).pathname.match(/\/agent\/(\d+)\/erneuern$/)[1];
    const form = id && [...document.querySelectorAll('form')]
      .find((f) => new URL(f.action).pathname.endsWith(`/agent/${id}`)
        // x-loeschdialog writes @method('delete') - lower case.
        && f.querySelector('input[name=_method]')?.value.toUpperCase() === 'DELETE');
    const knopf = form?.querySelector('button[type=submit]');
    if (!knopf) return false;
    knopf.closest('form').requestSubmit(knopf);
    return true;
  });
  if (geklickt) {
    await page.waitForNavigation({ waitUntil: 'networkidle0' }).catch(() => {});
  }
}

async function screenshot(page, ziel, dateipfad) {
  const antwort = await page.goto(`${BASIS}${ziel.pfad}`, { waitUntil: 'networkidle0', timeout: 30000 });
  // Eine umbenannte Route liefert die 404-Seite der Anwendung - als Bild sah das
  // aus wie ein gelungener Screenshot und landete so auf der Website.
  if (antwort && antwort.status() >= 400) {
    console.error(`  FEHLER bei ${ziel.datei}: ${ziel.pfad} antwortet mit ${antwort.status()} - kein Bild geschrieben.`);
    return;
  }
  // Kurze Ruhe fuer Livewire/Alpine-Animationen (Dropdowns, Fade-ins).
  await new Promise((r) => setTimeout(r, 400));

  // scrollZu: Manche Seite beginnt mit einem Formular, und das Sehenswerte
  // steht darunter - beim Schrank-Editor das Rack selbst. Ueber eine id im
  // Markup, damit es in beiden Sprachen dieselbe Stelle trifft.
  if (ziel.scrollZu) {
    const gefunden = await page.evaluate((wahl) => {
      const el = document.querySelector(wahl);
      if (!el) return false;
      el.scrollIntoView({ block: 'start' });
      return true;
    }, ziel.scrollZu);

    if (!gefunden) {
      console.error(`  WARNUNG bei ${ziel.datei}: ${ziel.scrollZu} nicht gefunden - Bild zeigt den Seitenanfang.`);
    }

    await new Promise((r) => setTimeout(r, 300));
  }
  await page.screenshot({ path: dateipfad, fullPage: false });
  console.log('  ' + dateipfad);
}

const browser = await puppeteer.launch({ headless: 'new' });
try {
  for (const sprache of SPRACHEN) {
    const zielOrdner = sprache === 'de'
      ? ZIEL
      : path.join(ZIEL, sprache);
    await mkdir(zielOrdner, { recursive: true });

    console.log(`\n=== ${sprache} ===`);

    // Eigener, isolierter Kontext je Sprache statt browser.newPage(): Ohne
    // Trennung teilen sich alle Seiten eines Browsers ihre Cookies. Der
    // "de"-Durchlauf blieb angemeldet, und /login leitet einen angemeldeten
    // Benutzer ueber die guest-Middleware weiter - der "en"-Durchlauf fand
    // dann kein Formular mehr vor ("No element found for selector:
    // input[name=username]"), weil er bereits eingeloggt war.
    const context = await browser.createBrowserContext();
    const page = await context.newPage();
    await page.setViewport(VIEWPORT);

    // Die Layouts lesen localStorage('color-theme') vor der Systemeinstellung
    // (siehe layouts/app.blade.php). Beides setzen: localStorage vor jedem
    // Seitenaufbau, damit es kein Aufblitzen des anderen Themes gibt, und die
    // Media-Query fuer alles, was prefers-color-scheme direkt abfragt.
    if (THEMA) {
      const wert = THEMA === 'dunkel' ? 'dark' : 'light';
      await page.emulateMediaFeatures([{ name: 'prefers-color-scheme', value: wert }]);
      await page.evaluateOnNewDocument((w) => localStorage.setItem('color-theme', w), wert);
    }

    // Die Login-Seite zuerst laden: Nur dort steht das Formular, ueber das
    // sich die Sprache umschalten laesst (POST mit CSRF, siehe
    // locale-switch.blade.php) - auf einer leeren Seite gibt es das Formular
    // noch nicht.
    const loginSeite = SEITEN.find((s) => s.angemeldet === false);
    await page.goto(`${BASIS}${loginSeite.pfad}`, { waitUntil: 'networkidle0' });
    await seiteEinstellen(page, sprache);
    if (gewuenscht(loginSeite.datei)) {
      await screenshot(page, loginSeite, path.join(zielOrdner, `${loginSeite.datei}.png`));
    }

    await anmelden(page);

    // Sofort und nicht am Ende: protokoll.png und admin-dashboard.png stehen
    // unten in SEITEN, der Eintrag waere bei ihrer Aufnahme sonst schon da.
    anmeldungenWegraeumen();

    for (const seite of SEITEN) {
      if (seite.angemeldet === false || !gewuenscht(seite.datei)) continue;
      try {
        await screenshot(page, seite, path.join(zielOrdner, `${seite.datei}.png`));
      } catch (fehler) {
        console.error(`  FEHLER bei ${seite.datei}: ${fehler.message}`);
      }
    }

    try {
      if (gewuenscht('autodoc')) await autodocScreenshot(page, zielOrdner);
    } catch (fehler) {
      console.error(`  FEHLER bei autodoc: ${fehler.message}`);
    }

    await context.close();
  }
} finally {
  await browser.close();
}

console.log('\nFertig. Bitte pruefen und dann committen.');
