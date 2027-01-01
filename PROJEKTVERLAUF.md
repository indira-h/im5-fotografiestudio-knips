# Vom Fotowunsch zur Terminanfrage

[Projektübersicht](README.md) · [Funktionstests](TESTPROTOKOLL.md) · [Commit-Verlauf](https://github.com/indira-h/im5-fotografiestudio-knips/commits/main/)

## Ausgangsfrage

Wie kann ich Menschen die Anfrage für ein Shooting erleichtern, wenn sie noch keine Bildidee haben oder ihren Wunschstil nicht benennen können? Mit dem Portfolio zeige ich, welche Aufnahmen ich anbieten möchte. Im Look-Finder verbinde ich eine Bildwelt mit einem Gefühl. So können sich Interessierte vorstellen, wie sich ihr eigenes Shooting anfühlen könnte. Ein Wunsch wie «Abendlicht am See» verbindet diesen Vorschlag mit der späteren Anfrage.

Mir war auch wichtig, dass ich Motive, Angebote und Termine selbst in WordPress pflegen kann. Sobald eine Anfrage eingeht, ist der Termin reserviert. So habe ich Zeit, die Anfrage zu prüfen und persönlich zu beantworten.

## Entwicklung in vier Etappen

In diesem Rückblick fasse ich die bis zum 31. Dezember 2026 im Repository dokumentierten Arbeitsschritte zusammen. Die Daten beziehen sich auf die Versionierung. Sie belegen keine Arbeitsstunden.

| Stand | Entscheidung und Umsetzung | Woran die Änderung überprüfbar ist |
| --- | --- | --- |
| [28.12. · Grundversion](https://github.com/indira-h/im5-fotografiestudio-knips/commit/6ff9e7fb3776bc93a7904a7faf179197e67ea1e4) | Portfolio, Bildwelten, Gefühle und Angebote werden in WordPress gepflegt. Für die Verfügbarkeit erhält jeder Zeitpunkt eine eigene Zeile in einer separaten Tabelle. | Beispieldaten nach der Aktivierung, Inhalte im Dashboard, Übergänge zwischen frei, offen und bestätigt. |
| [29.12. · Vorschau](https://github.com/indira-h/im5-fotografiestudio-knips/commit/c31d54999f470bd817fa229f4b1c46991db708bc) und [erste Buchungstests](https://github.com/indira-h/im5-fotografiestudio-knips/commit/bd58660e9a4431fd30215ea97e3a48055cabc41b) | Die Infomaniak-Vorschau macht den vollständigen Weg vom Look zur Reservierung zugänglich. Zwei Uhrzeiten am selben Tag und ein weiterer Monat machen die Kalenderlogik überprüfbar. | [Erster bestätigter Maileingang](https://github.com/indira-h/im5-fotografiestudio-knips/commit/73f962452c24c81f4df0efebff6649248a2b7064) und erneute Freigabe nach Absage. |
| [30.12. · Gestaltung](https://github.com/indira-h/im5-fotografiestudio-knips/commit/cfd978bacbafbb5642086f4cc1f6384b3f58959b), [Knips](https://github.com/indira-h/im5-fotografiestudio-knips/commit/b0a2127bd830d6c570ae842c5feacfcebbb13581) und [Bildkonzept](https://github.com/indira-h/im5-fotografiestudio-knips/commit/ceb1c3af67035351d9bfd3db55bd6d3f338278e3) | Der überarbeitete Entwurf konkretisiert fünf Bildwelten und sechs Gefühle. Jede Kombination erhält eine Szene, einen Schluss und ein Bild. Kontakt ist nun auch ohne freien Termin möglich. | [Übersicht aller 30 Vorschläge](https://sv3l19cmjtm.preview.infomaniak.website/look-finder/?ansicht=alle) und 61 Bildnachweise. |
| [30.12. · Fehleranalyse](https://github.com/indira-h/im5-fotografiestudio-knips/commit/5c922cbd98b6f16972f9824fba524620f5bc9804) bis 31.12. · Nachtests | Der Monatswechsel auf kleinen Displays und die Rückmeldung bei Eingabefehlern wurden korrigiert. Nach einer Mailablehnung folgten [angepasste Antwortadressen](https://github.com/indira-h/im5-fotografiestudio-knips/commit/b0fc9b2287519a7222dc5b70c95a7b5df10779f2) und [authentifizierter Versand](https://github.com/indira-h/im5-fotografiestudio-knips/commit/ad8599b5c47e2bfb712582774ec2b5d22bb76fa4). In 1.4.0 bleiben Formulardaten beim Ändern des Looks erhalten. In 1.4.1 bleibt das Mobilmenü unter der WordPress-Werkzeugleiste erreichbar. | [Eingang der sechs Mails](https://github.com/indira-h/im5-fotografiestudio-knips/commit/c63c6ccc290c19c2ffe43b11cab9fac511236e41), konkurrierende Anfragen in zwei Tabs, mobile Serien und Neuinstallation im [Testprotokoll](TESTPROTOKOLL.md). |

## Wie ein Look entsteht

Die erste Bildwelt steuert das empfohlene Angebot. Für den Text werden die erste gewählte Welt und das erste Gefühl zu einem Paar zusammengeführt. Das letzte Paar liefert den Schlusssatz. Eine zweite Bildwelt ergänzt eine weitere Szene. Dadurch ist die Auswahlreihenfolge sichtbar und das Ergebnis lässt sich wiederholen.

| Eingabe in Klickreihenfolge | Herkunft des Textes | Empfehlung |
| --- | --- | --- |
| Frei · Ruhe | Szene und Schluss aus Frei × Ruhe | Signature-Shooting mit Styling |
| Frei · Ruhe, Stolz | Szene aus Frei × Ruhe und Schluss aus Frei × Stolz | Signature-Shooting mit Styling |
| Stark, Frei · Ruhe, Stolz | Szene aus Stark × Ruhe, dann Szene und Schluss aus Frei × Stolz | Porträt |
| Frei, Stark · Ruhe, Stolz | Szene aus Frei × Ruhe, dann Szene und Schluss aus Stark × Stolz | Signature-Shooting mit Styling |

Das Moodboard kombiniert passende Aufnahmen. Bei «Frei» und «Frei und Mutig» folgen die Zusatzmotive dem Bildkonzept. Andere Kombinationen nutzen die verfügbaren Motiv- und Weltbilder in einer festgelegten Reihenfolge. Das Angebot kann bei der Buchung unabhängig davon geändert werden.

## Aufbau des Themes

| Zuständigkeit | Umsetzung |
| --- | --- |
| Seiten und Inhalte | [functions.php](functions.php) registriert vier Inhaltstypen, Kategorien und Einstellungen. Die Seiten werden über gespeicherte IDs aufgelöst. Titel können dadurch geändert werden. |
| Bild- und Textauswahl | [looks.php](looks.php) enthält die Ausgangstexte und die Bearbeitungsfelder für einzelne Paare. [fotos.php](fotos.php) verwaltet Motive, Alternativtexte, Quellen und Ersatzbilder. |
| Darstellung | [front-page.php](front-page.php), [index.php](index.php) und [module.php](module.php) setzen die Seiten zusammen. [header.php](header.php), [footer.php](footer.php) und [style.css](style.css) bilden den gemeinsamen Rahmen. |
| Interaktion | [studio.js](studio.js) steuert Filter, Auswahl, Kalender und Formularrückmeldungen. Der Look-Finder wird innerhalb der Buchung aus derselben Vorlage aufgebaut. |
| Speicherung und Versand | [termine.php](termine.php) enthält Datenbankzugriffe, WordPress-Aktionen, Verwaltungsansicht, Feiertagsabruf und Mailversand. Die SMTP-Verbindung ist separat in WordPress eingerichtet. |

### Von der Auswahl zur Datenbank

Ein Look-Entwurf mit Auswahl, Empfehlung und freiwilligem Wunsch wird über `sessionStorage` im selben Tab weitergegeben. Nach einer Stunde wird er beim Lesen verworfen. Die erfolgreiche Anfrage entfernt den Entwurf. Name, E-Mail und Telefon bleiben beim Bearbeiten des Looks im bestehenden Formular. Die URL der Motivübersicht enthält nur die IDs der jeweiligen Bildauswahl.

Beim Absenden prüft WordPress die Anfrage erneut. Dazu gehören die Formular-Kennung (Nonce), ein verborgenes Spamfeld, ein zeitweiliges Anfragelimit, zulässige IDs, Längen und die E-Mail-Adresse. Das Angebot und die Bezeichnungen der Auswahl werden aus den veröffentlichten Inhalten ermittelt. Ein Kontaktformular verschickt nur eine Nachricht und verändert keinen Termin.

### Warum eine eigene Termintabelle?

Der Startzeitpunkt ist eindeutig. Die öffentliche Abfrage liefert ausschliesslich ID und Startzeit der zukünftigen freien Einträge. Das Studio verwaltet Buchungsdaten mit der WordPress-Berechtigung `manage_options`.

```mermaid
stateDiagram-v2
    state "Bestätigt" as Bestaetigt
    [*] --> Frei : Studio gibt Uhrzeit frei
    Frei --> Offen : Anfrage reserviert
    Offen --> Bestaetigt : Studio bestätigt
    Offen --> Frei : Absage
    Bestaetigt --> Frei : Absage
    Frei --> [*] : Zeit entfernen
```

Ein einzelnes bedingtes SQL-Update prüft ID, Zeitpunkt und Status und reserviert die Zeile. Wurde sie inzwischen belegt, erhält das Formular HTTP 409 und die aktuelle freie Terminliste. Nur die erfolgreiche Anfrage löst die zwei Buchungsmails aus. Für Aktionen im Dashboard wird zusätzlich die Versionsnummer der Zeile verglichen. Ein altes Browserfenster kann dadurch keine zwischenzeitlich geänderte Anfrage absagen.

Bei einer Absage werden die Buchungsfelder geleert. Die Benachrichtigung verwendet die zuvor gelesenen Angaben. Bereits versendete Mails bleiben in den Postfächern. Vergangene Einträge können im Dashboard entfernt werden.

### Wenn externe Dienste ausfallen

Die [OpenHolidays API](https://www.openholidaysapi.org/en/) liefert öffentliche Feiertage der Schweiz für das laufende und das folgende Jahr. Der Server fragt Land, Sprache und Zeitraum ab. Die Buchungsdaten bleiben beim Studio. Regionale Feiertage sind als solche markiert. Erfolgreiche Daten bleiben einen Tag im Cache. Bei Ausfall oder unbrauchbaren Daten folgen eine kurze Pause von fünf Minuten und ein Hinweis für die manuelle Prüfung. Die Freigabe eines Termins bleibt möglich.

WordPress übergibt Buchungsmails einzeln an das Mailsystem. Bei einem sofortigen Fehler bleibt der Termin reserviert und die Verwaltung zeigt einen Hinweis. Eine spätere Ablehnung lässt sich allein aus dem Rückgabewert von `wp_mail` nicht erkennen. Deshalb wurde der Empfang separat geprüft.

## Herkunft und Grenzen

Mit meinem Projektkonzept und meinem [Figma-Entwurf](https://www.figma.com/design/o3uTxPKKTjqYeS5uTbKJCq/Fotografie-Indira?node-id=0-1) habe ich die Gestaltung der Website festgelegt. Ich habe die Bilder ausgewählt und das Quellenverzeichnis zusammengestellt. Die Fotos sind Beispielaufnahmen mit den [hier ausgewiesenen Quellen](README.md#bild--und-schriftquellen). Das Kursbeispiel gab Orientierung für die WordPress-Grundstruktur. Die Verknüpfung von Bildideen, Angebot und Termin wurde für Knips entwickelt.

Für die Programmierung, die Einrichtung der Testumgebung, die Fehleranalyse, die Tests und die technische Dokumentation habe ich ChatGPT mit Codex eingesetzt. Ob die Nachrichten tatsächlich ankamen, habe ich im Posteingang geprüft. Was ich dabei gelernt habe und wie ich die Zusammenarbeit mit der KI einschätze, beschreibe ich in meiner [Reflexion](REFLEXION.md).
