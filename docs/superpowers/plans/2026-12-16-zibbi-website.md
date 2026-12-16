# Zibbi Website (Etappe 1) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Die Zibbi-Website mit Konto, Passwort-vergessen, Profil, News, Rangliste, Admin-Bereich und Login-Ticket für den späteren Spielserver.

**Architecture:** Eine Laravel-Anwendung im Repo-Root, serverseitig gerenderte Blade-Seiten, reines CSS ohne Build-Schritt (Webspace hat kein Node). Ein kleiner API-Endpunkt löst Login-Tickets für den Spielserver ein.

**Tech Stack:** PHP 8.3, Laravel 13, Blade, MariaDB (Produktion), SQLite in-memory (Tests), PHPUnit.

**Spec:** `docs/superpowers/specs/2026-12-16-zibbi-website-design.md`

## Global Constraints

- Keine Grafiken, Namen, Texte oder Looks bestehender Spiele; alle Assets entstehen im Repo (SVG/CSS).
- Oberfläche und Fehlermeldungen auf Deutsch (`APP_LOCALE=de`), URLs deutsch.
- Kein Node/Vite im Deployment: CSS und SVG liegen fertig unter `public/`.
- Nutzername: 3–20 Zeichen, Regex `^[A-Za-z0-9_-]+$`, eindeutig ohne Beachtung der Groß-/Kleinschreibung.
- Passwort: mindestens 8 Zeichen, bestätigt, gehasht.
- Ränge: `member`, `moderator`, `admin`; nur `admin` darf in den Admin-Bereich.
- Login-Ticket: 40 Zeichen zufällig, einmalig, 60 Sekunden gültig, als SHA-256 gespeichert.
- `rank`, `banned_at`, `points`, `online` sind nie per Formular massenzuweisbar.

## Review Focus

1. Nutzername in anderer Schreibweise (`Tobi` vs `tobi`) → Registrierung wird abgelehnt.
2. HTML/Script in Motto, News-Titel oder News-Text → wird als Text angezeigt, nie ausgeführt.
3. Ticket zweimal oder nach 60 s einlösen → 404, kein Nutzer.
4. Nutzer wird gesperrt, während er eingeloggt ist → nächste Anfrage loggt ihn aus.
5. Reset-Link zweimal benutzen oder für unbekannte E-Mail anfordern → zweiter Versuch scheitert; Antwort ist für bekannte und unbekannte E-Mail identisch.

---

### Task 1: Laravel-Grundgerüst

**Files:** Laravel-Skeleton im Repo-Root; `.env.example`; `phpunit.xml`; `lang/de/{auth,passwords,validation,pagination}.php`; `README.md`.

- [ ] `composer create-project laravel/laravel` (v13) in ein Temp-Verzeichnis, Inhalt ins Repo-Root verschieben, `README.md` und `docs/` behalten.
- [ ] Vite/Node-Dateien entfernen (`package.json`, `vite.config.js`, `resources/js`, `resources/css`), Welcome-View entfernen.
- [ ] `.env.example`: `APP_NAME=Zibbi`, `APP_URL=https://zibbi.biz`, `APP_LOCALE=de`, `APP_FALLBACK_LOCALE=de`, `DB_CONNECTION=mariadb`, `MAIL_MAILER=log`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, `GAME_SERVER_SECRET=`.
- [ ] Deutsche Sprachdateien anlegen.
- [ ] Verify: `php artisan test` → grün.
- [ ] Commit.

### Task 2: Nutzer-Modell und Ränge

**Files:** `app/Enums/Rank.php`, `app/Models/User.php`, Migration `users` anpassen, `database/factories/UserFactory.php`, `tests/Unit/UserTest.php`.

**Produces:**
- `enum Rank: string { Member='member'; Moderator='moderator'; Admin='admin'; label(): string }`
- `users`: `username` (unique), `username_lower` (unique), `email` (unique), `password`, `motto` (string 80, default ''), `avatar_color` (string 7, default `#4fc3f7`), `rank` (default `member`), `points` (uint, default 0), `online` (bool, default false), `banned_at` (nullable timestamp), `remember_token`, timestamps.
- `User::isAdmin(): bool`, `User::isBanned(): bool`; `$fillable = ['username','email','password','motto','avatar_color']`; `username_lower` wird beim Speichern automatisch gesetzt.
- Factory-States `admin()`, `banned()`.

