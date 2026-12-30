# Fotografiestudio Knips

**Interaktive Medien V · FHGR · Herbstsemester 2026**

[Website öffnen](https://sv3l19cmjtm.preview.infomaniak.website/) · [Look-Finder ausprobieren](https://sv3l19cmjtm.preview.infomaniak.website/look-finder/)

Die [Terminwahl](https://sv3l19cmjtm.preview.infomaniak.website/termin-buchen/) zeigt ausschliesslich Testtermine für die Bewertung. Es findet kein echtes Shooting statt. Für eine Vorschau auf den 12. Februar 2027 klicken und zwischen 10.00 und 13.30 Uhr wählen. Der 15. Februar um 14.00 Uhr und der 3. März um 16.00 Uhr erlauben einen Tages- und Monatswechsel. Alle Zeiten gelten für die Schweiz. Bitte keine persönlichen Daten eingeben. Wer nur die Auswahl prüfen möchte, kann vor dem Absenden stoppen. Das Absenden reserviert den Termin und löst echte E-Mails aus.

Wie lässt sich ein Porträt planen, wenn jemand noch nicht weiss, wie das Bild aussehen soll? Im Look-Finder wählen Besucherinnen und Besucher zuerst eine Bildwelt und dann das gewünschte Gefühl. Aus dieser Kombination entsteht ein visueller Vorschlag, den sie direkt zur Terminanfrage mitnehmen können. Wer schon eine konkrete Idee hat, gelangt von der Startseite direkt zum Kalender.

![Startseite mit Titelbild, Navigation und Einstieg in die Buchung](screenshot.jpg)

Titelbild der Desktop- und Mobilvorschau · [Designed by Magnific](https://www.magnific.com)

## Vom Entwurf zur Website

Der Figma-Entwurf sieht grosse Bildflächen ohne Textüberlagerung vor. Die Desktopversion nutzt bei 1440 px links und rechts je 64 px Rand. Auf dem Smartphone sind es 24 px. Gilda Display setzt die Titel, Hanken Grotesk die übrigen Texte. Beide Schriften werden lokal geladen. Das warme Weiss und der Pflaumenton der Bedienelemente ziehen sich durch alle Ansichten. Die Eingangsanimation berücksichtigt die Systemeinstellung für reduzierte Bewegung.

Das Titelbild zeigt ein Porträt mit Strohhut und wehendem Haar. Auf dem Handy rückt das Gesicht in die Mitte. Der überarbeitete [Figma-Entwurf](https://www.figma.com/design/o3uTxPKKTjqYeS5uTbKJCq/Fotografie-Indira?node-id=0-1) konkretisiert das ursprüngliche Konzept. Fünf Seiten (Frei, Verträumt, Mutig, Stark, Nah) und sechs Ausstrahlungen ergeben 30 Grundkombinationen. Pro Schritt sind eine oder zwei Antworten möglich. Auf dem Desktop stehen die fünf Bilder nebeneinander, auf dem Smartphone nutzt das letzte Bild die volle Breite. Im zweiten Schritt bleibt mehr Platz für die Gefühle, weil auf dem Handy das grosse Begleitbild entfällt. Das Moodboard kombiniert die gewählten Welten mit passenden Detailaufnahmen. Für eigene Beitragsbilder werden keine zusätzlichen Beispielfotos eingeblendet.

Die Buchungsübersicht zeigt die Auswahl während der Eingabe an. Auf kleinen Bildschirmen erscheint sie direkt vor dem Absenden. Bei unvollständigen Angaben führt das Formular zum ersten Feld, das korrigiert werden muss.

| Look-Finder | Smartphone | Terminwahl mit Testdaten |
| --- | --- | --- |
| ![Zwei ausgewählte Welten](finder.jpg) | ![Mobile Startseite](mobil.jpg) | ![Angebot und freier Termin](kalender.jpg) |

1. Eine oder zwei Welten auswählen. Die Nummer am Bild kennzeichnet die Reihenfolge.
2. Eine oder zwei Ausstrahlungen ergänzen. Die zuerst gewählte Welt entscheidet über das empfohlene Angebot.
3. Moodboard prüfen, eigene Ideen ergänzen oder zur Auswahl zurückkehren.
4. Ein Angebot, einen freien Kalendertag und eine Uhrzeit wählen. Erst das Absenden reserviert den Termin. Die verbindliche Zusage folgt separat.

Bei «Frei» mit «Lebensfreude» stammt der ganze Text aus einem Motiv. Kommt «Stolz» hinzu, übernimmt der Look den Schluss von «Frei» mit «Stolz». Bei «Frei und Mutig» mit beiden Ausstrahlungen folgt auf die erste Szene die zweite mit ihrem eigenen Schluss. Die Reihenfolge der Klicks zählt. Wer ohne Look startet, kann direkt beide Angebote wählen.

Über [Kontakt](https://sv3l19cmjtm.preview.infomaniak.website/kontakt/) lassen sich Fragen auch ohne Termin stellen. Das Formular verschickt eine echte Nachricht ans Studio und reserviert keine Zeit.

## Installation

Das Repository enthält ein klassisches WordPress-Theme. WordPress, Konfiguration, persönliche Medien und Datenbank gehören auf den Server. Es werden weder Pagebuilder noch kostenpflichtige Erweiterungen benötigt.

1. Eine **eigene, leere WordPress-Installation** mit HTTPS, PHP 8.1 oder neuer, mbstring und MySQL oder MariaDB bereitstellen. Unter Einstellungen → Allgemein den Seitentitel «Fotografiestudio Knips» und die Zeitzone Europe/Zurich setzen. Die Admin-Adresse muss E-Mails empfangen können.
2. Über **Code → Download ZIP** das Repository herunterladen. Unter **Design → Themes → Theme hinzufügen → Theme hochladen** die ZIP-Datei installieren und aktivieren. Alternativ den Ordner mit style.css direkt nach wp-content/themes/ kopieren.
3. Die Aktivierung legt die Inhaltsseiten, Beispiele und Termin-Tabelle einmalig an. Die Startseite wird durch front-page.php gerendert. Unter **Einstellungen → Lesen** kann die neue Seite «Start» als statische Homepage gewählt werden. Bei eigenen Permalinks einmal die Permalink-Einstellungen speichern.
4. Unter **Design → Customizer** Logo, Starttitel, öffentliche Kontaktadresse und Social-Media-Links festlegen. Die Startseite verwendet den Inhalt und das Beitragsbild von «Start». Unter «Über mich» das eigene Foto und den Text einfügen. Impressum und Datenschutz vor der Freischaltung mit verantwortlicher Person, Hosting, tatsächlichen Fristen und Kontakt vervollständigen.
5. Im Menü **Termine** einzelne Tage und Uhrzeiten freigeben. Buchungsseite vom Seiten-Cache ausnehmen. Bei aktiver Testinstallation ausschliesslich Testdaten nutzen, keine Kundendaten ins Repository kopieren. Für eine reale Inbetriebnahme Versand und Empfang von beiden E-Mails über den eigenen Host prüfen.

Beim Update von Version 1.1 im bestehenden Theme-Ordner nach der Installation das Dashboard als Administrator öffnen. Die einmalige Umstellung aktualisiert die mitgelieferten Beispielinhalte und setzt die bisherige Welt «Königlich» als Entwurf zurück. Zuvor geänderte Inhalte und eigene Zuordnungen anschliessend prüfen. Die Termintabelle bleibt unverändert.

## Inhalte pflegen

| Bereich | Inhalt |
| --- | --- |
| Welten | Titel, Beitragsbild, Textauszug, Empfehlung, Reihenfolge und je Ausstrahlung ein Bild, eine Bildidee und ein Schlusssatz |
| Gefühle | Titel und kurzer Satz für das Moodboard |
| Bildserien | Beitragsbild, Kategorie und Detailseite mit frei ergänzbaren WordPress-Galerien |
| Angebote | Beschreibung, Bild, Dauer und Preis. Leere Angaben erscheinen als «folgt». |
| Termine | Freigeben, entfernen, bestätigen und absagen. Vergangene Daten lassen sich gezielt löschen. |

Die Fotos folgen Indiras Bildverzeichnis vom 30. Dezember 2026. Unter **Welten → Bearbeiten → Look-Finder · Motive und Texte** eine Bild-ID aus der Mediathek eintragen. Für die Originale jeweils Alternativtext und Bildnachweis ergänzen. Bei leeren Textfeldern gelten die 30 Vorlagen aus looks.php.

Ein eigenes Beitragsbild ersetzt das jeweilige Beispiel. Bei den Serien verschwinden die zusätzlichen Musterbilder, sobald ein eigenes Titelbild, ein Bildblock oder eine Galerie vorhanden ist. Ohne freie Termine erscheint eine Kontaktmöglichkeit. Bei fehlender öffentlicher Adresse sendet das Kontaktformular an das Studio, ohne die interne Admin-Adresse anzuzeigen.

## Technische Umsetzung und Abgrenzung

Das [Neun-Schritte-Tutorial des Kurses](https://github.com/Interaktive-Medien/im4-vorbereitung/tree/master/neunschrittetheme) ist die strukturelle Grundlage für die klassischen Template-Dateien, Header, Footer und WordPress-Hooks. Das Projekt wurde neu geschrieben. Es übernimmt kein fertiges Layout und keine Buchungssoftware. Das Konzept und die Figma-Vorlage gaben Gestaltung und Funktionsumfang vor. Bei Programmierung, Fehlersuche, lokalen Tests und Dokumentation kam ChatGPT mit Codex zum Einsatz.

- **functions.php** registriert die vier Inhaltstypen, Taxonomie, Customizer und Startinhalte. Die interne Zuordnung läuft über Seiten-IDs, damit umbenannte Seiten erreichbar bleiben.
- **fotos.php** ordnet den 61 Motiven Alternativtexte, Urheber und Quellen zu. Die [Übersicht aller 30 Looks](https://sv3l19cmjtm.preview.infomaniak.website/look-finder/?ansicht=alle) führt direkt zu den Ergebnissen. Auf kleinen Bildschirmen entfallen die im Bildverzeichnis als reine Desktop-Motive markierten Bilder in den jeweiligen Galerien.
- **looks.php** enthält die 30 Textpaare, die Bildzuordnung, die Bearbeitungsfelder und die einmalige Umstellung der Beispieldaten.
- **front-page.php, index.php, module.php** kombinieren Portfolio, gefilterte Serien, Detailseiten, Angebote, Biografie, FAQ, Look-Finder und Buchung. **header.php, footer.php und style.css** bilden das gemeinsame Layout.
- **studio.js** verwaltet die Auswahlreihenfolge und den Kalender. Der Look wird über sessionStorage im aktuellen Tab übergeben. Wünsche landen nicht in der URL. Nach einer erfolgreichen Anfrage wird der Entwurf entfernt. Nach einer Stunde wird er nicht mehr übernommen.
- **termine.php** verwaltet eine eigene Tabelle mit dem WordPress-Präfix und dem Namen fi_termine. Die öffentliche Abfrage liefert nur ID und Startzeit freier, zukünftiger Termine. Die Verwaltung ist auf manage_options beschränkt. WordPress-Nonces, ein verstecktes Spamfeld, ein zeitweiliges Anfragelimit und serverseitige Typ- und Längenprüfungen schützen die Formulare.
- Die [OpenHolidays API](https://www.openholidaysapi.org/en/) liefert Feiertage für die Schweiz im aktuellen und folgenden Kalenderjahr. Auch regionale Feiertage werden als Hinweis angezeigt. Der Abruf läuft auf dem Server, ohne Personendaten und mit Tagescache. Bei Ausfall bleiben Termine verwaltbar.
- Der Mailversand verwendet wp_mail. Eine gespeicherte Buchung bleibt auch bei einem Mailfehler reserviert. Der Status der Übergabe an das Mailsystem ist keine Zustellgarantie.

## Schwierigkeiten und Learnings

**Zwei Personen sehen dieselbe Uhrzeit.** Ein Blick in den Kalender kann keine Reservierung garantieren. Ein bedingtes SQL-Update ändert nur eine weiterhin freie Zeile. Eine zweite Anfrage erhält HTTP 409. Eine Versionsnummer verhindert, dass ein zuvor geöffnetes Verwaltungsfenster eine neuere Buchung versehentlich absagt.

**Die Tests im Browser deckten einen zusätzlichen Fehler auf.** Das WordPress-Feld namens action überdeckte die gleichnamige JavaScript-Eigenschaft des Formulars. Der PHP-Test war erfolgreich, der Browser erreichte aber die falsche Adresse. Das explizite Lesen des HTML-Attributs mit getAttribute löste das Problem.

**Freie Zeit und Buchung gehören zusammen.** Die Absage leert die Kontaktdaten in der Terminzeile und stellt den Zeitpunkt wieder zur Verfügung. Ein neuer Termin muss nicht von Hand angelegt werden. Die Benachrichtigung verwendet die zuvor gelesenen Angaben.

## Prüfprotokoll

**Version 1.2 · 30. Dezember 2026**

Lokal wurden alle 30 Kombinationen auf eigene Textpaare und vorhandene Bilddateien geprüft. Im Browser wurden der Hinweis bei fehlender Auswahl, die Obergrenze, die gemischte Kombination «Frei und Mutig» mit «Lebensfreude und Stolz», die Übernahme der Wünsche und die Bestätigungen von Kontakt und Buchung geprüft. In der Testdatenbank waren der Look, der Freitext und «Musik» enthalten. Der Server akzeptierte eine einzelne Ausstrahlung, lehnte eine dritte und unbekannte Zusatzwünsche ab und meldete bei der Doppelbuchung HTTP 409. Der Testversand blieb lokal abgefangen. Die Testzeiten wurden wieder freigegeben.

**Frühere Versionen**

Lokal mit PHP 8.4, WordPress 7.2 und der SQLite Database Integration als isolierter Testdatenbank geprüft. Die Testumgebung fängt E-Mails vor der Zustellung ab. Sie ist nicht Teil des Themes.

| Test | Beobachtung |
| --- | --- |
| Aktivierung und Navigation | Sechs Welten, sechs Gefühle, sechs Serien und zwei Angebote angelegt. Portfolio nach Kategorie gefiltert, Detailseite geöffnet. |
| Responsive Darstellung | Startseite, Kalender und Look-Finder bei 390 px ohne horizontales Scrollen. Mobile Navigation geöffnet. |
| Look-Finder | Fantasy vor Natürlich ausgewählt. Leicht und Ruhig sowie den Wunschtext ins Signature-Angebot übernommen. |
| Anfrage | Im Browser erfolgreich gespeichert. Die gebuchte Uhrzeit verschwand, eine andere am selben Tag blieb sichtbar. |
| Fehleingaben | Ungültiges Datum, vergangener Termin, fehlerhafte E-Mail, Spamfeld und unvollständige Gefühlskombination abgewiesen. |
| Backend | Doppelten Zeitpunkt und Doppelbuchung zurückgewiesen. Bestätigung, Schutz vor veralteten Aktionen, Absage, Freigabe und Löschen getestet. |
| Ausfall der Feiertags-API | Warnung sichtbar, Verwaltung weiterhin verfügbar. |

**Serverprüfung am 29.12.2026**

Auf Infomaniak läuft WordPress 7.2 mit PHP 8.4 und einer separaten MariaDB-Datenbank. Die Zeitzone ist Europe/Zurich. Über die temporäre HTTPS-Adresse wurden die Startseite und der Look-Finder getestet. Die Kombination «Fantasy» und «Natürlich» mit den Gefühlen «Leicht» und «Ruhig» ergab ein Moodboard und wurde ins Kontaktformular übernommen. Bei diesem ersten Aufruf ohne freie Termine wurde keine Nachricht versendet.

**Buchungstest auf Infomaniak am 29.12.2026**

| Prüfschritt | Ergebnis |
| --- | --- |
| Termine anlegen | Vier Testzeiten freigegeben. Eine zweite Freigabe desselben Zeitpunkts wurde abgewiesen. Für den 1. Januar 2027 zeigte die Verwaltung den Hinweis «Neujahrstag». |
| Auswahl prüfen | Die Navigation zwischen Februar und März zeigte die passenden Tage und Uhrzeiten. Ohne Uhrzeit forderte das Formular zur Auswahl auf. |
| Anfrage mit Look | «Fantasy», «Leicht» und «Ruhig» sowie das Signature-Shooting wurden mit der Anfrage gespeichert. Der Status war «offen». |
| Doppelbuchung | Ein zweiter Tab mit der ursprünglich freien Uhrzeit erhielt eine Konfliktmeldung. Die erste Buchung blieb erhalten. Die andere Uhrzeit am selben Tag blieb frei. |
| Bestätigung und Absage | Die Bestätigung hielt den Termin belegt. Nach der Absage waren die Kontaktdaten und Wünsche aus der Terminzeile entfernt und alle vier Testzeiten wieder frei. |
| Mailversand | Beim ersten Durchlauf blieb die Anfrage trotz Versandfehler gespeichert. Nach der Korrektur des PHP-Absenders meldete WordPress im zweiten Durchlauf mit dem Angebot «Porträt» für Anfrage, Bestätigung und Absage jeweils eine erfolgreiche Übergabe beider Nachrichten. |

**Zustellung bestätigt.** Im FHGR-Postfach sind alle sechs Testmails angekommen. Für Anfrage, Bestätigung und Absage ging jeweils eine Nachricht für die buchende Person und eine für das Studio ein. Beide Rollen verwendeten im Test dieselbe Adresse.

Ein separater lokaler Test mit abgefangenem Versand prüfte die sechs Nachrichten auf Empfängerrollen, Betreff, Zeit und Verwaltungslink. Die abgewiesene Doppelbuchung löste keine weitere Nachricht aus.

Die Vorschauadresse kann sich ändern und sollte vor der Abgabe erneut geprüft werden. Persönliches Feedback aus Coachings ist hier nicht vorausgesetzt. Als spätere Erweiterung ist eine geschützte Kundengalerie mit Favoriten und Downloads vorgesehen.

**Gestaltungs- und Funktionstest am 30.12.2026**

Die lokale Browservorschau wurde bei Breiten von 320 bis 1440 Pixeln geprüft. Die Portfoliofilter zeigen jeweils die drei passenden Serien. In der zweispaltigen Ansicht berücksichtigt die Position des nächsten Bildes auch den Abstand unter der Bildunterschrift. Im Look-Finder ergab «Fantasy» vor «Natürlich» das Signature-Shooting, in umgekehrter Reihenfolge «Porträt». Eine lokale Testanfrage mit zwei Welten, zwei Gefühlen und einem Wunsch wurde bis zur Bestätigung geprüft. Die Datenbank enthielt genau diese Auswahl. Der lokale Mailversand wurde abgefangen, der Testtermin danach wieder freigegeben.

## Bild- und Schriftquellen

Die 61 Motive sind Beispielaufnahmen. Die Einzelquellen stehen in [fotos.php](fotos.php) und im [Impressum](https://sv3l19cmjtm.preview.infomaniak.website/impressum/). Die Screenshots zeigen die lokale Installation mit Testdaten.

59 Fotos sind als optimierte WebP-Dateien unter der [Unsplash-Lizenz](https://unsplash.com/license) eingebunden. Die beiden weiteren Fotos (Titelbild von lookstudio und Neonporträt in «Frei und Mutig») sind [Designed by Magnific](https://www.magnific.com). Die Bilddateien dieser beiden Motive liegen ausschliesslich auf der Website. Die GitHub-Version verwendet an diesen Stellen Ersatzbilder. Für die identische Darstellung sind die separat lizenzierten Webversionen knips-titel.webp und knips-23.webp im Theme-Ordner erforderlich. Der verlinkte Bildnachweis steht in der Fusszeile.

### Weitere Beispielaufnahmen und Ersatzbilder

| Datei | Original |
| --- | --- |
| abend.avif | [Howen · Abend am Meer](https://unsplash.com/photos/TI955rfRPeM) |
| kamera.avif | [Camila Cordeiro · Kamera](https://unsplash.com/photos/Sxw7hTHL6TY) |
| blick.avif | [Brooke Cagle · Blick](https://unsplash.com/photos/ZT0b8vmV_vs) |
| sonne.avif | [Brooke Cagle · Sonne](https://unsplash.com/photos/8PSRZw4uxdg) |
| glas.avif | [Skyler King · Hinter Glas](https://unsplash.com/photos/52XuIhCEcuU) |
| licht.jpg | [Tanya Prodaan · Gegenlicht](https://unsplash.com/photos/JT6U9XE-pZ0) |
| fantasy.avif | [Marina Nazina · Herbstlaub](https://unsplash.com/photos/zuygA0Zmlxs) |
| krone.avif | [Goldene Krone](https://unsplash.com/photos/iNBVqzsnu0M) |
| zart.avif | [laura adai · Spitze](https://unsplash.com/photos/4P_N4nxp1UM) |
| natur.avif | [Iryna Studenets · Feld](https://unsplash.com/photos/E6GngziykS0) |
| stark.avif | [Doppelbelichtung](https://unsplash.com/photos/DVYp1Hl0XxY) |
| glamour.avif | [FOTOGRAFÍA EDITORIAL · Rotes Kleid](https://unsplash.com/photos/fAqnbHS9hoU) |
| gras.avif | [Lichterkette im Gras](https://unsplash.com/photos/_4hAl8B8RMk) |
| detail.avif | [chermitovee · Sommersprossen](https://unsplash.com/photos/BGpVqGBV9c0) |
| see.avif | [Chris Joel Campbell · Porträt am See](https://unsplash.com/photos/rDEOVtE7vOs) |

[Gilda Display](https://github.com/google/fonts/tree/main/ofl/gildadisplay) und [Hanken Grotesk](https://github.com/google/fonts/tree/main/ofl/hankengrotesk) werden gemäss SIL Open Font License 1.1 eingebunden. Die Lizenztexte liegen unter [Gilda-OFL.txt](Gilda-OFL.txt) und [Hanken-OFL.txt](Hanken-OFL.txt).
