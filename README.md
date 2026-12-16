# Zibbi

Zibbi ist eine eigenständige Pixel-Community im Browser: eigene Welt, eigene
Grafik, eigener Code. Die Seite läuft unter <https://zibbi.biz>.

Zibbi ist kein Nachbau eines bestehenden Spiels. Alle Grafiken, Texte und der
gesamte Code entstehen in diesem Repository; fremde Spiel-Assets, Emulatoren
oder Clients werden nicht verwendet.

## Stand

Abgehakt ist, was fertig ist und von automatischen Tests abgedeckt wird.

**Etappe 1 – Website**

- [x] Laravel-Grundgerüst
- [x] Registrierung, Login, Logout
- [x] Passwort vergessen (Link per E-Mail) und Passwort ändern
- [x] Startseite mit News und Online-Zähler
- [x] Profil mit Motto und Avatar-Vorschau
- [x] News
- [x] Rangliste
- [x] Admin-Bereich (News, Nutzer sperren, Ränge)
- [x] Login-Ticket für den Spielserver
- [x] Eigenes Pixel-Design
- [ ] Auf dem Webspace eingerichtet und mit echtem E-Mail-Versand geprüft

Online-Zähler und Punkte bleiben bei 0, bis der Spielserver aus Etappe 2 sie
füllt.

**Etappe 2 – Spielwelt**

- [ ] Spielserver (WebSocket) auf dem VPS
- [ ] Browser-Client: Raum, Avatar, Laufen, Chat
- [ ] Eigene Räume, Möbel, Währung

Design und Umsetzungsplan liegen unter [`docs/superpowers/`](docs/superpowers/).

## Aufbau

| Teil        | Läuft auf       | Technik                               |
|-------------|-----------------|---------------------------------------|
| Website     | Webspace        | PHP 8.3, Laravel 13, Blade, MariaDB   |
| Spielserver | VPS (Etappe 2)  | Node.js, TypeScript, WebSocket        |
| Spiel-Client| Browser (Et. 2) | TypeScript, PixiJS                    |

Die Website braucht keinen Build-Schritt: CSS und Grafiken liegen fertig unter
`public/`. Auf dem Webspace wird kein Node benötigt.

## Lokale Entwicklung

Voraussetzungen: PHP 8.3 oder neuer mit den üblichen Laravel-Erweiterungen und
Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Für einen schnellen Start ohne Datenbankserver in `.env` SQLite eintragen:

```dotenv
DB_CONNECTION=sqlite
```

Dann:

```bash
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Die Seite ist danach unter <http://localhost:8000> erreichbar. Mit
`php artisan migrate --seed` entsteht zusätzlich ein Test-Admin (`Admin` /
`password`). Diesen Befehl nie auf dem echten Server ausführen. E-Mails (zum
Beispiel der Link für „Passwort vergessen“) landen in der Entwicklung in
`storage/logs/laravel.log`, solange `MAIL_MAILER=log` gesetzt ist.

### Tests

```bash
php artisan test
```

Die Tests laufen gegen eine SQLite-Datenbank im Arbeitsspeicher und brauchen
keine weitere Einrichtung.

## Einstellungen (`.env`)

| Variable             | Bedeutung                                                    |
|----------------------|--------------------------------------------------------------|
| `APP_URL`            | Adresse der Seite, in Produktion `https://zibbi.biz`         |
| `APP_ENV`            | `production` auf dem Server, `local` in der Entwicklung      |
| `APP_DEBUG`          | Auf dem Server immer `false`                                 |
| `DB_*`               | Zugangsdaten der MariaDB-Datenbank                           |
| `MAIL_*`             | SMTP-Zugang für E-Mails (Passwort vergessen)                 |
| `GAME_SERVER_SECRET` | Gemeinsames Geheimnis zwischen Website und Spielserver       |

Die `.env` enthält Passwörter und gehört nie ins Repository.

## Deployment auf dem Webspace

Diese Schritte gelten für einen Webspace mit PHP 8.3, MariaDB und
SSH-Zugang. Wo genau die Einstellungen im Kundenmenü des Hosters liegen, steht
in dessen Dokumentation.

1. Dateien hochladen, per `git clone` oder Upload. Das Projekt liegt
   **außerhalb** des öffentlichen Ordners.
2. Den Document-Root der Domain auf den Ordner `public/` des Projekts
   stellen. Nur dieser Ordner darf aus dem Internet erreichbar sein.
3. Datenbank und Datenbank-Nutzer anlegen.
4. E-Mail-Postfach anlegen, zum Beispiel `noreply@zibbi.biz`, und die
   SMTP-Daten notieren.
5. `.env` aus `.env.example` erstellen und ausfüllen: `APP_ENV=production`,
   `APP_DEBUG=false`, `DB_*`, `MAIL_MAILER=smtp` mit den `MAIL_*`-Daten und ein
   langes zufälliges `GAME_SERVER_SECRET`.
6. Auf dem Server ausführen:

   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

7. Die Ordner `storage/` und `bootstrap/cache/` müssen für PHP beschreibbar
   sein.
8. HTTPS für die Domain aktivieren.

### Aktualisieren

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

### Ersten Admin ernennen

Zuerst ganz normal auf der Seite registrieren, dann auf dem Server:

```bash
php artisan zibbi:make-admin DeinNutzername
```

Der Admin-Bereich liegt unter `/admin`. Weitere Admins und Moderatoren lassen
sich dort vergeben.

## Schnittstelle für den Spielserver

Klickt ein eingeloggter Nutzer auf „Spielen“, erzeugt die Website ein
Login-Ticket: 40 zufällige Zeichen, einmal verwendbar, 60 Sekunden gültig. Der
Browser-Client schickt das Ticket an den Spielserver, und der löst es bei der
Website ein:

```http
POST /api/game/tickets/redeem
X-Game-Secret: <GAME_SERVER_SECRET>
Content-Type: application/json

{"ticket": "…"}
```

Antwort bei gültigem Ticket:

```json
{
  "id": 1,
  "username": "Beispiel",
  "rank": "member",
  "motto": "Hallo Zibbi",
  "avatar_color": "#4fc3f7"
}
```

| Status | Bedeutung                                                   |
|--------|-------------------------------------------------------------|
| `200`  | Ticket gültig, Nutzerdaten in der Antwort                   |
| `403`  | `X-Game-Secret` fehlt oder ist falsch                       |
| `404`  | Ticket unbekannt, abgelaufen, schon benutzt oder Nutzer gesperrt |

## Regeln

- Nutzername: 3–20 Zeichen aus Buchstaben, Ziffern, `-` und `_`. Groß- und
  Kleinschreibung zählt nicht als Unterschied.
- Passwort: mindestens 8 Zeichen.
- Ränge: Mitglied, Moderator, Admin. Nur Admins sehen den Admin-Bereich.
- Gesperrte Nutzer können sich nicht anmelden.

## Schrift

Die Pixel-Schrift „Jersey 10“ liegt unter `public/fonts/` und steht unter der
SIL Open Font License 1.1 (siehe `public/fonts/LICENSE-Jersey10.txt`).

## Rechtliches

Vor dem öffentlichen Start braucht die Seite ein Impressum und eine
Datenschutzerklärung. Beides ist noch nicht enthalten.
