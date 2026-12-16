# Zibbi – Website (Etappe 1) – Design

## Absicht
Zibbi (https://zibbi.biz) ist eine eigenständige Pixel-Community im Browser:
eigene Marke, eigene Grafik, eigener Code. Kein Nachbau eines bestehenden
Spiels und keine fremden Assets. Etappe 1 liefert die Website, über die sich
Spieler registrieren, anmelden und später die Spielwelt starten.

## Ziele
- Startseite: Logo, kurzer Text zur Welt, Spieler online, neueste News,
  Buttons für Registrieren und Einloggen.
- Konto: Registrierung (Name, E-Mail, Passwort), Login, Logout,
  „Passwort vergessen“ per E-Mail-Link (ausdrücklich gewünscht).
- Mitgliederbereich: eigenes Profil mit Motto und Avatar-Vorschau, News lesen,
  Rangliste, „Spielen“-Button.
- Admin-Bereich: News schreiben/bearbeiten/löschen, Nutzer suchen, sperren,
  Ränge vergeben.
- Oberfläche auf Deutsch, eigenes Design in Pixel-Optik.
- „Spielen“ erzeugt ein einmaliges, kurzlebiges Login-Ticket, mit dem sich
  der spätere Spiel-Client am Spielserver anmeldet.

## Nicht-Ziele (Etappe 1)
- Spielserver und Spiel-Client (Etappe 2, auf dem VPS).
- Shop, Währung, Handel, Forum.

## Anti-Ziele
- Grafiken, Namen, Texte oder Look eines bestehenden Spiels übernehmen.
- Kompatibilität mit fremden Emulatoren oder Clients.

## Rahmenbedingungen
- Website läuft auf Hetzner-Webspace (PHP + MariaDB, kein Dauerprozess).
- Spielserver später auf dem Synesto-VPS.
- E-Mail-Versand über SMTP des Webspace; in der Entwicklung ins Log.

## Ansätze
1. **Laravel + Blade + MariaDB (gewählt).** Läuft auf einfachem Webspace,
   bringt Login, Passwort-Reset, Validierung und Migrationen mit; wenig
   eigener Sicherheitscode.
2. Fertiges Retro-CMS anpassen – verworfen: an fremde Emulatoren und fremde
   Assets gebunden, widerspricht der Absicht.
3. Eigenes PHP ohne Framework – verworfen: Login und Passwort-Reset selbst
   zu bauen ist fehleranfällig und bringt keinen Vorteil.
4. Getrennte SPA (React) + API – verworfen: mehr Aufwand und Build-Schritte,
   ohne dass die Website davon profitiert.

Der Nutzer hat die Technikwahl abgegeben; Ansatz 1 ist meine Entscheidung.

## Regeln
- Nutzername: 3–20 Zeichen, Buchstaben/Ziffern/`-`/`_`, eindeutig.
- Passwort: mindestens 8 Zeichen, gehasht (Laravel-Standard).
- Login und Passwort-Reset sind gegen Durchprobieren gedrosselt.
- Passwort-Reset verrät nicht, ob eine E-Mail existiert.
- Gesperrte Nutzer können sich nicht anmelden.
- Ränge: Mitglied, Moderator, Admin. Nur Admins sehen den Admin-Bereich.
- Login-Ticket: zufällig, einmalig, 60 Sekunden gültig, nur gehasht gespeichert.
- Rangliste sortiert vorerst nach Online-Zeit/Punkten-Feld (wird von Etappe 2
  gefüllt); „Spieler online“ ebenfalls, bis dahin 0.

## Meine Festlegungen (nicht vom Nutzer entschieden)
- Thema der Welt ist noch offen; Texte bleiben neutral („Deine Pixel-Welt“).
- Avatar-Vorschau ist vorerst ein eigener, einfacher Pixel-Platzhalter mit
  wählbarer Farbe.
- Der erste registrierte Account wird nicht automatisch Admin; ein Admin wird
  per Konsolenbefehl ernannt.

## Dem Umsetzer überlassen
Dateistruktur, Routen-Namen, CSS-Details, Testaufteilung.