- [ ] Tests: `username_lower` wird gesetzt; `isAdmin`/`isBanned`; `rank` wird zu `Rank` gecastet; `User::create([... 'rank'=>'admin'])` ergibt `member`.
- [ ] Implementieren, Tests grün, Commit.

### Task 3: Registrierung, Login, Logout

**Files:** `app/Http/Controllers/Auth/{RegisterController,LoginController}.php`, `app/Http/Middleware/LogoutBanned.php`, `routes/web.php`, Views `auth/register`, `auth/login`, `tests/Feature/Auth/{RegisterTest,LoginTest}.php`.

**Produces (Routen):** `GET|POST /registrieren` (`register`), `GET|POST /login` (`login`), `POST /logout` (`logout`). Nach Login/Registrierung Redirect zu `route('home')` (`/start`, Task 6).

- [ ] Tests Registrierung: gültige Daten legen Nutzer an und loggen ein; Name zu kurz/zu lang/mit Leerzeichen abgelehnt; `tobi` abgelehnt wenn `Tobi` existiert; doppelte E-Mail abgelehnt; Passwort < 8 oder unbestätigt abgelehnt.
- [ ] Tests Login: Login mit Nutzername oder E-Mail; falsches Passwort → Fehler ohne Hinweis, welches Feld falsch war; 6. Fehlversuch pro Name+IP in einer Minute → gedrosselt; gesperrter Nutzer kann sich nicht anmelden und sieht „Dein Konto ist gesperrt.“; eingeloggter Nutzer, der gesperrt wird, ist bei der nächsten Anfrage ausgeloggt (`LogoutBanned` in der `web`-Gruppe).
- [ ] Implementieren, Tests grün, Commit.

### Task 4: Passwort vergessen

**Files:** `app/Http/Controllers/Auth/PasswordResetController.php`, `app/Notifications/ResetPasswordNotification.php`, Views `auth/forgot-password`, `auth/reset-password`, `tests/Feature/Auth/PasswordResetTest.php`.

**Produces (Routen):** `GET /passwort-vergessen` (`password.request`), `POST /passwort-vergessen` (`password.email`, `throttle:5,1`), `GET /passwort-zuruecksetzen/{token}` (`password.reset`), `POST /passwort-zuruecksetzen` (`password.update`). Laravel-Passwort-Broker, Link 60 Minuten gültig.

- [ ] Tests: bekannte E-Mail → `ResetPasswordNotification` versendet; unbekannte E-Mail → keine Mail, aber identischer Redirect und identische Statusmeldung; Reset mit gültigem Token ändert das Passwort und Login mit neuem Passwort klappt; derselbe Token ein zweites Mal → Fehler; falscher Token → Fehler; neues Passwort < 8 → Fehler; Mail-Betreff ist „Zibbi – Passwort zurücksetzen“.
- [ ] Implementieren (deutsche Mail, `User::sendPasswordResetNotification` überschreiben), Tests grün, Commit.

### Task 5: News

**Files:** `app/Models/Article.php`, Migration `articles`, Factory, `app/Http/Controllers/NewsController.php`, Views `news/index`, `news/show`, `tests/Feature/NewsTest.php`.

**Produces:** `articles`: `title` (120), `slug` (unique), `teaser` (200), `body` (text), `user_id`, `published_at` (nullable). `Article::scopePublished()`. Routen `GET /news` (`news.index`, 10 pro Seite), `GET /news/{article:slug}` (`news.show`). Text wird als reiner Text mit Zeilenumbrüchen ausgegeben (`nl2br(e())`).

- [ ] Tests: Liste zeigt nur veröffentlichte Artikel, neueste zuerst; unveröffentlichter Artikel → 404; `<script>` im Titel/Text erscheint escaped.
- [ ] Implementieren, Tests grün, Commit.

### Task 6: Startseite, Mitgliederbereich, Profil, Rangliste

**Files:** `app/Http/Controllers/{LandingController,HomeController,ProfileController,RankingController}.php`, Views `landing`, `home`, `profile/show`, `profile/edit`, `ranking`, `tests/Feature/{LandingTest,ProfileTest,RankingTest}.php`.

**Produces (Routen):** `GET /` (`landing`; Gäste sehen Landing, Eingeloggte → `/start`), `GET /start` (`home`, auth), `GET /profil/{user:username}` (`profile.show`, auth), `GET|PUT /einstellungen` (`profile.edit`/`profile.update`, auth), `GET /rangliste` (`ranking`, auth; Top 50 nach `points` absteigend, gesperrte ausgeschlossen).

