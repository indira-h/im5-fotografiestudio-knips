# Funktionstest vom 30. Dezember 2026

[Fotografiestudio Knips](https://sv3l19cmjtm.preview.infomaniak.website/) · [Terminauswahl](https://sv3l19cmjtm.preview.infomaniak.website/termin-buchen/) · [Projektbeschreibung](README.md)

**Funktionstest abgeschlossen.** Nach der Umstellung auf authentifizierten SMTP-Versand wurde der Eingang aller sechs Buchungsmails bestätigt. Der Buchungsstatus ist direkt in WordPress unter «Termine» sichtbar.

## Ergebnisse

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

## Kalender und mobile Ansicht

Acht Seiten wurden lokal bei 320, 390, 768, 1024 und 1440 CSS-Pixeln geprüft. In der ersten Runde lag der nächste Monat bei den zwei kleinsten Breiten ausserhalb des sichtbaren Kalenders. Nach der Korrektur waren beide Pfeile bei allen fünf Breiten 44 Pixel breit und im sichtbaren Bereich. Auf der Website funktionierte der Wechsel von Februar zu März und zurück bei beiden Mobilbreiten. Bei 320 Pixeln ragte die WordPress-Adminleiste im angemeldeten Zustand um 7 Pixel über den Rand. Der Kalender selbst passte in die verfügbare Breite.

Zum Abschluss waren am 12. Februar 2027 um 10.00 und 13.30 Uhr, am 15. Februar um 14.00 Uhr und am 3. März um 16.00 Uhr alle vier Testtermine auswählbar. Zeitzone Europe/Zurich.

## E-Mail-Zustellung

- Beim ersten Durchlauf am 29. Dezember wurde der Eingang aller sechs Nachrichten bestätigt.
- Am 30. Dezember meldete WordPress für Anfrage, Bestätigung und Absage je zwei erfolgreiche Übergaben an das Mailsystem. Für die Kontaktanfrage wurde eine weitere Übergabe gemeldet. Beide Buchungsrollen verwendeten dasselbe Testpostfach.
- Der empfangende Server wies mindestens eine Nachricht «Termin bestätigt» mit SMTP-Code 554 wegen der Reputation einer beteiligten Domain ab. Die Meldung nennt die betroffene Domain nicht. Für die übrigen Nachrichten dieses früheren Durchlaufs liegt keine Einzelbestätigung vor.
- Ein lokal simulierter sofortiger Versandfehler liess die Buchung bestehen und löste einen Hinweis in der Verwaltung aus. Eine spätere Ablehnung ist für WordPress bei der Übergabe noch nicht erkennbar. Die Formulare unterscheiden deshalb die gespeicherte Anfrage beziehungsweise den Versand vom Empfang.

### Nachtest mit authentifiziertem SMTP und Theme 1.3.2

Der Versand läuft über ein eigenes Projektpostfach bei Infomaniak und WP Mail SMTP Lite mit STARTTLS auf Port 587. Das Gerätepasswort bleibt ausserhalb des Repositorys. Die Studio-Mails tragen den Zusatz «[Studio]» im Betreff und verweisen auf den Menüpunkt «Termine» in WordPress. Die temporäre Vorschauadresse erscheint nicht mehr im Nachrichtentext.

Nach einem fehlgeschlagenen Anmeldeversuch wurde das Gerätepasswort neu eingetragen. Die einzelne SMTP-Testmail kam im regulären Posteingang des Zielpostfachs an. Danach wurde für den 19. Februar 2027 um 11.45 Uhr ein zusätzlicher Testtermin angefragt, bestätigt und wieder abgesagt. WordPress meldete für alle sechs Buchungsnachrichten eine erfolgreiche Übergabe. Der Zusatztermin wurde entfernt. Die vier Bewertungstermine blieben frei.

**Zustellung im Nachtest bestätigt (6 von 6).** Im gemeinsamen Testpostfach kamen für Anfrage, Bestätigung und Absage jeweils beide Nachrichten an, eine für die buchende Person und eine für das Studio. Damit wurde auch die zuvor abgewiesene Terminbestätigung erfolgreich zugestellt. Die separate SMTP-Testmail ist in diesen sechs Nachrichten nicht mitgezählt.

## Testumgebung und Grenzen

Die Buchung wurde auf Infomaniak mit Theme 1.3.0 und erneut mit 1.3.2 vollständig durchgespielt. Der Nachtest mit 1.3.1 umfasste Kalender, Verfügbarkeit und Formularvalidierung ohne erneuten Live-Versand. Die Verwaltung wurde mit einer bestehenden Sitzung geprüft. Lokal liefen WordPress 7.2 und PHP 8.4 mit einer isolierten SQLite-Datenbank und abgefangenen E-Mails. Beim lokalen Nachtest mit 1.3.2 bestanden 42 Prüfungen. Sie umfassten unter anderem die Antwortadressen, die Empfängerrollen und das Verhalten bei simulierten Versandfehlern. Die Syntaxprüfung aller neun PHP-Dateien und von studio.js verlief fehlerfrei.

Die Mobilprüfung verwendete simulierte Browserbreiten. Tests auf physischen Smartphones, ein erneuter Passwort-Login und ein standardisierter Lasttest waren nicht Teil dieses Durchlaufs.
