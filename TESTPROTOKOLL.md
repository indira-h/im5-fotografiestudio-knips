# Testprotokoll · Fotografiestudio Knips

[Website](https://sv3l19cmjtm.preview.infomaniak.website/) · [Terminwahl](https://sv3l19cmjtm.preview.infomaniak.website/termin-buchen/) · [Projektverlauf](PROJEKTVERLAUF.md) · [README](README.md)

## 31. Dezember 2026 · Theme 1.4.0

Die folgenden Nachtests liefen auf einer lokalen WordPress-Installation mit PHP 8.4, WordPress 7.2 und SQLite. Ein Filter für `pre_wp_mail` fing jede Nachricht vor dem Versand ab. Die sechs tatsächlich zugestellten Mails gehören zum separaten SMTP-Test mit 1.3.2 weiter unten.

| Prüffall | Vorgehen und erwartetes Ergebnis | Beobachtung |
| --- | --- | --- |
| Aktivierung | Die für GitHub vorgesehenen Theme-Dateien ohne die zwei separat lizenzierten Motive in einer neuen WordPress-Datenbank aktivieren. | Neun Seiten, fünf Welten, sechs Gefühle, sechs Serien, zwei Angebote und eine leere Termintabelle entstanden. Alle 30 Links wurden erzeugt. |
| Ersatzbilder | Titelmotiv und Bild 23 aus dem öffentlichen Paket auflösen. | Die Zahl 23 wurde anfangs anders behandelt als die Zeichenfolge «23». Nach der Typangleichung liefern beide das vorgesehene Ersatzbild. Beide Ersatzdateien sind vorhanden. |
| Bilder und Texte | Alle Links der Übersicht öffnen und Bildwelt, Gefühl, Beschreibung, Hauptmotiv und geladene Bilder abgleichen. | 30 von 30 Übereinstimmungen mit je vier geladenen Bildern am Desktop. Für alle 61 Motive der vollständigen Website sind Datei, Alternativtext und Quelle hinterlegt. |
| Mobile Navigation | Auf 320 Pixel Breite «Alle 30 Looks ansehen» öffnen. Im Portfolio nach beiden Kategorien filtern, neu laden und auf «Alle» zurückgehen. | Der zuvor ausgeblendete Link ist erreichbar. Je drei Serien pro Filter und sechs insgesamt. Beim erneuten Laden bleibt die Filterwahl erhalten. |
| Änderung und Abbruch | «Stark» und «Frei» mit «Ruhe» und «Stolz» übernehmen. Zeit, Name, «Musik» und Wunsch festlegen. Anschliessend auf «Frei» mit «Ruhe» und «Wärme» wechseln, übernehmen, erneut bearbeiten und mit Escape abbrechen. | Alle vier Angaben blieben erhalten. Die Empfehlung wechselte von Porträt auf Signature. Beim Abbruch blieb der zuletzt übernommene Look bestehen. |
| Konkurrenz im Browser | In zwei Tabs denselben Testtermin und dieselbe Uhrzeit wählen. Erst nach der ersten Reservierung im zweiten Tab absenden. | Die erste Anfrage erhielt die Reservierung. Der zweite Tab erhielt HTTP 409, entfernte die belegte Zeit und fokussierte die zweite freie Uhrzeit desselben Tages. Name und «Musik» blieben erhalten. |
| Erneute Auswahl | Im zweiten Tab die Alternative wählen und einen Look ergänzen. Das bewusst gewählte Porträt soll trotz anderer Empfehlung bestehen bleiben. | Die Anfrage gelang mit dem gewünschten Angebot und Look. Die beiden lokalen Zusatztermine wurden anschliessend freigegeben und entfernt. |
| Serverprüfungen | Ungültige Anfragen, Buchung mit und ohne Look, veraltete Verwaltungsschritte, Kontakt, Antwortadressen, Fehler beim Versand und Feiertagsantworten prüfen. | 49 Einzelprüfungen bestanden. Darunter waren 14 ungültige Eingaben. Die Konfliktantwort enthielt ausschliesslich ID und Zeit freier zukünftiger Termine. |
| Feiertagsdienst | Gültige landesweite und regionale Daten, falsches Jahr, unmögliches Datum, Verbindungsfehler und unlesbare Antwort lokal simulieren. | Nur gültige Einträge des angefragten Jahres erschienen. Die Wiederholung nutzte den Cache. Bei einem Fehler blieb die Terminverwaltung verfügbar. |

### Darstellung und Codeprüfung

Start, Portfolio, Angebote, Über mich, Look-Finder, Übersicht aller Looks, Terminbuchung, Kontakt, Impressum und Datenschutz wurden bei 320, 390, 768, 1024 und 1440 CSS-Pixeln auf Seitenbreite, sichtbare Hauptüberschrift und doppelte IDs geprüft. Bei allen 50 Kombinationen gab es genau eine sichtbare Hauptüberschrift, keine doppelte ID und keinen horizontalen Seitenüberlauf. Die neun PHP-Dateien bestanden die Syntaxprüfung mit `php -l`, die JavaScript-Datei mit `node --check studio.js`.

### So lässt sich der Buchungstest wiederholen

1. In einer eigenen Testinstallation den E-Mail-Versand lokal abfangen. Zwei freie Zeiten am selben zukünftigen Tag anlegen und die Buchungsseite in zwei getrennten Tabs öffnen.
2. In beiden Tabs dieselbe Uhrzeit und ein Angebot wählen. Ausschliesslich fiktive Testdaten verwenden. Im ersten Tab absenden, danach im zweiten. Eine Reservierung, zwei Benachrichtigungen und ein Konflikt mit alternativer Zeit sind zu erwarten.
3. Im Dashboard die offene Anfrage bestätigen. Eine bereits zuvor geöffnete Verwaltungsseite darf diesen neuen Zustand mit einer alten Aktion nicht überschreiben. Nach dem Neuladen die bestätigte Buchung absagen.
4. Die Uhrzeit muss wieder frei sein. Die Kontaktfelder der Zeile müssen leer sein. Für die drei Statuswechsel zusammen müssen je drei Nachrichten an die beiden Rollen erfasst sein. Die lokal angelegten freien Testzeiten entfernen.

### Nachtest auf Infomaniak · 1.4.0 und 1.4.1

Auf dem Server führte der Weg von «Stark und Frei» über das Porträt zur Terminwahl am 12. Februar um 13.30 Uhr. Nach dem Wechsel auf «Frei» waren der Testname, «Musik», die Notiz und die Uhrzeit weiterhin eingetragen. Die Empfehlung wechselte auf Signature. Beim Portfolio blieben auf 390 Pixeln alle sechs Serien erreichbar. Beide Kategorien zeigten je drei Einträge. Die Übersicht enthielt 30 Direktlinks. Im Dashboard erschien für den 1. Januar 2027 der Hinweis «Neujahrstag» und für 2028 ein Hinweis auf fehlende Daten. Die Datumseingabe wurde ohne Speicherung geleert.

Mit dem angemeldeten Bewertungszugang schob sich bei 320 Pixeln das Profilbild in der WordPress-Leiste vor das mobile Menü. In Version 1.4.1 passt sich die Breite der fünf Schnellaktionen dem Bildschirm an. Profil und Schnellaktionen stehen nun in einer Zeile. Auf Look-Übersicht und Buchungsseite liess sich das Menü per Klick öffnen und mit Escape schliessen. Startseite und Kalender hatten auch angemeldet bei allen fünf Breiten keinen horizontalen Überlauf.

Die beiden Zeiten am 12. Februar, der 15. Februar um 14.00 Uhr und der 3. März 2027 um 16.00 Uhr waren auswählbar. Der Nachtest endete vor dem Absenden. Alle vier Testzeiten blieben frei. Es wurden keine neuen Live-Mails ausgelöst.

## 30. Dezember 2026 · Entwicklung bis Theme 1.3.2

### Ergebnisse

| Prüfung | Erwartung | Beobachtung |
| --- | --- | --- |
| Navigation und Portfolio · live | Haupt- und Fussnavigation führen zu den vorgesehenen Seiten. Die Filter grenzen die Serien ein. | Beide Filter zeigten je drei Serien. Die Gesamtansicht zeigte sechs. Alle sechs Detailseiten öffneten sich mit je vier Bildern. Das mobile Menü liess sich mit Escape schliessen. |
| Look-Finder · lokal | Alle 30 Einträge führen zum passenden Ergebnis. | Bei 30 von 30 Links stimmten Bildwelt, Gefühl, Beschreibung und sichtbares Hauptfoto mit der Übersicht überein. Jedes Ergebnis zeigte vier geladene Fotos. Für alle 61 Motive waren Datei, Alternativtext und Quellenangaben hinterlegt. |
| Auswahl und Übergabe · live | Pro Schritt sind eine oder zwei Optionen möglich. Eigene Wünsche bleiben beim Ändern erhalten. | Leere Auswahl und dritte Option lösten Hinweise aus. «Frei» und «Mutig» mit «Lebensfreude» und «Stolz» führten zum Signature-Shooting. Wunsch und Auswahl kamen in der Verwaltung an. |
| Buchungsablauf · live | Ein reservierter Termin verschwindet aus der Auswahl. Die Absage gibt ihn wieder frei. | Einen zusätzlichen Termin angelegt, angefragt, bestätigt, abgesagt und nach der Freigabe wieder entfernt. Die vier ursprünglichen Termine blieben erhalten. |
| Eingaben · lokal | Fehlerhafte Anfragen lösen weder eine Reservierung noch eine E-Mail aus. | Alle elf ungültigen Fälle wurden abgewiesen. Auch vergangene, doppelte und ungültige Termine liessen sich nicht neu anlegen. |
| Doppelbuchung · lokal | Bei zwei Anfragen für dieselbe Uhrzeit ist genau eine erfolgreich. | Sowohl bei Wiederholung als auch bei zwei parallel gestarteten PHP-Prozessen blieb genau eine Buchung bestehen. Die zweite Anfrage erhielt HTTP 409 und löste keine weiteren Nachrichten aus. |
| Verwaltung · lokal | Eine veraltete Aktion darf den aktuellen Status nicht überschreiben. | Ein reservierter Termin liess sich nicht entfernen. Eine veraltete Absage wurde abgewiesen. Die gültige Absage leerte die Buchungsfelder und gab den Termin frei. |
| Kontaktformular · lokal und live | Ungültige Felder sind markiert. Der Hinweis verschwindet nach der Korrektur. | Der Hinweis blieb zunächst stehen. Nach der Korrektur in Version 1.3.1 verschwand er in beiden Umgebungen. Die Erfolgsmeldung wurde lokal mit abgefangenem Versand geprüft. |

### Kalender und mobile Ansicht

Acht Seiten wurden lokal bei 320, 390, 768, 1024 und 1440 CSS-Pixeln geprüft. In der ersten Runde lag der nächste Monat bei den zwei kleinsten Breiten ausserhalb des sichtbaren Kalenders. Nach der Korrektur waren beide Pfeile bei allen fünf Breiten 44 Pixel breit und im sichtbaren Bereich. Auf der Website funktionierte der Wechsel von Februar zu März und zurück bei beiden Mobilbreiten. Bei 320 Pixeln ragte die WordPress-Adminleiste im angemeldeten Zustand um 7 Pixel über den Rand. Der Kalender selbst passte in die verfügbare Breite.

Zum Abschluss waren am 12. Februar 2027 um 10.00 und 13.30 Uhr, am 15. Februar um 14.00 Uhr und am 3. März um 16.00 Uhr alle vier Testtermine auswählbar. Zeitzone Europe/Zurich.

### E-Mail-Zustellung

- Beim ersten Durchlauf am 29. Dezember wurde der Eingang aller sechs Nachrichten bestätigt.
- Am 30. Dezember meldete WordPress für Anfrage, Bestätigung und Absage je zwei erfolgreiche Übergaben an das Mailsystem. Für die Kontaktanfrage wurde eine weitere Übergabe gemeldet. Beide Buchungsrollen verwendeten dasselbe Testpostfach.
- Der empfangende Server wies mindestens eine Nachricht «Termin bestätigt» mit SMTP-Code 554 wegen der Reputation einer beteiligten Domain ab. Die Meldung nennt die betroffene Domain nicht. Für die übrigen Nachrichten dieses früheren Durchlaufs liegt keine Einzelbestätigung vor.
- Ein lokal simulierter sofortiger Versandfehler liess die Buchung bestehen und löste einen Hinweis in der Verwaltung aus. Eine spätere Ablehnung ist für WordPress bei der Übergabe noch nicht erkennbar. Die Formulare unterscheiden deshalb die gespeicherte Anfrage beziehungsweise den Versand vom Empfang.

#### Nachtest mit authentifiziertem SMTP und Theme 1.3.2

Der Versand läuft über ein eigenes Projektpostfach bei Infomaniak und WP Mail SMTP Lite mit STARTTLS auf Port 587. Das Gerätepasswort bleibt ausserhalb des Repositorys. Die Studio-Mails tragen den Zusatz «[Studio]» im Betreff und verweisen auf den Menüpunkt «Termine» in WordPress. Die temporäre Vorschauadresse erscheint nicht mehr im Nachrichtentext.

Nach einem fehlgeschlagenen Anmeldeversuch wurde das Gerätepasswort neu eingetragen. Die einzelne SMTP-Testmail kam im regulären Posteingang des Zielpostfachs an. Danach wurde für den 19. Februar 2027 um 11.45 Uhr ein zusätzlicher Testtermin angefragt, bestätigt und wieder abgesagt. WordPress meldete für alle sechs Buchungsnachrichten eine erfolgreiche Übergabe. Der Zusatztermin wurde entfernt. Die vier Bewertungstermine blieben frei.

**Zustellung im Nachtest bestätigt (6 von 6).** Im gemeinsamen Testpostfach kamen für Anfrage, Bestätigung und Absage jeweils beide Nachrichten an, eine für die buchende Person und eine für das Studio. Damit wurde auch die zuvor abgewiesene Terminbestätigung erfolgreich zugestellt. Die separate SMTP-Testmail ist in diesen sechs Nachrichten nicht mitgezählt.

### Testumgebung und Grenzen

Die Buchung wurde auf Infomaniak mit Theme 1.3.0 und erneut mit 1.3.2 vollständig durchgespielt. Der Nachtest mit 1.3.1 umfasste Kalender, Verfügbarkeit und Formularvalidierung ohne erneuten Live-Versand. Die Verwaltung wurde mit einer bestehenden Sitzung geprüft. Lokal liefen WordPress 7.2 und PHP 8.4 mit einer isolierten SQLite-Datenbank und abgefangenen E-Mails. Beim lokalen Nachtest mit 1.3.2 bestanden 42 Prüfungen. Sie umfassten unter anderem die Antwortadressen, die Empfängerrollen und das Verhalten bei simulierten Versandfehlern. Die Syntaxprüfung aller neun PHP-Dateien und von studio.js verlief fehlerfrei.

Die Mobilprüfung verwendete simulierte Browserbreiten. Tests auf physischen Smartphones, ein erneuter Passwort-Login und ein standardisierter Lasttest waren nicht Teil dieses Durchlaufs.