- [ ] Tests: Landing zeigt Online-Zahl (`users.online = true`) und die 3 neuesten News; Gast wird von `/start` zu `/login` geleitet; Profil zeigt Name, Motto, Rang; Motto max. 80 Zeichen; `avatar_color` muss `#rrggbb` sein; `PUT /einstellungen` mit `rank=admin` ändert den Rang nicht; `<script>` im Motto erscheint escaped; Rangliste sortiert korrekt und lässt Gesperrte aus.
- [ ] Implementieren, Tests grün, Commit.

### Task 7: Login-Ticket für den Spielserver

**Files:** `app/Models/GameTicket.php`, Migration `game_tickets`, `app/Services/GameTicketService.php`, `app/Http/Controllers/{PlayController,Api/TicketController}.php`, `app/Http/Middleware/VerifyGameServerSecret.php`, `config/zibbi.php`, `routes/api.php`, View `play`, `tests/Feature/GameTicketTest.php`.

**Produces:**
- `GameTicketService::issue(User $user): string` (löscht alte Tickets des Nutzers), `GameTicketService::redeem(string $ticket): ?User`.
- `GET /spielen` (`play`, auth): erzeugt ein Ticket und zeigt die Spielseite (Platzhalter „Die Welt öffnet bald“, Ticket in `data-ticket`).
- `POST /api/game/tickets/redeem` mit Header `X-Game-Secret` = `config('zibbi.game_server_secret')`, Body `{"ticket": "..."}` → `200 {"id","username","rank","motto","avatar_color"}` oder `404`; falsches/leeres Secret → `403`.

- [ ] Tests: Ticket ist 40 Zeichen, in der DB steht nur der Hash; Einlösen liefert den Nutzer; zweites Einlösen → 404; nach 61 s → 404; Ticket eines inzwischen gesperrten Nutzers → 404; fehlendes/falsches Secret → 403; leer konfiguriertes Secret → immer 403.
- [ ] Implementieren, Tests grün, Commit.

### Task 8: Admin-Bereich

**Files:** `app/Http/Middleware/EnsureAdmin.php`, `app/Http/Controllers/Admin/{DashboardController,ArticleController,UserController}.php`, `app/Console/Commands/MakeAdmin.php`, Views `admin/*`, `tests/Feature/Admin/{AccessTest,ArticleAdminTest,UserAdminTest}.php`, `tests/Feature/MakeAdminCommandTest.php`.

**Produces (Routen, Präfix `/admin`, Middleware `auth` + `admin`):** `admin.dashboard`; `admin.news.*` (index, create, store, edit, update, destroy); `admin.users.index` (Suche `?q=` in Name/E-Mail), `PUT /admin/nutzer/{user}/rang` (`admin.users.rank`), `POST /admin/nutzer/{user}/sperren` (`admin.users.ban`), `POST /admin/nutzer/{user}/entsperren` (`admin.users.unban`). Befehl `php artisan zibbi:make-admin {username}`.

- [ ] Tests: Mitglied und Moderator → 403, Gast → Login; News anlegen erzeugt eindeutigen Slug (bei gleichem Titel `-2`), Checkbox „veröffentlichen“ setzt `published_at`; bearbeiten/löschen; Suche findet nach Name; Rang ändern; sperren/entsperren; Admin kann sich nicht selbst sperren oder herabstufen; Befehl macht Nutzer zum Admin und meldet unbekannten Namen mit Exit-Code 1.
- [ ] Implementieren, Tests grün, Commit.

### Task 9: Design

**Files:** `resources/views/layouts/app.blade.php`, `resources/views/components/{avatar,logo,flash}.blade.php`, `public/css/zibbi.css`, `public/favicon.svg`.

- [ ] Eigenes Pixel-Design: Logo und Avatar als eigene SVGs (Avatar färbbar über `avatar_color`), Farbpalette, Pixel-Rahmen per CSS, responsive, sichtbarer Fokus, ausreichender Kontrast.
- [ ] Verify: alle Seiten im Browser (Playwright) auf Desktop- und Handybreite durchklicken, Screenshots prüfen; `php artisan test` grün.
- [ ] Commit.

### Task 10: Deployment-Anleitung

**Files:** `README.md`.

- [ ] README auf Deutsch: lokale Entwicklung, Tests, Deployment auf Hetzner-Webspace (Document-Root auf `public/`, `.env`, `composer install --no-dev`, `php artisan migrate --force`, SMTP-Daten, Admin ernennen), Schnittstelle für den Spielserver.
- [ ] Commit, Push.
