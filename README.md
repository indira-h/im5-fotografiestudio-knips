# Fotografiestudio Knips

**Interaktive Medien V · FHGR · Herbstsemester 2026 · WordPress-Theme 1.5.0**

[Website](https://sv3l19cmjtm.preview.infomaniak.website/) · [Alle 30 Looks](https://sv3l19cmjtm.preview.infomaniak.website/look-finder/?ansicht=alle)

**Dokumentation** · [Persönliche Projektdokumentation](DOKUMENTATION.md) · [Reflexion](REFLEXION.md) · [Projektverlauf und Architektur](PROJEKTVERLAUF.md) · [Testprotokoll](TESTPROTOKOLL.md)

Wie kann ich Menschen bei der Planung eines Porträts helfen, wenn sie noch keine konkrete Bildidee haben? Im [Look-Finder](https://sv3l19cmjtm.preview.infomaniak.website/look-finder/) wählen Besucherinnen und Besucher eine Bildwelt und ein Gefühl. Daraus entstehen ein Moodboard, eine kleine Szene und eine Empfehlung für das Shooting. Die Auswahl begleitet die Person bis zur Terminanfrage. Wer schon eine Idee hat, kann direkt einen Termin wählen.

![Startseite mit Titelbild, Navigation und Einstieg in die Buchung](screenshot.jpg)

Titelbild der Desktop- und Mobilvorschau · [Designed by Magnific](https://www.magnific.com)

## In zwei Minuten ausprobieren

1. Im [Portfolio](https://sv3l19cmjtm.preview.infomaniak.website/portfolio/) auf «Porträt» filtern, «Schwarz auf Schwarz» öffnen und zur Übersicht zurückkehren. Die Auswahl bleibt bei der Rückkehr über den Browser erhalten.
2. Im Look-Finder zuerst «Stark», dann «Frei» wählen. «Ruhe» und «Stolz» ergänzen. Die Nummern zeigen die Reihenfolge. Das Ergebnis empfiehlt ein Porträt.
3. Einen Wunsch wie «Abendlicht am See» ergänzen und «Mit diesem Look buchen» wählen. Im Kalender **Februar 2027** auswählen, auf den **12. Februar** klicken und zwischen 10.00 und 13.30 Uhr wählen.
4. Unter «Deine Buchung» den Look ändern. «Stark» abwählen und den neuen Vorschlag übernehmen. Für «Frei» empfiehlt die Seite jetzt ein Signature-Shooting. Uhrzeit und Wunsch bleiben erhalten. Eine bewusst abweichende Angebotswahl hat Vorrang.

**Hier endet die Vorschau ohne Versand.** Die [Terminwahl](https://sv3l19cmjtm.preview.infomaniak.website/termin-buchen/) enthält ausschliesslich Testtermine in Schweizer Zeit. Weitere Beispiele sind der 15. Februar 2027 um 14.00 Uhr und der 3. März um 16.00 Uhr. Verfügbarkeiten ändern sich bei Anfragen. Bitte keine persönlichen Daten eingeben. Das Absenden reserviert einen Testtermin und löst echte E-Mails aus. Es findet kein Shooting statt. Auch [Kontakt](https://sv3l19cmjtm.preview.infomaniak.website/kontakt/) versendet eine Nachricht, ohne eine Zeit zu reservieren.

## Vom Entwurf zur Website

In meinem [Figma-Entwurf](https://www.figma.com/design/o3uTxPKKTjqYeS5uTbKJCq/Fotografie-Indira?node-id=0-1) habe ich die Bilder in den Vordergrund gestellt. Texte und Bedienelemente habe ich neben oder unter den Fotos platziert. Für die Titel habe ich Gilda Display gewählt, für die übrigen Texte Hanken Grotesk. Beide Schriften werden lokal geladen. Die Eingangsanimation berücksichtigt die Systemeinstellung für reduzierte Bewegung.

Frei, Verträumt, Mutig, Stark und Nah bilden mit sechs Gefühlen 30 Grundkombinationen. Pro Schritt sind eine oder zwei Antworten möglich. Auf dem Desktop stehen die fünf Bildwelten nebeneinander. Auf dem Smartphone erhält die letzte die volle Breite. Im zweiten Schritt entfällt dort das Begleitbild. Alle sechs Portfolioserien bleiben auf beiden Bildschirmgrössen erreichbar.

| Look-Finder | Smartphone | Terminwahl mit lokalen Testdaten |
| --- | --- | --- |
| ![Zwei ausgewählte Welten](finder.jpg) | ![Mobile Startseite](mobil.jpg) | ![Angebot und freier Termin](kalender.jpg) |

Die Buchungsübersicht begleitet die Eingabe und steht auf kleinen Bildschirmen vor dem Absenden. Das Formular führt bei Fehlern zum ersten betroffenen Feld. Für das Studienprojekt gelten folgende Beispielkonditionen.

| Shooting | Dauer | Preis |
| --- | --- | --- |
| Porträt | 60 Minuten | CHF 250.– |
| Signature-Shooting mit Styling | 120 Minuten | CHF 490.– |

Bei der ersten Aktivierung werden die Werte als Beispieldaten angelegt. Änderungen unter **Angebote** gelten für Startseite, Angebotsübersicht, Look-Finder und Buchung.

## Installation

Das Repository enthält das vollständige Theme mit Beispieldaten und Ersatzmotiven. WordPress selbst, Serverkonfiguration, Zugänge und Datenbank sind getrennt. Für das Theme ist kein Build-Schritt erforderlich.

1. Eine **leere WordPress-Installation** mit PHP ab 8.1, mbstring und MySQL oder MariaDB vorbereiten. Für eine gehostete Installation HTTPS verwenden. Unter **Einstellungen → Allgemein** den Seitentitel «Fotografiestudio Knips» und die Zeitzone Europe/Zurich setzen.
2. Das Repository über **Code → Download ZIP** herunterladen. Die ZIP-Datei unter **Design → Themes → Theme hinzufügen → Theme hochladen** installieren und aktivieren. Alternativ den Ordner mit `style.css` nach `wp-content/themes/` kopieren.
3. Das Dashboard öffnen. Die Aktivierung legt neun Seiten, fünf Welten, sechs Gefühle, sechs Bildserien, zwei Angebote und die leere Termintabelle an. Die Startseite kommt aus `front-page.php`. Unter **Einstellungen → Lesen** kann «Start» als statische Homepage gewählt werden. Bei eigenen Permalinks die Permalink-Einstellungen einmal speichern.
4. Unter **Design → Customizer** Logo, Starttitel, öffentliche Kontaktadresse und Social-Media-Links festlegen. Ohne Kontaktadresse verwendet das Theme die interne Admin-Adresse für die Studio-Mails. Bei lokalen Tests den Mailversand vor der ersten Anfrage abfangen.
5. Unter **Termine** einzelne Zeiten freigeben oder für die Studienversion **Testjahr ergänzen** verwenden. Das füllt das gewählte Kalenderjahr einschliesslich Wochenenden und Feiertagen mit zukünftigen Testzeiten um 10.00 und 14.00 Uhr. Bereits erfasste Zeiten ersetzen den jeweiligen Vormittags- oder Nachmittagstermin. Buchungen bleiben erhalten. Eine erneute Ausführung ergänzt auch zuvor entfernte Zeiten. Die Monatsauswahl führt direkt zu den verfügbaren Monaten. Ohne freie Termine erscheint ein Kontaktlink. Buchung und Kontakt vom Seiten-Cache ausnehmen, damit die Formularprüfung aktuell bleibt.
6. Für den Live-Versand ein eigenes Postfach einrichten. Die Projektwebsite verwendet [WP Mail SMTP Lite](https://wordpress.org/plugins/wp-mail-smtp/) mit authentifiziertem SMTP, STARTTLS und Port 587. Zugangsdaten ausschliesslich in der jeweiligen Installation einrichten. Den tatsächlichen Posteingang für beide Rollen kontrollieren.

Bei einem Update im bestehenden Theme-Ordner zuvor Dateien und Datenbank sichern. Ein Wechsel von 1.1 auf die Knips-Inhalte aktualisiert Beispiele und setzt «Königlich» auf Entwurf. Eigene Zuordnungen anschliessend prüfen. Die ursprüngliche Termintabelle wird weiterverwendet.

## Inhalte pflegen

| Bereich | Inhalt |
| --- | --- |
| Welten | Titel, Beitragsbild, Textauszug, Empfehlung, Reihenfolge und je Ausstrahlung ein Bild, eine Bildidee und ein Schlusssatz |
| Gefühle | Titel und kurzer Satz für das Moodboard |
| Bildserien | Beitragsbild, Kategorie und Detailseite mit frei ergänzbaren WordPress-Galerien |
| Angebote | Beschreibung, Bild, Dauer und Preis. Leere Angaben erscheinen als «folgt». |
| Termine | Freigeben, entfernen, bestätigen und absagen. Vergangene Daten lassen sich gezielt löschen. |

In meinem Bildverzeichnis vom 30. Dezember 2026 habe ich festgehalten, welches Foto zu welchem Look gehört. Unter **Welten → Bearbeiten → Look-Finder · Motive und Texte** eine Bild-ID aus der Mediathek eintragen. Für die Originale jeweils Alternativtext und Bildnachweis ergänzen. Bei leeren Textfeldern gelten die 30 Vorlagen aus looks.php.

Ein eigenes Beitragsbild ersetzt das jeweilige Beispiel. Bei den Serien verschwinden die zusätzlichen Musterbilder, sobald ein eigenes Titelbild, ein Bildblock oder eine Galerie vorhanden ist. Ohne freie Termine erscheint eine Kontaktmöglichkeit. Bei fehlender öffentlicher Adresse sendet das Kontaktformular an das Studio, ohne die interne Admin-Adresse anzuzeigen.

## Umsetzung und Eigenanteil

Das [Neun-Schritte-Tutorial des Kurses](https://github.com/Interaktive-Medien/im4-vorbereitung/tree/master/neunschrittetheme) diente als Orientierung für klassische WordPress-Templates und Hooks. Ich habe das Konzept entwickelt, den Ablauf in Figma gestaltet und die Bilder ausgewählt. Die Kombinationsregeln, die Datenstruktur für die Looks, der Kalender und die Terminverwaltung sind projektspezifisch. Es gibt keinen Pagebuilder und kein Buchungsplugin.

Für die Programmierung des Themes habe ich ChatGPT mit Codex eingesetzt. Die KI erstellte den Code nach meinen Vorgaben und unterstützte mich bei der Fehlersuche, den Tests und der technischen Dokumentation. Der [Projektverlauf](PROJEKTVERLAUF.md) trennt die konzeptionellen Vorgaben, die technische Umsetzung und die überprüften Ergebnisse.

## Schwierigkeiten und Learnings

- **Eine freie Uhrzeit kann veraltet sein.** Zwei Personen können gleichzeitig denselben Tag sehen. Ein bedingtes Datenbank-Update reserviert die Zeit nur einmal. Die zweite Person erhält den aktuellen Kalender und kann mit ihren bisherigen Angaben fortfahren.
- **Ein erfolgreicher PHP-Test prüft noch keine Browserinteraktion.** Das WordPress-Feld namens `action` überdeckte die gleichnamige Formulareigenschaft. Erst das explizite Lesen des HTML-Attributs über `getAttribute` führte die Anfrage im Browser zum richtigen Ziel.
- **Auch kleine Layoutentscheidungen verändern den Funktionsumfang.** Zwei für Desktop vorgesehene Titelbilder auszublenden entfernte zunächst die ganzen Serien auf Mobilgeräten. Ein `picture`-Element tauscht jetzt nur die Motive aus.
- **Mailübergabe und Empfang sind getrennt zu testen.** Trotz erfolgreicher Übergabe wies der Zielserver eine Bestätigung ab. Nach der Umstellung auf das Projektpostfach konnte ich im Posteingang alle sechs Nachrichten zu Anfrage, Bestätigung und Absage prüfen. Details und Testgrenzen stehen im [Testprotokoll](TESTPROTOKOLL.md).

## Grenzen des Prototyps

Das Studio ist ein Studienprojekt. Eine Anfrage wird erst durch das Studio bestätigt. Bezahlen, Kundenkonten und private Galerien gehören nicht zum aktuellen Ablauf. Vor einem echten Betrieb sind insbesondere Portfolio, Konditionen, Impressum, Datenschutzangaben und Aufbewahrungsfristen für das tatsächliche Studio festzulegen.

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
