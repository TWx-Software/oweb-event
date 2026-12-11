---
title: "Handbuch: OPTIGEM WEB Event Plugin"
author: "TWx Software"
date: "2026-04-07"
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
      <p style="margin:4px 0 0 0; color:#777;">Benutzerhandbuch &mdash; Version 1.1 &mdash; TWx Software</p>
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
5. [Modus 1 – Shortcode](#5-modus-1--shortcode)
6. [Modus 2 – WPForms](#6-modus-2--wpforms)
7. [Modus 3 – Elementor Forms](#7-modus-3--elementor-forms)
8. [Referenz: alle Felder](#8-referenz-alle-felder)
9. [Fehlerbehebung](#9-fehlerbehebung)

---

<div class="page-break"></div>

## 1. Überblick

Das **OPTIGEM WEB Event Plugin** verbindet Ihr WordPress-Anmeldeformular direkt mit der
REST-API Ihrer OPTIGEM WEB Installation. Teilnehmer füllen ein Formular auf Ihrer Website
aus; das Plugin verpackt die Daten als JSON und sendet sie an den Endpunkt
`/api/registrations` Ihrer OPTIGEM WEB Instanz.

```
Besucher → WordPress-Formular → Plugin → OPTIGEM WEB REST-API
```

Das Plugin unterstützt drei Integrationsmodi, die Sie im Admin-Bereich umschalten:

| Modus | Geeignet für | Formularerstellung |
|---|---|---|
| **Shortcode** | Eigene Seiten ohne zusätzliches Form-Plugin | Konfiguration direkt im WordPress-Shortcode |
| **WPForms** | Nutzer des WPForms-Plugins | Formular-Editor von WPForms |
| **Elementor Forms** | Nutzer des Elementor Pro Page-Builders | Elementor Form-Widget |

---

## 2. Voraussetzungen

| Anforderung | Details |
|---|---|
| WordPress | Version 6.6 oder neuer |
| PHP | Version 8.1 oder neuer |
| OPTIGEM WEB | Version 24.1 oder neuer |
| HTTPS | OPTIGEM WEB muss über HTTPS (Port 443) erreichbar sein |
| API-Key | Muss in den Systemeinstellungen von OPTIGEM WEB angelegt sein |
| Mandant | Die Mandantennummer Ihrer OPTIGEM WEB Instanz |
| Projektnummer | Das Event muss als Projekt in OPTIGEM angelegt sein |

<div class="note">
<strong>ℹ️ Hinweis:</strong> Für den Modus <em>WPForms</em> muss das WPForms-Plugin
installiert und aktiviert sein. Für den Modus <em>Elementor Forms</em> wird
Elementor Pro benötigt.
</div>

---

## 3. Plugin installieren

### Schritt 1 – Plugin hochladen

1. Öffnen Sie im WordPress-Dashboard **Plugins → Installieren**.
2. Klicken Sie auf **„Plugin hochladen"**.
3. Wählen Sie die ZIP-Datei `twx-web-oweb-plugin.zip` aus und klicken Sie auf
   **„Jetzt installieren"**.
4. Klicken Sie anschließend auf **„Plugin aktivieren"**.

<!-- Bild einfügen: Datei "images/01-plugin-upload.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Plugin hochladen](images/01-plugin-upload.png) -->

### Schritt 2 – Aktivierung prüfen

Nach der Aktivierung erscheint in der linken Admin-Seitenleiste der Eintrag
**„OPTIGEM Web Event"** mit dem OPTIGEM-Signet als Icon.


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
| **Integrationsmodus** | Welcher Formular-Typ verwendet wird | `Shortcode Only` |
| **Mandant** | Numerische Mandantennummer der OPTIGEM WEB Instanz | `1` |

### Schritt-für-Schritt

1. Tragen Sie die **REST API URL** ein
   (z. B. `https://optigem.meine-org.de/api/registrations`).
2. Fügen Sie den **API Key** ein (aus den Systemeinstellungen von OPTIGEM WEB).
3. Wählen Sie den **Integrationsmodus** passend zu Ihrem Formular-Typ.
4. Tragen Sie die **Mandantennummer** ein.
5. Klicken Sie auf **„Einstellungen speichern"**.

<div class="warn">
<strong>⚠️ Sicherheitshinweis:</strong> Der API-Key wird in der WordPress-Datenbank
gespeichert und ausschließlich über die Admin-Einstellungen gesetzt. Geben Sie ihn
niemals in öffentlich sichtbaren Shortcodes oder Formulartexten an.
</div>

---

<div class="page-break"></div>

## 5. Modus 1 – Shortcode

Im Shortcode-Modus erzeugt das Plugin das komplette HTML-Formular selbst. Sie
beschreiben das Formular deklarativ im WordPress-Editor – ohne eigenes HTML oder
ein zusätzliches Plugin.

### 5.1 Integrationsmodus setzen

Setzen Sie in den Admin-Einstellungen (→ Abschnitt 4) den **Integrationsmodus** auf
**„Shortcode Only"**.

### 5.2 Shortcode in eine Seite einbauen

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

### 5.3 Vollständiges Beispiel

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

    pricecategory="s-box:TN-Gebühr/Standard=Standard 149 €/Ermaessigt=Ermäßigt 99 €"

    line2="Sonstiges"
    custom1="s-text:Gemeinde oder Werk/Bitte eintragen ..."

    custom_field_block=""
    line3="Rechnungsadresse (falls abweichend)"
    g_firstname=""
    g_lastname=""
    g_street=""
    g_postalcode=""
    g_city=""
    g_country=""
    g_emailbusiness="E-Mail"
]Konferenz 2025[/oweb-form]
```

<!-- Bild einfügen: Datei "images/05-shortcode-frontend.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Fertiges Formular im Frontend](images/05-shortcode-frontend.png) -->

### 5.4 Shortcode-Parameter Referenz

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
| `g_` | Feld gehört zum **Guardian-Objekt** (Rechnungsadresse / Erziehungsberechtigter) |
| `fix_` | Feld ist **versteckt** mit festem Wert – der Benutzer sieht es nicht |

Präfixe lassen sich **kombinieren**: `r_g_street=""` = Pflicht-Straßenfeld im
Guardian-Objekt.

#### Feld-Wert-Sondersyntax

| Syntax | Beschreibung | Beispiel |
|---|---|---|
| *(leer)* `""` | Platzhalter aus der internen Felddefinition verwenden | `r_firstname=""` |
| `"Beliebiger Text"` | Überschreibt den Standard-Platzhalter | `emailprivate="Ihre E-Mail-Adresse"` |
| `s-box:Titel/key1=Label1/key2=Label2` | Erzeugt ein **Dropdown** (`<select>`) | `s-box:Anrede/Herr/Frau` |
| `s-text:Titel/Platzhalter` | Erzeugt ein **Textfeld mit eigenem Label** | `s-text:Gemeinde/Bitte eintragen ...` |
| `s-atb:URL` | Erzeugt eine **Datenschutz-Checkbox** mit anklickbarem Link | `s-atb:https://example.de/atb` |
| `s-atb-accepted:Text` | Erzeugt ein **Bestätigungsfeld** (Freitext-Unterschrift) | `s-atb-accepted:Ich bestätige hiermit ...` |
| `s-multi:Titel/ProjNr=Label/…` | Erzeugt **Checkboxen für mehrere Projekte** gleichzeitig | *(s. Abschnitt 5.5)* |

#### Festes Feld (fix_)

```
fix_pricecategory="Standard"
```

Das Feld `pricecategory` wird mit dem Wert `Standard` vorbelegt und dem Benutzer
**nicht** angezeigt. Sinnvoll, wenn es nur eine Preiskategorie gibt.

### 5.5 Mehrere Projekte (Multi-Project)

Mit der `s-multi:` Syntax können Teilnehmer sich gleichzeitig für **mehrere
Projekte** anmelden. Jede vom Benutzer angehakte Projektnummer löst einen
**separaten API-Request** aus.

```
project_number="s-multi:Bitte Angebot wählen
    /1125=Schwarzwald | 10.-20.03.2025
    /3125=Allgäu | 31.03.-10.04.2025
    /4125=Thüringen | 02.-12.06.2025"
```

<!-- Bild einfügen: Datei "images/06-shortcode-multiproject.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Multi-Project Checkboxen im Formular](images/06-shortcode-multiproject.png) -->

---

<div class="page-break"></div>

## 6. Modus 2 – WPForms

Im WPForms-Modus erstellen Sie das Formular im **WPForms Form Builder** und steuern
die Datenübergabe an das Plugin über die **Feld-Labels** und **Form Tags**.

### 6.1 Integrationsmodus setzen

Setzen Sie in den Admin-Einstellungen den **Integrationsmodus** auf **„WPForms"**.

### 6.2 Formular in WPForms anlegen

1. Navigieren Sie zu **WPForms → Neu hinzufügen**.
2. Wählen Sie ein **leeres Formular** oder importieren Sie die mitgelieferte Vorlage
   (JSON-Export im Plugin-Verzeichnis unter `templates/wpforms/`).
3. Fügen Sie die benötigten Felder hinzu.

<!-- Bild einfügen: Datei "images/07-wpforms-builder.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![WPForms Form Builder](images/07-wpforms-builder.png) -->

### 6.3 Felder korrekt benennen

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

### 6.4 Form Tags konfigurieren

Form Tags steuern das Verhalten des Plugins für ein spezifisches Formular.
Sie werden in den **Formular-Einstellungen unter „Tags"** eingetragen.

<!-- Bild einfügen: Datei "images/09-wpforms-tags.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![WPForms Einstellungen – Tags-Feld](images/09-wpforms-tags.png) -->

| Tag | Wirkung |
|---|---|
| `oweb_dryrun` | Formular wird verarbeitet, aber **nicht** an die API gesendet (Test-Modus) |
| `oweb_guardian_billing` | Das Guardian-Objekt wird als **Rechnungsadresse** dem ersten Teilnehmer zugeordnet |
| `oweb_position_before` | Verschiebt die Feldbeschreibung **über** das Feld (statt darunter) |

### 6.5 Datumsformat konfigurieren

Die OPTIGEM API erwartet Datumsfelder im Format **ISO 8601** (`YYYY-MM-DD`,
z. B. `2025-03-15`). Das Plugin registriert dieses Format automatisch in WPForms.

Stellen Sie das Format im Datumsfeld explizit auf **`Y-m-d`** ein:

1. Klicken Sie auf das Datumsfeld im Form Builder.
2. Öffnen Sie den Reiter **„Erweitert"** → **„Datumsformat"**.
3. Wählen Sie `Y-m-d`.

<!-- Bild einfügen: Datei "images/10-wpforms-date-format.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![WPForms Datumsformat-Einstellung](images/10-wpforms-date-format.png) -->

### 6.6 Formular auf einer Seite einbetten

1. Öffnen Sie die gewünschte WordPress-Seite im Editor.
2. Fügen Sie den **WPForms-Block** (Gutenberg) hinzu und wählen Sie Ihr Formular.
3. Alternativ: Shortcode `[wpforms id="123"]` einfügen.
4. Seite speichern und veröffentlichen.

---

<div class="page-break"></div>

## 7. Modus 3 – Elementor Forms

Im Elementor-Modus wird das Formular mit dem **Elementor Pro Form-Widget** erstellt.
Das Plugin hängt sich automatisch in das Action-System von Elementor ein.

### 7.1 Integrationsmodus setzen

Setzen Sie in den Admin-Einstellungen den **Integrationsmodus** auf
**„ElementorForms"**.

### 7.2 Formular mit Elementor erstellen

1. Öffnen Sie den Elementor Page Builder auf der gewünschten Seite.

<img src="images/11-elementor-edit.png" class="screenshot-wide">

2. Ziehen Sie das **Form-Widget** in Ihren Layout-Bereich.

<img src="images/11-elementor-widget.png" class="screenshot">

3. Fügen Sie die Felder über den Widget-Panel hinzu.


### 7.3 Felder korrekt konfigurieren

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

### 7.4 Projektnummer übergeben

1. Fügen Sie im Form-Widget ein neues Feld vom Typ **„Hidden"** ein.
2. Setzen Sie die **Feld-ID** auf `project_number`.
3. Tragen Sie als **„Default Value"** die Projektnummer ein (z. B. `100`).

<!-- Bild einfügen: Datei "images/13-elementor-project-number.png" in docs/images/ ablegen, dann Kommentarzeichen entfernen -->
<!-- ![Elementor Hidden Field für project_number](images/13-elementor-project-number.png) -->

### 7.5 Tags über Hidden Fields übergeben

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

### 7.6 Actions und Fehlerbehandlung

Das Plugin hängt sich automatisch per WordPress-Hook in alle Elementor-Formulare
ein, sobald der Modus „ElementorForms" aktiv ist. Eine manuelle Action-Konfiguration
in den Formular-Einstellungen ist nicht nötig.

Bei einem Fehler (z. B. API nicht erreichbar oder 400-Antwort) zeigt das Plugin
eine Fehlermeldung direkt im Elementor-Formular an.

<div class="note">
<strong>ℹ️ Hinweis:</strong> Das Plugin greift in <em>alle</em> Elementor-Formulare
auf der Website ein, sobald der Modus „ElementorForms" aktiv ist. Formulare, die
<strong>nicht</strong> an OPTIGEM übertragen werden sollen, dürfen kein Feld mit
der ID <code>firstname</code> enthalten – oder der Modus muss auf
„Shortcode Only" zurückgestellt werden.
</div>

---

<div class="page-break"></div>

## 8. Referenz: alle Felder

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

### Teilnehmer-spezifische Felder

| Shortcode-ID | API-Feld (JSON) | Typ | Max. | Beschreibung |
|---|---|---|---|---|
| `referenceid` | `referenceId` | text | 50 | Eindeutiger Schlüssel innerhalb des Requests |
| `comment` | `comment` | text | – | Bemerkung (in der Projektzuordnung gespeichert) |
| `subscribetonewsletter` | `subscribeToNewsletter` | checkbox | – | Newsletter abonnieren |
| `pricecategory` | `pricecategory` | text | 100 | Preiskategorie-Bezeichnung oder Alias |
| `legalguardianreference` | `legalGuardianReference` | text | 50 | Verweis auf `referenceId` des Erziehungsberechtigten |
| `custom1` | `custom1` | text | 100 | Benutzerdefiniertes Projektzuordnungsfeld 1 |
| `custom2` | `custom2` | text | 100 | Benutzerdefiniertes Projektzuordnungsfeld 2 |
| … | … | … | … | … |
| `custom14` | `custom14` | text | 100 | Benutzerdefiniertes Projektzuordnungsfeld 14 |

### Guardian-Felder (Rechnungsadresse / Erziehungsberechtigter)

Im Shortcode-Modus werden Guardian-Felder mit dem Präfix `g_` angegeben
(z. B. `g_firstname`). In WPForms und Elementor ebenfalls als Label/ID mit
dem Präfix `g_`. Der Guardian unterstützt denselben Feldsatz wie die
Personendaten-Tabelle oben.

---

## 9. Fehlerbehebung

### Anmeldung kommt nicht an / API antwortet mit Fehler

| Symptom | Mögliche Ursache | Lösung |
|---|---|---|
| HTTP 400 | Falsche oder fehlende Projektnummer | Projektnummer in OPTIGEM prüfen; im Formular als `project_number` übergeben |
| HTTP 400 | Ungültiger API-Key | API-Key in den Admin-Einstellungen neu eintragen |
| HTTP 400 | Falsche Mandantennummer | Mandant in den Admin-Einstellungen prüfen |
| Keine Reaktion | OPTIGEM nicht erreichbar | URL und Port 443 prüfen; Firewall-Regeln des Webservers prüfen |
| Felder fehlen im JSON | Label/ID stimmt nicht mit Shortcode-ID überein | Label/ID gegen Tabelle in Abschnitt 8 prüfen |
| Falscher Modus | Integration läuft nicht | Admin-Einstellungen: Modus muss zum Formular-Typ passen |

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
  <img src="images/TWX-SOFTWARE-2.png" alt="TWx Software" height="30"
       style="vertical-align:middle; margin-right:10px;">
  <strong>TWx Software – Operating Systems &amp; Software Solutions</strong><br>
  Web: <a href="https://twx-software.de">www.twx-software.de</a>
  &nbsp;|&nbsp;
  Support: <a href="mailto:ht@twx-software.de">ht@twx-software.de</a><br>
  &copy; 2026 &mdash; Alle Rechte vorbehalten.
</div>
