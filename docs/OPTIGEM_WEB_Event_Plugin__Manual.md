---
title: "Handbuch: OPTIGEM WEB Event Plugin"
author: "TWx Software"
date: "2026-12-16"
pdf_options:
  format: a4
  margin:
    top: 20mm
    bottom: 20mm
    left: 20mm
    right: 20mm
---

<script>
document.title = "Handbuch: OPTIGEM WEB Event Plugin (H. Töws, TWx Software)";
</script>

<style>
@page {
    size: A4;
    margin: 15mm;
}
:root {
    --twx-yellow: #ffcc33;
    --twx-dark:   #333333;
    --text-color: #444444;
    --code-bg:    #f5f5f5;
    --note-bg:    #fffdf0;
    --warn-bg:    #fff4f4;
    --warn-border:#e05555;
    --tip-bg:     #f0faf4;
    --tip-border: #34a853;
}
body {
    font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    color: var(--text-color);
    line-height: 1.75;
    max-width: 860px;
    margin: auto;
    padding: 0 20px;
}
h1 { color: var(--twx-dark); border-bottom: 4px solid var(--twx-yellow); padding-bottom: 10px; }
h2 { color: var(--twx-dark); border-bottom: 2px solid var(--twx-yellow); padding-bottom: 6px; margin-top: 50px; }
h3 { color: var(--twx-dark); border-left: 5px solid var(--twx-yellow); padding-left: 12px; margin-top: 30px; }
hr { border: 0; border-top: 1px solid #bbbbbb; margin: 30px 0; }
code, pre { background: var(--code-bg); border-radius: 4px; }
code { padding: 2px 6px; font-size: 0.92em; }
pre  { padding: 14px 18px; overflow-x: auto; }
table { border-collapse: collapse; width: 100%; margin: 16px 0; }
th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
th { background: #fafafa; }
.note  { padding: 16px 20px; background: var(--note-bg);  border: 1px solid var(--twx-yellow); border-radius: 5px; margin: 20px 0; }
.warn  { padding: 16px 20px; background: var(--warn-bg);  border: 1px solid var(--warn-border); border-radius: 5px; margin: 20px 0; }
.tip   { padding: 16px 20px; background: var(--tip-bg);   border: 1px solid var(--tip-border);  border-radius: 5px; margin: 20px 0; }
.page-break { page-break-after: always; }
.footer { margin-top: 60px; padding-top: 20px; border-top: 1px solid #eee; font-size: 0.85em; color: #777; text-align: center; }
.screenshot {
    max-width: 30%; /* Bild nimmt maximal 60% der Textbreite ein */
    height: auto;
    display: block;
    margin: 20px 20px; /* Abstand oben/unten */
    border: 1px solid #ddd; /* Optionaler Rahmen */
}
.screenshot-wide {
    max-width: 60%; /* Bild nimmt maximal 60% der Textbreite ein */
    height: auto;
    display: block;
    margin: 20px 20px; /* Abstand oben/unten */
    border: 1px solid #ddd; /* Optionaler Rahmen */
}
</style>

<!-- HEADER -->
<table style="border:none; margin-bottom:40px;">
  <tr style="border:none;">
    <td style="border:none; vertical-align:middle;">
      <img src="images/optigem-signet.svg" alt="OPTIGEM Signet" height="60">
    </td>
    <td style="border:none; vertical-align:middle; padding-left:20px;">
      <h1 style="border:none; margin:0; padding:0;">OPTIGEM WEB Event Plugin</h1>
      <p style="margin:4px 0 0 0; color:#777;">Benutzerhandbuch &mdash; Version 1.2.0-rc1 &mdash; TWx Software</p>
    </td>
    <td style="border:none; vertical-align:middle; text-align:right;">
      <img src="images/TWX_LOGO_576x384.svg" alt="TWx Software Logo" height="120">
    </td>
  </tr>
</table>

---

## Inhalt

1. [Überblick](#1-überblick)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Plugin installieren](#3-plugin-installieren)
4. [Grundkonfiguration (Admin-Einstellungen)](#4-grundkonfiguration-admin-einstellungen)
5. [Formular-Builder und Vorlagen](#5-formular-builder-und-vorlagen)
6. [Modus 1 – Shortcode](#6-modus-1--shortcode)
7. [Modus 2 – WPForms](#7-modus-2--wpforms)
8. [Modus 3 – Elementor Forms](#8-modus-3--elementor-forms)
9. [Referenz: alle Felder](#9-referenz-alle-felder)
10. [Standalone-Betrieb](#10-standalone-betrieb)
11. [Fehlerbehebung](#11-fehlerbehebung)

---

<div class="page-break"></div>

## 1. Überblick

Das **OPTIGEM WEB Event Plugin** verbindet Ihr WordPress-Anmeldeformular direkt mit der
REST-API Ihrer OPTIGEM WEB Installation. Teilnehmer füllen ein Formular auf Ihrer Website
aus; das Plugin verpackt die Daten als JSON und sendet sie an den Endpunkt
`/api/registrations` Ihrer OPTIGEM WEB Instanz.

```
Besucher → WordPress-Formular oder Standalone-Seite → Plugin → OPTIGEM WEB REST-API
```

Das Plugin unterstützt folgende Formularwege:

| Weg | Geeignet für | Formularerstellung |
|---|---|---|
| **Shortcode** | Eigene Seiten ohne zusätzliches Form-Plugin | Konfiguration direkt im `[oweb-form]`-Shortcode |
| **Formular-Builder** | Eigene Formulare mit gespeicherten Definitionen | Zeilenbasierter Builder unter **OPTIGEM Web Event → Form Creator** |
| **WPForms** | Nutzer des WPForms-Plugins | Formular-Editor von WPForms |
| **Elementor Forms** | Nutzer des Elementor Pro Page-Builders | Elementor Form-Widget |
| **Standalone** | Betrieb ohne WordPress | Gespeicherte JSON-Definition über `OWEB_FORM_ID` in `index.php` |

Zusätzlich bietet das Plugin einen optionalen Schutz von Shortcode-Formularen durch
Google reCAPTCHA v3, einen Vorlagenmanager für System- und Benutzervorlagen sowie
Unterstützung für Mehrfachanmeldungen, Erziehungsberechtigte, Rechnungsempfänger und
die OPTIGEM-API-v26.2-Felder.

---

## 2. Voraussetzungen

| Anforderung | Details |
|---|---|
| WordPress | Version 6.6 oder neuer (nur für den WordPress-Betrieb) |
| PHP | Version 8.0 oder neuer |
| PHP-Erweiterung | OpenSSL wird zum verschlüsselten Speichern von API-Key und reCAPTCHA-Secret benötigt |
| OPTIGEM WEB | Version 24.1 oder neuer; Funktionen der API v26.2 erfordern OPTIGEM WEB 26.2 oder neuer |
| HTTPS | OPTIGEM WEB muss über HTTPS (Port 443) erreichbar sein |
| API-Key | Muss in den Systemeinstellungen von OPTIGEM WEB angelegt sein |
| Mandant | Die Mandantennummer Ihrer OPTIGEM WEB Instanz |
| Projektnummer | Das Event muss als Projekt in OPTIGEM angelegt sein |
| Optional: reCAPTCHA v3 | Google-reCAPTCHA-v3-Schlüsselpaar (Site Key und Secret Key) |

<div class="note">
<strong>ℹ️ Hinweis:</strong> Für den Modus <em>WPForms</em> muss das WPForms-Plugin
installiert und aktiviert sein. Für den Modus <em>Elementor Forms</em> wird
Elementor Pro benötigt. Der Formular-Builder, die Vorlagenverwaltung und der
Shortcode-Modus funktionieren ohne zusätzliche Formular-Plugins.
</div>

---

## 3. Plugin installieren

### Schritt 1 – Plugin-ZIP herunterladen

Laden Sie die aktuelle, installierbare ZIP-Datei `oweb-event-<version>.zip` von den
[GitHub Releases](https://github.com/TWx-Software/oweb-event/releases) herunter. Zu jedem
Release gehören außerdem eine Prüfsumme (`SHA256SUMS.txt`) und automatisch erzeugte
Quellcode-Archive.

<div class="warn">
<strong>⚠️ Wichtig:</strong> Verwenden Sie ausschließlich die Release-Datei
<code>oweb-event-&lt;version&gt;.zip</code>. Die automatisch von GitHub erzeugten
<strong>Source code</strong>-Archive sind keine installierbaren WordPress-Plugin-Pakete.
</div>

### Schritt 2 – Plugin in WordPress hochladen

1. Öffnen Sie im WordPress-Dashboard **Plugins → Installieren**.
2. Klicken Sie auf **„Plugin hochladen"**.
3. Wählen Sie die heruntergeladene Datei `oweb-event-<version>.zip` aus und klicken Sie
   auf **„Jetzt installieren"**.
4. Klicken Sie anschließend auf **„Plugin aktivieren"**.

Die ZIP-Datei entpackt das Plugin nach `wp-content/plugins/oweb-event`. Enthalten sind
die Laufzeitdateien, Formulare, Vorlagen, Assets und die Lizenz- und Hinweisdateien;
Tests und Entwicklungswerkzeuge sind nicht Bestandteil des Release-Pakets.

<!-- Bild einfügen: Datei "images/01-plugin-upload.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Plugin hochladen](images/01-plugin-upload.png) -->

### Schritt 3 – Aktivierung prüfen

Nach der Aktivierung erscheint in der linken Admin-Seitenleiste der Eintrag
**„OPTIGEM Web Event"** mit dem OPTIGEM-Signet als Icon. Darunter stehen die
Einstellungen sowie die Seiten **Form Creator** und **Form Vorlagen** zur Verfügung.


![Admin-Menü](images/02-admin-menu.png)

---

## 4. Grundkonfiguration (Admin-Einstellungen)

Navigieren Sie zu **OPTIGEM Web Event** in der Admin-Seitenleiste.
Sie sehen die Einstellungsseite mit den folgenden Feldern:

![Admin-Einstellungen](images/03-admin-settings.png)

### Felder der Einstellungsseite

| Feld | Beschreibung | Beispiel |
|---|---|---|
| **REST API URL** | Vollständige URL zum API-Endpunkt der OPTIGEM WEB Instanz | `https://optigem.meine-org.de/api/registrations` |
| **API Key** | Geheimer Schlüssel aus den OPTIGEM-Systemeinstellungen | `xKs9!mQ2...` |
| **Integrationsmodus** | Welcher Formular-Typ verwendet wird: `Shortcode Only`, `WPForms` oder `ElementorForms` | `Shortcode Only` |
| **Mandant** | Numerische Mandantennummer der OPTIGEM WEB Instanz | `1` |
| **Shortcode reCAPTCHA aktivieren** | Aktiviert die Google-reCAPTCHA-v3-Prüfung für Shortcode-Formulare | deaktiviert / aktiviert |
| **Shortcode reCAPTCHA Site Key** | Öffentlicher Site Key aus der Google-reCAPTCHA-Konsole | `6Lc...` |
| **Shortcode reCAPTCHA Secret Key** | Geheimer Schlüssel; wird verschlüsselt gespeichert | `6Lc...` |
| **Shortcode reCAPTCHA Mindestscore** | Mindestbewertung zwischen `0.0` und `1.0`; Standard ist `0.5` | `0.5` |
| **Shortcode reCAPTCHA Action** | Erwartete Action der reCAPTCHA-Antwort; nur Kleinbuchstaben, Zahlen und Unterstriche | `oweb_shortcode_submit` |

### Schritt-für-Schritt

1. Tragen Sie die **REST API URL** ein
   (z. B. `https://optigem.meine-org.de/api/registrations`).
2. Fügen Sie den **API Key** ein (aus den Systemeinstellungen von OPTIGEM WEB).
3. Wählen Sie den **Integrationsmodus** passend zu Ihrem Formular-Typ.
4. Tragen Sie die **Mandantennummer** ein.
5. Optional: Konfigurieren Sie reCAPTCHA v3 wie unten beschrieben.
6. Klicken Sie auf **„Einstellungen speichern"**.

API-Key und reCAPTCHA-Secret-Key werden verschlüsselt in der WordPress-Datenbank
gespeichert. Lassen Sie ein bereits befülltes Passwortfeld leer, um den vorhandenen
Schlüssel zu behalten. Die Verschlüsselung verwendet die WordPress-Salts (`wp_salt()`);
nach einer Änderung der Salts müssen die Schlüssel gegebenenfalls neu eingetragen werden.

<div class="warn">
<strong>⚠️ Sicherheitshinweis:</strong> Geben Sie API-Key, reCAPTCHA-Secret oder andere
Geheimnisse niemals in öffentlich sichtbaren Shortcodes, Formulartexten oder
Exportdateien an. Nehmen Sie solche Werte ausschließlich in den geschützten
Admin-Einstellungen vor.
</div>

### 4.1 Google reCAPTCHA v3 (optional)

reCAPTCHA v3 schützt **Shortcode-Formulare** – also Formulare aus `[oweb-form]` und
`[oweb-form-created]`. WPForms- und Elementor-Formulare werden nicht über diese
Einstellung geprüft.

1. Legen Sie in der Google-reCAPTCHA-Konsole einen Schlüssel vom Typ **v3** für Ihre
   Website an.
2. Tragen Sie **Site Key** und **Secret Key** in den Admin-Einstellungen ein.
3. Aktivieren Sie **„Shortcode-Formulare mit Google reCAPTCHA v3 schützen"**.
4. Lassen Sie den **Mindestscore** zunächst auf `0.5` und die **Action** auf
   `oweb_shortcode_submit`. Höhere Scores blockieren eher verdächtige Einsendungen,
   niedrigere Scores lassen mehr Einsendungen durch.
5. Speichern Sie die Einstellungen und testen Sie ein Formular im Frontend.

Bei jeder Formularübermittlung fordert das Plugin clientseitig ein Token für die
konfigurierte Action an und verifiziert es serverseitig bei Google. Schlägt die Prüfung
fehl oder ist die Konfiguration unvollständig, wird die Anmeldung nicht an OPTIGEM
gesendet und im Formular eine Fehlermeldung angezeigt.

---

<div class="page-break"></div>

## 5. Formular-Builder und Vorlagen

Der Formular-Builder speichert komplette Formulardefinitionen als JSON. Diese können im
WordPress-Admin erstellt, bearbeitet, exportiert und importiert und anschließend über
den Shortcode `[oweb-form-created]` ausgegeben werden. Dieselben Definitionen werden
vom Standalone-Betrieb verwendet.

### 5.1 Formular-Builder öffnen

Navigieren Sie zu **OPTIGEM Web Event → Form Creator**.

- Die Listenansicht zeigt ID, Titel, den fertigen Shortcode und die Aktionen
  **Bearbeiten**, **Exportieren** und **Löschen**.
- Mit **„Neues Formular erstellen"** öffnen Sie den Builder.
- Beim Bearbeiten eines bestehenden Formulars bleibt die ID unveränderlich.

### 5.2 Formular-Eigenschaften

| Feld | Beschreibung |
|---|---|
| **ID** | Eindeutiger Kurzname ohne Leerzeichen; erlaubt sind Buchstaben, Zahlen, `_` und `-`. Wird im Shortcode `[oweb-form-created id="…"]` verwendet. |
| **Titel** | Überschrift des Formulars. |
| **Einleitungstext** | Text unterhalb des Titels. |
| **Button-Beschriftung** | Text des Absende-Buttons. |
| **Einzelpersonenmodus** | Blendet die Möglichkeit aus, weitere Teilnehmer hinzuzufügen. |
| **Betreuer-Button anzeigen** | Ergänzt die Schaltfläche zum Hinzufügen einer betreuten/rechnungsstellenden Person. |
| **Tags** | Kommagetrennte Verhaltens-Tags, z. B. `oweb_guardian_billing`, `oweb_dryrun`. |

### 5.3 Formularaufbau mit Reihen

Ein Formular besteht aus geordneten Reihen. Über die Werkzeugleiste wählen Sie einen
Reihentyp und fügen ihn hinzu; innerhalb jeder Reihe können Sie weitere Reihen oberhalb
oder unterhalb einfügen, Reihen verschieben oder entfernen.

| Reihentyp | Zweck |
|---|---|
| **Feld** | Formularfeld für ein bekanntes API-Feld (Autovervollständigung im Builder) |
| **Überschrift** | Abschnittsüberschrift/Trennlinie |
| **Trenner** | Unsichtbarer Zeilenumbruch im Grid |
| **Abschnitt (Feldset)** | Beginnt einen neuen Formularabschnitt |
| **Projektnummer** | Feste Projektnummer oder Auswahl mehrerer Projekte |
| **Verstecktes Feld** | Freies Hidden-Feld mit Name und Wert |
| **Teilnehmer-Block** | Markiert den Beginn eines weiteren Teilnehmerobjekts |
| **Einzelpersonenmodus** | Kennzeichnet ein Formular ohne weitere Teilnehmer |

Für eine **Feld**-Reihe stehen unter anderem folgende Einstellungen bereit:

| Einstellung | Bedeutung |
|---|---|
| **API-Feld** | Name des bekannten API-Feldes, z. B. `firstname`, `emailprivate` oder `custom1` |
| **Platzhalter** | Platzhaltertext im Eingabefeld |
| **Pflicht** | Setzt das HTML-Attribut `required` |
| **Betreuer** | Ordnet das Feld dem Guardian-/Rechnungsempfängerobjekt zu (`g_`) |
| **Fix / Fester Wert** | Blendet das Feld aus und sendet einen festen Wert |
| **Rechnungsempfänger** | Kennzeichnet ein Feld des Rechnungsempfängerobjekts (`ir_`) |
| **Rechtl. Betreuer (lg_)** | Kennzeichnet ein Feld eines rechtlichen Betreuers; mit **Betreuer-Gruppe** (`lg`, `lg2_`, …) werden mehrere Betreuer unterschieden |
| **Spezial** | `box` (Auswahlfeld), `text` (Textfeld mit eigenem Titel), `atb` (Datenschutz-Checkbox mit Link) oder `atb_accepted` (Bestätigungstext) |
| **Titel** | Eigenes Label für `box`-, `text`- oder `atb_accepted`-Felder |
| **Typ** | Eingabetyp `text`, `date`, `email`, `tel`, `number` oder `url` |
| **Optionen** | Bei `box`/`s-box`: eine Option pro Zeile im Format `Schlüssel=Label` (oder nur `Label`) |
| **Link** | Datenschutz-URL bei `atb` |
| **Bestätigungstext** | Hinweistext bei `atb_accepted` |

Bei einer **Projektnummer**-Reihe aktivieren Sie **Mehrere Projekte**, um mehrere
Projektnummern anzubieten. Tragen Sie dann unter **Projekte** eine Nummer pro Zeile im
Format `Nummer=Label` ein. Ohne Mehrfachauswahl genügt die Angabe einer festen
Projektnummer.

### 5.4 Speichern, Exportieren und Importieren

- **Speichern** legt die Definition im aktiven Formularspeicher ab. In WordPress sind
  das Beiträge des internen Typs `oweb_form`, deren JSON in den Beitragsmetadaten liegt.
- **Exportieren** lädt die Definition als JSON-Datei herunter.
- **Importieren** liest eine zuvor exportierte JSON-Definition aus der Listenansicht ein.
- **Löschen** entfernt die gespeicherte Definition.

Die JSON-Definition enthält die Formular-Eigenschaften und die Liste der Reihen. Sie
kann zwischen WordPress-Installationen und dem Standalone-Betrieb ausgetauscht werden.

### 5.5 Gespeichertes Formular ausgeben

Verwenden Sie den Shortcode mit der ID des gespeicherten Formulars:

```
[oweb-form-created id="example"]
```

Der Shortcode rendert Titel, Einleitungstext und alle Reihen der gespeicherten
Definition. Ist die ID unbekannt oder leer, gibt er nichts aus. Der
Integrationsmodus in den Einstellungen sollte auf **Shortcode Only** stehen.

### 5.6 Formular-Vorlagen verwalten

Navigieren Sie zu **OPTIGEM Web Event → Form Vorlagen**. Die Seite gruppiert Vorlagen
nach Kategorie und zeigt die Quelle **System** oder **Benutzer**.

- **Systemvorlagen** werden mit dem Plugin ausgeliefert (Verzeichnis `forms/templates`)
  und sind schreibgeschützt. Sie dienen als neutrale Beispiele und Ausgangspunkt für
  eigene Formulare.
- **Benutzervorlagen** liegen in WordPress unter `wp-content/oweb-templates` (außerhalb
  des Plugin-Verzeichnisses, damit sie Plugin-Updates überstehen) bzw. im
  Standalone-Betrieb unter `forms/user-templates`. Sie können importiert, exportiert und
  gelöscht werden.
- Mit **„Verwenden"** öffnen Sie den Builder mit den Werten der Vorlage. Alternativ
  wählen Sie beim Anlegen eines neuen Formulars im Builder eine Vorlage aus. Änderungen
  am Formular wirken sich nicht auf die Vorlage aus.
- **„Vorlage importieren"** erwartet eine JSON-Datei im selben Definitionsformat.

---

<div class="page-break"></div>

## 6. Modus 1 – Shortcode

Im Shortcode-Modus erzeugt das Plugin das komplette HTML-Formular selbst. Sie
beschreiben das Formular deklarativ im WordPress-Editor – ohne eigenes HTML oder
ein zusätzliches Plugin.

### 6.1 Integrationsmodus setzen

Setzen Sie in den Admin-Einstellungen (→ Abschnitt 4) den **Integrationsmodus** auf
**„Shortcode Only"**.

### 6.2 Shortcode in eine Seite einbauen

1. Öffnen Sie die gewünschte WordPress-Seite im Editor.
2. Fügen Sie einen **Shortcode-Block** (Gutenberg) oder im Classic Editor ein
   Textfeld hinzu.
3. Grundstruktur:

```
[oweb-form
    type="dynamic"
    id="generic"
    project_number=100
]Titel des Formulars[/oweb-form]
```

Der Text zwischen `[oweb-form …]` und `[/oweb-form]` wird als **Überschrift**
des Formulars angezeigt.

<!-- Bild einfügen: Datei "images/04-shortcode-editor.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Shortcode im Gutenberg-Editor](images/04-shortcode-editor.png) -->

### 6.3 Vollständiges Beispiel

Das folgende Beispiel zeigt einen realen Shortcode mit Pflichtfeldern, einer
auswählbaren Preiskategorie, benutzerdefinierten Feldern und einer Rechnungsadresse
(Guardian-Objekt):

```
[oweb-form
    type="dynamic"
    id="generic"
    project_number=100
    submit_button_text="Jetzt anmelden"

    line1="Angaben Teilnehmer:in"
    participant=""
    r_personaltitle="s-box:Anrede/Herr/Frau"
    professionaltitle="s-text:Titel (Dr. etc.):/Hier den Titel eintragen ..."
    separator1=""
    r_firstname=""
    r_lastname=""
    r_street=""
    r_postalcode=""
    r_city=""
    country=""
    r_emailprivate=""
    r_dateofbirth=""

    pricecategory="s-box:Preiskategorie/Standard=Standard/Ermäßigt=Ermäßigt"

    line2="Sonstiges"
    custom1="s-text:Organisation oder Gemeinde/Bitte eintragen ..."

    custom_field_block=""
    line3="Rechnungsadresse (falls abweichend)"
    g_firstname=""
    g_lastname=""
    g_street=""
    g_postalcode=""
    g_city=""
    g_country=""
    g_emailbusiness="E-Mail"
]Beispielveranstaltung[/oweb-form]
```

<!-- Bild einfügen: Datei "images/05-shortcode-frontend.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Fertiges Formular im Frontend](images/05-shortcode-frontend.png) -->

### 6.4 Shortcode-Parameter Referenz

#### Allgemeine Parameter

| Parameter | Pflicht | Beschreibung | Beispiel |
|---|---|---|---|
| `type` | Nein | Formulartyp. Aktuell immer `dynamic`. | `type="dynamic"` |
| `id` | Nein | Formular-Template. Aktuell immer `generic`. | `id="generic"` |
| `project_number` | **Ja** | Projektnummer des Events in OPTIGEM | `project_number=100` |
| `submit_button_text` | Nein | Beschriftung des Absende-Buttons (Standard: „Einreichen") | `submit_button_text="Anmelden"` |
| `info` | Nein | Infotext unterhalb der Überschrift | `info="Bitte alle Felder ausfüllen."` |
| `single_person_mode` | Nein | Blendet den Button „Weitere Person" aus | `single_person_mode=""` |

#### Struktur-Parameter

| Parameter | Beschreibung |
|---|---|
| `participant=""` | **Trennmarke** für einen neuen Teilnehmer. Erzeugt ein neues Teilnehmer-Objekt. Wird bei Formularen mit mehreren Teilnehmern benötigt. |
| `line1="Überschrift"` | Erzeugt einen visuellen Trennstrich mit fetter Beschriftung (Abschnitt). Die Zahl ist frei wählbar. |
| `separator1=""` | Erzeugt einen unsichtbaren Zeilenumbruch im Grid (neue Zeile ohne Beschriftung). |
| `custom_field_block=""` | Schließt den aktuellen Fieldset und öffnet einen neuen – z. B. für Rechnungsadresse. |

#### Feld-Präfixe

| Präfix | Bedeutung |
|---|---|
| *(kein Präfix)* | Optionales Feld |
| `r_` | **Pflichtfeld** – setzt das HTML-`required`-Attribut |
| `g_` | Feld gehört zum **Guardian-Objekt** (Erziehungsberechtigter) |
| `ir_` | Feld gehört zum **Rechnungsempfängerobjekt** (`invoiceRecipient`) |
| `lg_` / `lg<n>_` | Feld eines **rechtlichen Betreuers** (`legalGuardian`); `lg2_`, `lg3_` usw. gruppieren weitere Betreuer |
| `fix_` | Feld ist **versteckt** mit festem Wert – der Benutzer sieht es nicht |

Präfixe lassen sich **kombinieren**: `r_g_street=""` = Pflicht-Straßenfeld im
Guardian-Objekt. Die speziellen Felder `legalguardian=""` (Schaltfläche zum Anlegen
eines Guardians) und `legalguardianreference` (Verweis auf einen Betreuer) werden
ebenfalls unterstützt.

#### Feld-Wert-Sondersyntax

| Syntax | Beschreibung | Beispiel |
|---|---|---|
| *(leer)* `""` | Platzhalter aus der internen Felddefinition verwenden | `r_firstname=""` |
| `"Beliebiger Text"` | Überschreibt den Standard-Platzhalter | `emailprivate="Ihre E-Mail-Adresse"` |
| `s-box:Titel/key1=Label1/key2=Label2` | Erzeugt ein **Dropdown** (`<select>`) | `s-box:Anrede/Herr/Frau` |
| `s-text:Titel/Platzhalter` | Erzeugt ein **Textfeld mit eigenem Label**; optional `type=date` usw. | `s-text:Organisation/Bitte eintragen ...` |
| `s-atb:URL` | Erzeugt eine **Datenschutz-Checkbox** mit anklickbarem Link | `s-atb:https://example.de/atb` |
| `s-atb-accepted:Text` | Erzeugt ein **Bestätigungsfeld** (Freitext-Unterschrift) | `s-atb-accepted:Ich bestätige hiermit ...` |
| `s-multi:Titel/ProjNr=Label/…` | Erzeugt **Checkboxen für mehrere Projekte** gleichzeitig | *(s. Abschnitt 6.5)* |

#### Festes Feld (fix_)

```
fix_pricecategory="Standard"
```

Das Feld `pricecategory` wird mit dem Wert `Standard` vorbelegt und dem Benutzer
**nicht** angezeigt. Sinnvoll, wenn es nur eine Preiskategorie gibt.

### 6.5 Mehrere Projekte (Multi-Project)

Mit der `s-multi:` Syntax können Teilnehmer sich gleichzeitig für **mehrere
Projekte** anmelden. Jede vom Benutzer angehakte Projektnummer löst einen
**separaten API-Request** aus.

```
project_number="s-multi:Bitte Projekt wählen
    /100=Projekt A | Termin 1
    /200=Projekt B | Termin 2
    /300=Projekt C | Termin 3"
```

<!-- Bild einfügen: Datei "images/06-shortcode-multiproject.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Multi-Project Checkboxen im Formular](images/06-shortcode-multiproject.png) -->

---

<div class="page-break"></div>

## 7. Modus 2 – WPForms

Im WPForms-Modus erstellen Sie das Formular im **WPForms Form Builder** und steuern
die Datenübergabe an das Plugin über die **Feld-Labels** und **Form Tags**.

### 7.1 Integrationsmodus setzen

Setzen Sie in den Admin-Einstellungen den **Integrationsmodus** auf **„WPForms"**.

### 7.2 Formular in WPForms anlegen

1. Navigieren Sie zu **WPForms → Neu hinzufügen**.
2. Wählen Sie ein **leeres Formular** oder importieren Sie die mitgelieferte
   Beispielvorlage unter `templates/wpforms/` (`wpforms-form-export-12-16-2025.json`,
   dazu der PHP-Export). Die Vorlage enthält neutrale Beispielwerte und muss an das
   eigene Projekt angepasst werden.
3. Fügen Sie die benötigten Felder hinzu.

<!-- Bild einfügen: Datei "images/07-wpforms-builder.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![WPForms Form Builder](images/07-wpforms-builder.png) -->

### 7.3 Felder korrekt benennen

Das Plugin erkennt Felder ausschließlich über das **Feld-Label** (nicht über den
Platzhalter oder die interne Feld-ID). Das Label muss der **Shortcode-ID (Datenfeld-ID)** des
jeweiligen API-Feldes entsprechen. Groß-/Kleinschreibung wird ignoriert.

**Steuerfelder (als Hidden Fields anlegen):**

| WPForms Label | Beschreibung | Feldtyp |
|---|---|---|
| `participant` | Markiert den Beginn eines neuen Teilnehmer-Objekts | Hidden Field (Wert: leer) |
| `project_number` | Projektnummer (überschreibt Admin-Einstellung) | Hidden Field (Wert: z. B. `100`) |

**Persönliche Daten:**

| WPForms Label | API-Feld (JSON) | WPForms Feldtyp |
|---|---|---|
| `firstname` | `firstname` | Name / Text |
| `lastname` | `lastname` | Text |
| `emailprivate` | `emailPrivate` | E-Mail |
| `phoneprivate` | `phonePrivate` | Telefon |
| `dateofbirth` | `dateOfBirth` | Datum |
| `street` | `street` | Text |
| `postalcode` | `postalCode` | Text |
| `city` | `city` | Text |
| `country` | `country` | Text / Dropdown |
| `pricecategory` | `pricecategory` | Text / Dropdown |
| `custom1` … `custom14` | `custom1` … `custom14` | Text |

**Guardian-Felder** (Rechnungsadresse) werden mit dem Präfix `g_` als Label angegeben:

| WPForms Label | Bedeutung |
|---|---|
| `g_firstname` | Vorname der Rechnungsperson |
| `g_lastname` | Nachname der Rechnungsperson |
| `g_street` | Straße der Rechnungsperson |
| `g_postalcode` | PLZ der Rechnungsperson |
| `g_city` | Ort der Rechnungsperson |
| `g_country` | Land der Rechnungsperson |
| `g_emailbusiness` | Geschäftliche E-Mail der Rechnungsperson |

<div class="note">
<strong>ℹ️ Tipp:</strong> Blenden Sie die Steuerfelder <code>participant</code> und
<code>project_number</code> als <strong>Hidden Fields</strong> an, damit die
Benutzeroberfläche sauber bleibt. Der Wert wird direkt im Feld-Editor eingetragen.
</div>

<!-- Bild einfügen: Datei "images/08-wpforms-field-label.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![WPForms Feld mit korrektem Label](images/08-wpforms-field-label.png) -->

<div class="warn">
<strong>⚠️ Wichtig:</strong> Bei aktivem Integrationsmodus <em>WPForms</em> verarbeitet
das Plugin alle WPForms-Übermittlungen auf der Website. Stellen Sie sicher, dass jedes
WPForms-Formular entweder für OPTIGEM bestimmt ist oder der Modus auf
„Shortcode Only" zurückgestellt wird.
</div>

### 7.4 Form Tags konfigurieren

Form Tags steuern das Verhalten des Plugins für ein spezifisches Formular.
Sie werden in den **Formular-Einstellungen unter „Tags"** eingetragen.

<!-- Bild einfügen: Datei "images/09-wpforms-tags.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![WPForms Einstellungen – Tags-Feld](images/09-wpforms-tags.png) -->

| Tag | Wirkung |
|---|---|
| `oweb_dryrun` | Formular wird verarbeitet, aber **nicht** an die API gesendet (Test-Modus) |
| `oweb_guardian_billing` | Das Guardian-Objekt wird als **Rechnungsadresse** dem ersten Teilnehmer zugeordnet |
| `oweb_position_before` | Verschiebt die Feldbeschreibung **über** das Feld (statt darunter) |

### 7.5 Datumsformat konfigurieren

Die OPTIGEM API erwartet Datumsfelder im Format **ISO 8601** (`YYYY-MM-DD`,
z. B. `2025-03-15`). Das Plugin registriert dieses Format automatisch in WPForms.

Stellen Sie das Format im Datumsfeld explizit auf **`Y-m-d`** ein:

1. Klicken Sie auf das Datumsfeld im Form Builder.
2. Öffnen Sie den Reiter **„Erweitert"** → **„Datumsformat"**.
3. Wählen Sie `Y-m-d`.

<!-- Bild einfügen: Datei "images/10-wpforms-date-format.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![WPForms Datumsformat-Einstellung](images/10-wpforms-date-format.png) -->

### 7.6 Formular auf einer Seite einbetten

1. Öffnen Sie die gewünschte WordPress-Seite im Editor.
2. Fügen Sie den **WPForms-Block** (Gutenberg) hinzu und wählen Sie Ihr Formular.
3. Alternativ: Shortcode `[wpforms id="123"]` einfügen.
4. Seite speichern und veröffentlichen.

---

<div class="page-break"></div>

## 8. Modus 3 – Elementor Forms

Im Elementor-Modus wird das Formular mit dem **Elementor Pro Form-Widget** erstellt.
Das Plugin hängt sich automatisch in das Action-System von Elementor ein.

### 8.1 Integrationsmodus setzen

Setzen Sie in den Admin-Einstellungen den **Integrationsmodus** auf
**„ElementorForms"**.

### 8.2 Formular mit Elementor erstellen

1. Öffnen Sie den Elementor Page Builder auf der gewünschten Seite.

<img src="images/11-elementor-edit.png" class="screenshot-wide">

2. Ziehen Sie das **Form-Widget** in Ihren Layout-Bereich.

<img src="images/11-elementor-widget.png" class="screenshot">

3. Fügen Sie die Felder über den Widget-Panel hinzu.


### 8.3 Felder korrekt konfigurieren

Elementor übergibt Felder über die **„ID"** des jeweiligen Feldes (im Feld-Panel
unter **„Erweitert" → „ID"**). Die ID muss der **Datenfeld-ID** des jeweiligen
API-Feldes entsprechen. Groß-/Kleinschreibung wird ignoriert.

<img src="images/12-elementor-field-id.png" class="screenshot-wide">

**Steuerfelder (als Hidden anlegen):**

| Steuerungs-Art | Feldtyp | Identifikation | Default Value / Wert |
|---|---|---|---|
| `project_number` (Projektnummer) | Hidden | Feld-ID: **`project_number`** | z. B. `100` |
| `oweb_guardian_billing` (Rechnungsadresse) | Hidden | Label: **`tag`** (Feld-ID frei wählbar) | **`oweb_guardian_billing`** |

**Persönliche Daten:**

| Elementor Feld-ID | API-Feld (JSON) | Elementor Feldtyp |
|---|---|---|
| `firstname` | `firstname` | Text |
| `lastname` | `lastname` | Text |
| `emailprivate` | `emailPrivate` | E-Mail |
| `phoneprivate` | `phonePrivate` | Tel |
| `dateofbirth` | `dateOfBirth` | Date |
| `street` | `street` | Text |
| `postalcode` | `postalCode` | Text |
| `city` | `city` | Text |
| `country` | `country` | Text / Select |
| `pricecategory` | `pricecategory` | Text / Select |
| `custom1` … `custom14` | `custom1` … `custom14` | Text |

**Guardian-Felder** (Rechnungsadresse): Feld-ID mit Präfix `g_` angeben –
analog zum Shortcode-Modus (z. B. `g_firstname`, `g_street`).

<div class="warn">
<strong>⚠️ Wichtig:</strong> Es muss ein Tag mit dem Namen (Label) <code>tag</code> und dem Standardwert (Default Value) <code>oweb_guardian_billing</code> als Hidden-Feld angelegt werden. Nur dann erkennt das Plugin, dass das Guardian-Objekt als Rechnungsadresse verwendet werden soll.
</div>

**Mehrere Teilnehmer:** Das Plugin erkennt mehrere Teilnehmer anhand des Feldes
mit der ID `firstname`. Gibt es im Formular mehrere Felder mit dieser ID, wird
für jeden Wert ein separates Teilnehmer-Objekt angelegt.

<div class="warn">
<strong>⚠️ Wichtig:</strong> Die Multi-Teilnehmer Registrierung wird in Elementor mittels des Plugins <code>"Repeater Fields for Elementor Forms"</code> umgesetzt. Dieses Plugin fügt die Felder "Repeater Start" und "Repeater End" hinzu, die jeweils den Anfang oder das Ende der Wiederholschleife markieren.
</div>

<img src="images/12-elementor-repeater-start.png" class="screenshot">
<img src="images/12-elementor-repeater-end.png" class="screenshot">

### 8.4 Projektnummer übergeben

1. Fügen Sie im Form-Widget ein neues Feld vom Typ **„Hidden"** ein.
2. Setzen Sie die **Feld-ID** auf `project_number`.
3. Tragen Sie als **„Default Value"** die Projektnummer ein (z. B. `100`).

<!-- Bild einfügen: Datei "images/13-elementor-project-number.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Elementor Hidden Field für project_number](images/13-elementor-project-number.png) -->

### 8.5 Tags über Hidden Fields übergeben

Tags steuern das Plugin-Verhalten und werden als **Hidden Fields mit dem
Label `tag`** übergeben. Für jeden Tag wird ein eigenes Hidden Field benötigt.

| Einstellung | Wert |
|---|---|
| **Feldtyp** | Hidden |
| **Label** | `tag` |
| **ID** | frei wählbar (z. B. `tag_dryrun`) |
| **Default Value** | Name des Tags (z. B. `oweb_dryrun`) |

Verfügbare Tags:

| Tag-Wert | Wirkung |
|---|---|
| `oweb_dryrun` | Verarbeiten ohne API-Versand (Test-Modus) |
| `oweb_guardian_billing` | Guardian-Objekt als Rechnungsadresse dem ersten Teilnehmer zuordnen |

<!-- Bild einfügen: Datei "images/14-elementor-tag.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Elementor Hidden Field für Tag](images/14-elementor-tag.png) -->

### 8.6 Actions und Fehlerbehandlung

Das Plugin hängt sich automatisch per WordPress-Hook in alle Elementor-Formulare
ein, sobald der Modus „ElementorForms" aktiv ist. Eine manuelle Action-Konfiguration
in den Formular-Einstellungen ist nicht nötig.

Bei einem Fehler (z. B. API nicht erreichbar oder 400-Antwort) zeigt das Plugin
eine Fehlermeldung direkt im Elementor-Formular an.

<div class="note">
<strong>ℹ️ Hinweis:</strong> Im Modus „ElementorForms" verarbeitet das Plugin nur
Elementor-Formulare, die ein Feld mit der ID <code>project_number</code> enthalten.
Andere Elementor-Formulare werden nicht an OPTIGEM gesendet. Prüfen Sie dennoch, dass
die Projektnummer im vorgesehenen Formular korrekt gesetzt ist; bei fehlenden oder
ungültigen Teilnehmerdaten zeigt Elementor eine Fehlermeldung an.
</div>

---

<div class="page-break"></div>

## 9. Referenz: alle Felder

Die folgende Tabelle listet alle unterstützten Felder des Plugins. Die
**Shortcode-ID** ist gleichzeitig der gesuchte Feld-Label (WPForms) bzw.
die Feld-ID (Elementor). Groß-/Kleinschreibung wird in allen Modi ignoriert.

### Personendaten (participant & legalGuardian)

| Shortcode-ID | API-Feld (JSON) | Typ | Max. | Beschreibung |
|---|---|---|---|---|
| `firstname` | `firstname` | text | 50 | Vorname |
| `lastname` | `lastname` | text | 50 | Nachname |
| `nameaffix` | `nameAffix` | text | 50 | Namenszusatz / Institution |
| `gender` | `gender` | select | – | `0` männlich · `1` weiblich · `2` neutral/sonstig |
| `personaltitle` | `personalTitle` | text | 30 | Anrede (Herr, Frau …) |
| `professionaltitle` | `professionalTitle` | text | 50 | Titel (Dr., Prof. …) |
| `salutation` | `salutation` | text | 80 | Briefanrede |
| `dateofbirth` | `dateOfBirth` | date | – | Geburtsdatum – ISO 8601: `YYYY-MM-DD` |
| `street` | `street` | text | 50 | Straße und Hausnummer |
| `postalcode` | `postalCode` | text | 10 | Postleitzahl |
| `city` | `city` | text | 50 | Ort / Stadt |
| `country` | `country` | select | 50 | Land |
| `email` | `email` | email | 255 | E-Mail (veraltet → `emailprivate` bevorzugen) |
| `emailprivate` | `emailPrivate` | email | 255 | Private E-Mail-Adresse |
| `emailbusiness` | `emailBusiness` | email | 255 | Geschäftliche E-Mail-Adresse |
| `phone` | `phone` | text | 50 | Telefon (veraltet → `phoneprivate` bevorzugen) |
| `phoneprivate` | `phonePrivate` | text | 50 | Private Telefonnummer |
| `phonebusiness` | `phoneBusiness` | text | 50 | Geschäftliche Telefonnummer |
| `mobilephoneprivate` | `mobilePhonePrivate` | text | 50 | Private Handynummer |
| `mobilephonebusiness` | `mobilePhoneBusiness` | text | 50 | Geschäftliche Handynummer |
| `nationality` | `nationality` | text | 30 | Nationalität |
| `birthname` | `birthname` | text | 50 | Geburtsname |
| `birthplace` | `birthplace` | text | 50 | Geburtsort |
| `hometown` | `hometown` | text | 50 | Heimatort |
| `profession` | `profession` | text | 50 | Beruf |
| `function` | `function` | text | 50 | Funktion |
| `denomination` | `denomination` | text | 25 | Konfession |
| `weddingdate` | `weddingDate` | date | – | Hochzeitsdatum – ISO 8601 |
| `baptismdate` | `baptismDate` | date | – | Taufdatum – ISO 8601 |
| `maritalstatus` | `maritalStatus` | select | 20 | Familienstand |
| `optigemid` | `optigemId` | number | – | OPTIGEM Personennummer |
| `isinvoicerecipient` | `isInvoiceRecipient` | checkbox | – | Teilnehmer ist Rechnungsempfänger |

### Teilnehmer-spezifische Felder

| Shortcode-ID | API-Feld (JSON) | Typ | Max. | Beschreibung |
|---|---|---|---|---|
| `referenceid` | `referenceId` | text | 50 | Eindeutiger Schlüssel innerhalb des Requests |
| `comment` | `comment` | text | – | Bemerkung (in der Projektzuordnung gespeichert) |
| `subscribetonewsletter` | `subscribeToNewsletter` | checkbox | – | Newsletter abonnieren |
| `pricecategory` | `pricecategory` | text | 100 | Preiskategorie-Bezeichnung oder Alias |
| `legalguardianreference` | `legalGuardianReference` | text | 50 | Verweis auf `referenceId` des Erziehungsberechtigten |
| `legalguardian` | `legalGuardian` | object | – | Kontaktdaten einer erziehungsberechtigten Person (kein Teilnehmer) |
| `custom1` | `custom1` | text | 100 | Benutzerdefiniertes Projektzuordnungsfeld 1 |
| `custom2` | `custom2` | text | 100 | Benutzerdefiniertes Projektzuordnungsfeld 2 |
| … | … | … | … | … |
| `custom14` | `custom14` | text | 100 | Benutzerdefiniertes Projektzuordnungsfeld 14 |

### Guardian-Felder (Rechnungsadresse / Erziehungsberechtigter)

Im Shortcode-Modus werden Guardian-Felder mit dem Präfix `g_` angegeben
(z. B. `g_firstname`). In WPForms und Elementor ebenfalls als Label/ID mit
dem Präfix `g_`. Der Guardian unterstützt denselben Feldsatz wie die
Personendaten-Tabelle oben.

Für abweichende Rechnungsempfänger und rechtliche Betreuer stehen im Shortcode und
im Formular-Builder zusätzlich die Präfixe `ir_` (Rechnungsempfängerobjekt) und
`lg_` / `lg<n>_` (rechtliche Betreuer, optional gruppiert) zur Verfügung. Ein
Rechnungsempfänger wird über `invoiceRecipient` übermittelt; rechtliche Betreuer über
`legalGuardian` und `legalGuardianReference`. Weitere Details zur neuen API enthalten
die [OPTIGEM-v26.2-API-Beschreibung](optigem_web_event_api_beschreibung_v26-2.md).

---

<div class="page-break"></div>

## 10. Standalone-Betrieb

Das Plugin kann ohne WordPress als PHP-Anwendung betrieben werden. Der Einstiegspunkt
ist `index.php` im Plugin-Verzeichnis. Er rendert eine gespeicherte Formulardefinition
und verarbeitet Formularübermittlungen vor jeder HTML-Ausgabe.

### 10.1 Voraussetzungen

- Webserver mit PHP 8.0 oder neuer und OpenSSL-Erweiterung
- Schreibbarer Zugriff auf das Plugin-Verzeichnis bzw. auf den konfigurierten
  Formularspeicher, sofern Definitionen als Dateien abgelegt werden
- OPTIGEM-API-Zugang mit API-Key, Mandant und Projektnummer

### 10.2 Umgebungsvariablen

Konfigurieren Sie die Anwendung über Umgebungsvariablen. Alternativ können die
zugehörigen Konstanten vor dem Laden von `config.php` definiert werden. Die
Verzeichnis-Konstanten werden nicht aus Umgebungsvariablen gelesen und müssen
gegebenenfalls vor `config.php` definiert werden.

| Umgebungsvariable | Konstante | Bedeutung |
|---|---|---|
| `OWEB_API_URL` | `OWEB_PLUGIN_API_URL` | REST-API-URL der OPTIGEM WEB Instanz |
| `OWEB_API_KEY` | `OWEB_PLUGIN_API_KEY` | API-Key |
| `OWEB_CLIENT_ID` | `OWEB_PLUGIN_CLIENT_ID` | Mandantennummer |
| `OWEB_PROJNUM` | `OWEB_PLUGIN_PROJNUM` | Optionale feste Standard-Projektnummer |
| `OWEB_FORM_ID` | `OWEB_PLUGIN_FORM_ID` | ID der anzuzeigenden Formulardefinition |
| `OWEB_DEV` | `OWEB_DEV` | Optional: `1`/`true` aktiviert Entwicklungs-Cache-Busting |
| – | `OWEB_FORM_DEFINITIONS_DIR` | Optional: Verzeichnis der Formdefinitionen, Standard `forms/definitions` |
| – | `OWEB_TEMPLATES_DIR` | Optional: Verzeichnis der Systemvorlagen, Standard `forms/templates` |
| – | `OWEB_USER_TEMPLATES_DIR` | Optional: Verzeichnis der Benutzervorlagen, Standard `forms/user-templates` |

### 10.3 Formular bereitstellen

1. Legen Sie eine Formulardefinition als JSON-Datei unter
   `forms/definitions/<id>.json` ab. Die `id` im JSON muss zur gewählten `OWEB_FORM_ID`
   passen. Als Ausgangspunkt können Sie eine Vorlage aus `forms/templates/` kopieren,
   z. B. `community_course_example.json`, und die Beispielwerte anpassen.
2. Setzen Sie `OWEB_FORM_ID` auf diese ID.
3. Setzen Sie `OWEB_API_URL`, `OWEB_API_KEY` und `OWEB_CLIENT_ID`.
4. Rufen Sie `index.php` über Ihren Webserver auf.

Ist keine gültige Formular-ID konfiguriert oder existiert die Definition nicht, zeigt
`index.php` eine neutrale Einrichtungsmeldung an. Es wird kein organisationsspezifisches
Beispielformular ausgeliefert. Formularübermittlungen werden im Standalone-Betrieb
direkt verarbeitet; die WordPress-Integrationen und die reCAPTCHA-Admin-Einstellungen
stehen dort nicht zur Verfügung.

### 10.4 Antwortverhalten und Fehlerbilder

Erfolgreiche Übermittlungen zeigen die Erfolgsmeldung des Plugins; bei Validierungs-
oder API-Fehlern bleiben die eingegebenen Werte innerhalb derselben Anfrage erhalten,
sofern der Fehler vor der Ausgabe erkannt wird. Für die Fehlersuche kann
`OWEB_DEBUG` in `config.php` aktiviert werden. Im Produktivbetrieb muss der Debug-Modus
deaktiviert bleiben, weil Logeinträge personenbezogene Daten enthalten können.

---

## 11. Fehlerbehebung

### Anmeldung kommt nicht an / API antwortet mit Fehler

| Symptom | Mögliche Ursache | Lösung |
|---|---|---|
| HTTP 400 | Falsche oder fehlende Projektnummer | Projektnummer in OPTIGEM prüfen; im Formular als `project_number` übergeben |
| HTTP 400 | Ungültiger API-Key | API-Key in den Admin-Einstellungen neu eintragen |
| HTTP 400 | Falsche Mandantennummer | Mandant in den Admin-Einstellungen prüfen |
| Keine Reaktion | OPTIGEM nicht erreichbar | URL und Port 443 prüfen; Firewall-Regeln des Webservers prüfen |
| Felder fehlen im JSON | Label/ID stimmt nicht mit Shortcode-ID überein | Label/ID gegen Tabelle in Abschnitt 9 prüfen |
| Falscher Modus | Integration läuft nicht | Admin-Einstellungen: Modus muss zum Formular-Typ passen |
| reCAPTCHA-Fehler | Schlüssel fehlen, Action weicht ab oder Score ist zu niedrig | Site/Secret Key, Action und Mindestscore in den Admin-Einstellungen prüfen |
| Gespeichertes Formular bleibt leer | Unbekannte ID oder falscher Integrationsmodus | ID im Shortcode `[oweb-form-created]` prüfen und Modus auf `Shortcode Only` stellen |
| Standalone zeigt Einrichtungsmeldung | `OWEB_FORM_ID` fehlt oder Definition nicht gefunden | `OWEB_FORM_ID` und `forms/definitions/<id>.json` prüfen |
| Formular-Builder speichert nicht | Ungültige ID oder fehlende Berechtigung | ID auf Buchstaben/Zahlen/`_`/`-` prüfen; Administratorrechte erforderlich |

### Debug-Modus aktivieren

In der Datei `config.php` des Plugins:

```php
// config.php
define('OWEB_DEBUG', true);  // Aktiviert ausführliche Logs im PHP-Error-Log
```

Mit aktiviertem Debug-Modus schreibt das Plugin für jeden Formularabsenden
ausführliche Einträge in das PHP-Error-Log. Die Logs zeigen:

- Alle empfangenen POST-Felder und ihre aufgelösten API-Feldnamen
- Den vollständigen JSON-Body, der an die API gesendet wird
- Den HTTP-Response-Code der API

<div class="warn">
<strong>⚠️ Wichtig:</strong> Deaktivieren Sie den Debug-Modus
(<code>OWEB_DEBUG = false</code>) unbedingt im Produktivbetrieb. Bei aktiviertem
Logging werden personenbezogene Formulardaten in Logdateien geschrieben.
</div>

### Test ohne API-Versand (Dryrun)

Verwenden Sie den Tag `oweb_dryrun` um das Plugin vollständig zu testen,
ohne Daten an OPTIGEM zu senden. Das Plugin verarbeitet das Formular,
loggt den JSON-Body, sendet ihn aber nicht ab. Kombination mit
`OWEB_DEBUG = true` empfohlen.

---

<div class="footer">
  <img src="images/TWX_LOGO_576x384.svg" alt="TWx Software" height="30"
       style="vertical-align:middle; margin-right:10px;">
  <strong>TWx Software – Operating Systems &amp; Software Solutions</strong><br>
  Web: <a href="https://twx-software.de">www.twx-software.de</a>
  &nbsp;|&nbsp;
  Support: <a href="mailto:ht@twx-software.de">ht@twx-software.de</a><br>
  &copy; 2026 &mdash; Alle Rechte vorbehalten.
</div>
