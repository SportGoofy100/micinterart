# MicInterArt: Atelierfolge

[Rundgang im Browser](atelierfolge.html) · [Desktop-Mockup](desktop.png) · [Mobil-Mockup](mobil.png)

**Leitidee:** Die Startseite hängt jeweils ein Werk auf. Erst kommt man ihm so nahe, dass nur eine Stelle zu sehen ist. Dann tritt man zurück, liest ein Gedicht und entdeckt eine Möglichkeit, selbst mit Farbe zu arbeiten. Wer gezielt ein Werk sucht, soll die Hängung überspringen können. Das Scrolltempo bestimmt immer der Besucher.

## Die erste Hängung

| Kapitel | Was man sieht | Was beim Scrollen passiert |
| --- | --- | --- |
| Bild | Ein Ausschnitt über die ganze Breite, darauf die Wortmarke. Darunter beginnt schon die weiße Galeriewand. | Beim Verlassen des Einstiegs gibt das Bild ein wenig mehr Fläche frei. Das ganze Motiv steht anschließend ohne Beschnitt neben zwei kurzen Betrachtungsimpulsen. |
| Wort | Dunkelgrün, ein Gedichtauszug in weißer Serifenschrift, viel Platz für die originalen Zeilenumbrüche. | Ein bewusster Stillstand. Kein zeichenweises Einblenden. In der Theme-Fassung führt der Gedichttitel zum vollständigen Text. |
| Atelier | Ein thematisch passender Workshop mit einer einzigen Aktion. | Die Erzählung endet vor der Buchung. Termin, Preis und Verfügbarkeit kommen auf der bestehenden Produktseite aus WooCommerce. |

**Motiv im Mockup:** das öffentliche Beitragsbild zu [Farbe erleben: Abende mit Aquarylic](https://micinterart.de/produkt/farbe-erleben-abende-mit-aquarylic/). Kein vermeintliches Originalgemälde, keine erfundenen Maße oder Preise. Die Wortpause ist eine eigens gekennzeichnete Textskizze. Für die erste echte Hängung bitte ein Werkbild ohne eingebrannte Schrift und ein eigenes Gedicht mit einem verwandten Motiv wählen; der Workshop ist optional. Die HTML-Vorschau lädt das Bild von micinterart.de, die PNGs funktionieren offline.

## Gestaltungsentscheidungen

- **Farbe:** Dunkelgrün `#133A30` trägt Wortmarke und Gedicht, Weiß die ganze Werkabbildung. Gold `#E2AC12` aus dem bisherigen Werkarchiv markiert Anfang und Übergänge. Kein Gold für kleinen Lesetext auf Weiß und kein Farbfilter über dem vollständigen Werk.
- **Schrift:** Große ruhige Serifentitel, gut lesbare serifenlose Navigation und knappe Bildlegenden wie in einem Ausstellungskatalog. Kein externer Schriftabruf für das Mockup.
- **Bewegung:** Nur die Annäherung ans Bild wird animiert; kein Scrollzwang, kein Autoplay und kein seitliches Wischen als Voraussetzung. Auf dem Smartphone folgen Bild, Legende und Text untereinander. Bei reduzierter Bewegung entfallen Zoom und Fixierung. Ohne JavaScript bleiben alle Kapitel erreichbar.
- **Referenzen:** Die [Rijksmuseum Stories](https://www.rijksmuseum.nl/en/stories) führen über einzelne Werke und Details in größere Erzählungen. Davon stammt die Entscheidung, mit einer konkreten Bildstelle zu beginnen. [Tates Künstlerverzeichnis](https://www.tate.org.uk/art/artists) ist der funktionale Gegenpol: Auch neben einer Inszenierung braucht es einen direkten Weg ins Archiv. Keine fremden Bilder, Texte oder Layouts werden übernommen. Bild, Lyrik und eigenes Arbeiten bilden hier eine eigene Folge.

## Anschluss an WordPress

Empfehlung: Eine wählbare Seitenvorlage im vorhandenen Blocksy-Child-Theme, zunächst für eine separate Vorschauseite. Keine zweite Produktverwaltung und kein Wechsel auf ein leeres Child-Theme: Das jetzige Theme lädt selbst die Module für Werkprodukte, Workshopbuchungen und Gutscheine. Die vorhandenen Archive, Produktansichten, Publikationen, Menüs und Kaufwege behalten ihre URLs und bleiben auch ohne Rundgang benutzbar.

Die Redaktion wählt pro Sprache bestehende Beiträge über ihre IDs: ein WooCommerce-Produkt vom Typ `werk`, optional ein `gedicht` und ein Workshopprodukt. Das Template liest Titel, Beitragsbild, Permalink, `serie`, `_werk_year`, `_werk_dimensions` und `_werk_materials` aus dem Bestand. Nur die Zusammenstellung, der Bildfokus und kurze Betrachtungsimpulse sind neu. Produkttexte oder Preise werden nicht dupliziert. Die IDs werden je Sprache mit Polylang aufgelöst. Fehlen Übersetzung oder optionale Inhalte, entfällt das Kapitel samt Sprunglink; fehlt das Werkbild, erscheint ein Textauftakt mit Link zum Archiv.

## Vor dem Einsatz

1. Gestaltung und erste Hängung freigeben. Bis dahin keine Änderungen an WordPress oder Hosting.
2. Erst danach die Vorlage auf einer gesicherten, nicht indexierbaren Staging-Kopie erproben. Echte Zahlungen und ausgehende Kundenmails dort deaktivieren.
3. Mit Bestandsdaten in DE und EN Werk, Serie, Gedicht, Workshop, Publikationen und alte Direktlinks prüfen. Workshopbuchung mit Teilnehmerfeldern, Rabatt und Gutschein im Testzahlungsweg durchspielen.
4. Mobilgerät, Tastaturnavigation, reduzierte Bewegung, fehlende Bilder und leere Kapitel prüfen. Für Mobilgeräte passende WordPress-Bildgrößen ausliefern und nur das Einstiegsbild priorisieren.
5. Erst nach Abnahme als Startseite zuweisen. Rückweg: bisherige Startseite wieder auswählen; Bestandsinhalte bleiben unverändert.