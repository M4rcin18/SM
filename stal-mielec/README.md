# ⚽ Stal Mielec Archive

A production-ready Laravel 11 web application serving as the historical archive and knowledge base for **Stal Mielec** — one of Poland's most storied football clubs, founded in 1939 and two-time Polish champions.

---

## 📋 Table of Contents

- [Tech Stack](#tech-stack)
- [Features](#features)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Installation](#installation)
- [Seeding Example Data](#seeding-example-data)
- [Routes](#routes)
- [REST API](#rest-api)
- [Admin Panel](#admin-panel)
- [Architecture](#architecture)
- [Services](#services)
- [Artisan Commands](#artisan-commands)

---

## 🛠 Tech Stack

| Layer        | Technology                          |
|--------------|-------------------------------------|
| Backend      | Laravel 11 (LTS)                    |
| Database     | PostgreSQL 15+                      |
| Frontend     | Blade templates + Tailwind CSS 3    |
| Fonts        | Barlow Condensed (display) + Barlow |
| Build        | Vite 5                              |
| Architecture | MVC + Service Layer                 |
| API          | RESTful JSON endpoints              |

---

## ✨ Features

### Public Portal
- **Home page** with recent/upcoming matches, top scorers, club facts
- **Match detail page** — full timeline, lineups, goals, cards, substitutions, match report, video embed
- **Season page** — auto-generated league table with form, rounds list with results
- **Player profile** — personal info, career statistics broken down by season, transfer history
- **Coach profile** — career periods, win/draw/loss record, win percentage
- **Competitions browser** — all competitions with seasons
- **Filtering & search** across all major entities

### Admin Panel (`/admin`)
- Role-based access (`admin`, `editor`)
- Create/edit/delete matches with full score, metadata and status management
- Add match events (goals, cards, substitutions, assists, VAR, penalties) via relational dropdowns
- Add/remove players from match lineup
- Manage players, coaches, clubs, seasons, competitions
- Add transfer records to player profiles
- Auto league-table regeneration on match save

### Statistics Engine
- **Player statistics** — matches, starts, substitute appearances, minutes, goals, assists, yellow/red cards, clean sheets, goals-per-match ratio — filterable by season or competition
- **League table** — auto-generated from match results: W/D/L, GD, points, form (last 5), point deductions support
- **Coach statistics** — matches coached, wins, draws, losses, win percentage per coaching period
- **Head-to-head** — all-time H2H record between any two clubs via API

### REST API (`/api/v1/`)
- Paginated endpoints for matches, players, seasons, clubs, coaches, competitions
- Player stats endpoint with seasonal breakdown
- Season table endpoint (force regenerate)
- H2H endpoint

---

## 📁 Project Structure

```
stal-mielec/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin CRUD controllers
│   │   │   ├── Api/            # REST API controllers
│   │   │   ├── HomeController.php
│   │   │   ├── MatchController.php
│   │   │   ├── PlayerController.php
│   │   │   ├── SeasonController.php
│   │   │   ├── CoachController.php
│   │   │   └── CompetitionController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── Club.php
│   │   ├── Player.php
│   │   ├── PlayerTransfer.php
│   │   ├── Coach.php
│   │   ├── CoachPeriod.php
│   │   ├── Competition.php
│   │   ├── Season.php
│   │   ├── Round.php
│   │   ├── FootballMatch.php
│   │   ├── MatchPlayer.php
│   │   ├── MatchEvent.php
│   │   ├── LeagueTableEntry.php
│   │   └── User.php
│   ├── Services/
│   │   ├── PlayerStatisticsService.php
│   │   ├── LeagueTableService.php
│   │   ├── CoachStatisticsService.php
│   │   └── HeadToHeadService.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/             # 8 migration files
│   └── seeders/                # 9 seeders with real data
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php   # Main dark editorial layout
│   │   │   └── admin.blade.php # Admin sidebar layout
│   │   ├── auth/login.blade.php
│   │   ├── home.blade.php
│   │   ├── matches/            # index + show
│   │   ├── players/            # index + show
│   │   ├── seasons/            # index + show
│   │   ├── coaches/            # index + show
│   │   ├── competitions/       # index + show
│   │   └── admin/
│   │       ├── matches/        # index, create, edit, show
│   │       └── players/        # index, create, edit
│   ├── css/app.css
│   └── js/app.js
├── routes/
│   ├── web.php                 # Public + Admin routes
│   ├── api.php                 # REST API v1
│   ├── auth.php                # Login/logout
│   └── console.php             # Artisan commands + scheduler
├── bootstrap/app.php
├── composer.json
├── package.json
├── tailwind.config.js
├── vite.config.js
└── .env.example
```

---

## 🗄 Database Schema

```
clubs ─────────────────────────────────────────────────────────────────────
  id, name, slug, short_name, city, stadium, stadium_address,
  founded_year, logo_path, primary_color, secondary_color,
  description, is_main_club

players ───────────────────────────────────────────────────────────────────
  id, full_name, slug, birth_date, birth_place, nationality,
  nationality_code, height, position (GK/DEF/MID/FWD),
  shirt_number, status_in_club, photo_path, biography,
  is_stal_mielec_legend, deleted_at

player_transfers ──────────────────────────────────────────────────────────
  id, player_id → players, from_club_id → clubs, to_club_id → clubs,
  transfer_fee, transfer_type, transfer_date, source, notes

coaches ───────────────────────────────────────────────────────────────────
  id, full_name, slug, birth_date, birth_place, nationality,
  nationality_code, photo_path, biography, deleted_at

coach_periods ─────────────────────────────────────────────────────────────
  id, coach_id → coaches, club_id → clubs,
  start_date, end_date, role, notes

competitions ──────────────────────────────────────────────────────────────
  id, name, slug, short_name, country, type, level, logo_path, description

seasons ───────────────────────────────────────────────────────────────────
  id, competition_id → competitions,
  season_name, start_year, end_year, notes

rounds ────────────────────────────────────────────────────────────────────
  id, season_id → seasons, round_number, round_name, round_date

matches ───────────────────────────────────────────────────────────────────
  id, season_id → seasons, round_id → rounds,
  home_club_id → clubs, away_club_id → clubs,
  match_datetime, stadium, attendance, weather, tv_broadcast,
  home_score, away_score, home_score_ht, away_score_ht,
  status, referee, match_report, highlight_video_url

match_players ─────────────────────────────────────────────────────────────
  id, match_id → matches, player_id → players, club_id → clubs,
  is_starting, minutes_played, position, shirt_number, rating

match_events ──────────────────────────────────────────────────────────────
  id, match_id → matches, player_id → players, club_id → clubs,
  event_type, minute, minute_extra, related_player_id → players,
  additional_data (jsonb)

  event_type values:
    goal | own_goal | assist | yellow_card | red_card |
    second_yellow | substitution_in | substitution_out |
    penalty_scored | penalty_missed | var_decision

league_table_entries ──────────────────────────────────────────────────────
  id, season_id → seasons, club_id → clubs,
  position, played, won, drawn, lost,
  goals_for, goals_against, goal_difference, points,
  points_deducted, form

users ─────────────────────────────────────────────────────────────────────
  id, name, email, password, role (admin|editor|viewer)
```

---

## 🚀 Installation

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 20+ & npm
- PostgreSQL 14+

### Steps

```bash
# 1. Clone / extract the project
cd stal-mielec

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Configure environment
cp .env.example .env
php artisan key:generate

# 5. Edit .env — set your database credentials:
#    DB_CONNECTION=pgsql
#    DB_DATABASE=stal_mielec
#    DB_USERNAME=your_user
#    DB_PASSWORD=your_password

# 6. Create the PostgreSQL database
psql -U postgres -c "CREATE DATABASE stal_mielec;"

# 7. Run migrations
php artisan migrate

# 8. Build frontend assets
npm run build

# 9. Start development server
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🌱 Seeding Example Data

```bash
# Seed all data (clubs, competitions, seasons, rounds, players, coaches, matches, events)
php artisan db:seed

# Or seed individual classes:
php artisan db:seed --class=ClubSeeder
php artisan db:seed --class=CompetitionSeeder
php artisan db:seed --class=SeasonSeeder
php artisan db:seed --class=RoundSeeder
php artisan db:seed --class=PlayerSeeder
php artisan db:seed --class=CoachSeeder
php artisan db:seed --class=MatchSeeder
php artisan db:seed --class=MatchEventSeeder
php artisan db:seed --class=UserSeeder
```

After seeding, admin credentials:
- **Email:** `admin@stal-mielec.pl`
- **Password:** `password`

---

## 🔗 Routes

### Public

| Method | URI                        | Description             |
|--------|----------------------------|-------------------------|
| GET    | `/`                        | Home page               |
| GET    | `/matches`                 | Match list (filterable) |
| GET    | `/matches/{id}`            | Match detail page       |
| GET    | `/players`                 | Player list             |
| GET    | `/players/{slug}`          | Player profile          |
| GET    | `/seasons`                 | Season list             |
| GET    | `/seasons/{id}`            | Season + league table   |
| GET    | `/competitions`            | Competitions list       |
| GET    | `/competitions/{slug}`     | Competition seasons     |
| GET    | `/coaches`                 | Coach list              |
| GET    | `/coaches/{slug}`          | Coach profile           |

### Admin (requires auth + admin/editor role)

| Method        | URI                                    | Description                  |
|---------------|----------------------------------------|------------------------------|
| GET           | `/admin/matches`                       | Match management             |
| GET/POST      | `/admin/matches/create`                | Create match                 |
| GET/PUT       | `/admin/matches/{id}/edit`             | Edit match                   |
| GET           | `/admin/matches/{id}`                  | Manage lineup & events       |
| POST          | `/admin/matches/{id}/events`           | Add match event              |
| DELETE        | `/admin/matches/{id}/events/{event}`   | Remove event                 |
| POST          | `/admin/matches/{id}/players`          | Add player to lineup         |
| GET/POST      | `/admin/players`                       | Player CRUD                  |
| POST          | `/admin/players/{id}/transfers`        | Add transfer record          |
| GET/POST      | `/admin/seasons`                       | Season CRUD                  |
| GET/POST      | `/admin/competitions`                  | Competition CRUD             |
| GET/POST      | `/admin/clubs`                         | Club CRUD                    |
| GET/POST      | `/admin/coaches`                       | Coach CRUD                   |

---

## 🔌 REST API

Base URL: `/api/v1/`

| Endpoint                          | Description                          |
|-----------------------------------|--------------------------------------|
| `GET /matches`                    | Paginated matches (filter: season_id, club_id) |
| `GET /matches/{id}`               | Full match detail with events        |
| `GET /players`                    | Paginated players (filter: position, status, search) |
| `GET /players/{slug}`             | Player profile + stats               |
| `GET /players/{slug}/stats`       | Player stats by season/competition   |
| `GET /seasons`                    | Paginated seasons                    |
| `GET /seasons/{id}`               | Season + league table                |
| `GET /seasons/{id}/table`         | Force-regenerate league table        |
| `GET /clubs`                      | All clubs                            |
| `GET /clubs/{slug}`               | Club detail                          |
| `GET /competitions`               | All competitions with season count   |
| `GET /coaches`                    | Paginated coaches with periods       |
| `GET /coaches/{slug}`             | Coach with periods                   |
| `GET /h2h/{clubA}/{clubB}`        | Head-to-head statistics              |

### Example API Responses

```bash
# Get all matches in a season
GET /api/v1/matches?season_id=1

# Get player stats
GET /api/v1/players/grzegorz-tomasiewicz/stats

# Get league table for season 1
GET /api/v1/seasons/1/table

# Head-to-head: Stal Mielec vs Legia Warszawa
GET /api/v1/h2h/stal-mielec/legia-warszawa
```

---

## 🛡 Admin Panel

Access at `/login` with admin credentials.

### Admin Workflow: Adding a Match

1. Navigate to **Admin → Mecze → Nowy mecz**
2. Select season, round, home/away clubs
3. Enter match datetime, stadium, attendance, weather, TV, referee
4. Set score and half-time score
5. Save → redirects to match management page
6. From there: add events (goals, cards, subs), add lineup players
7. League table auto-regenerates on save

### Admin Workflow: Adding a Player

1. Navigate to **Admin → Zawodnicy → Nowy zawodnik**
2. Fill personal data, position, shirt number, status
3. Save → edit page opens
4. Add transfer records from the edit page

---

## 🏗 Architecture

### MVC + Service Layer

```
HTTP Request
    │
    ▼
Controller (thin — validates input, delegates to services, returns views)
    │
    ▼
Service (business logic — statistics calculation, table generation)
    │
    ▼
Model / Eloquent (data access, relationships, scopes)
    │
    ▼
PostgreSQL
```

### Models and Relationships

```
Club ──< HomeMatches (FootballMatch) >── AwayMatches
Club ──< CoachPeriods >── Coach
Club ──< PlayerTransfers (from/to)
Season ──< Round ──< FootballMatch
FootballMatch ──< MatchPlayer >── Player
FootballMatch ──< MatchEvent >── Player
Player ──< PlayerTransfer
Season ──< LeagueTableEntry >── Club
```

---

## ⚙️ Services

### `PlayerStatisticsService`
- `getStats(Player, ?seasonId, ?competitionId): array` — Full stats with Redis/database cache (30 min TTL)
- `getTopScorers(clubId, limit): Collection` — Ranked scorers for a club
- `getStatsBySeason(Player): Collection` — Per-season breakdown with goals, assists, cards
- `invalidateCache(Player): void` — Busts cache after data changes

### `LeagueTableService`
- `generateTable(Season): Collection` — Builds table from match results, sorts by pts/GD/GF, persists to `league_table_entries`
- `getTable(Season): Collection` — Returns cached or freshly generated table

### `CoachStatisticsService`
- `getStats(Coach, clubId): array` — W/D/L record across all coaching periods at a club

### `HeadToHeadService`
- `getStats(Club, Club): array` — All-time H2H record, goals, match list

---

## 🔧 Artisan Commands

```bash
# Regenerate all league tables from match data
php artisan tables:regenerate

# Clear application cache
php artisan cache:clear

# Display routes
php artisan route:list

# Optimize for production
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🎨 Design System

The frontend uses a custom dark editorial aesthetic:

- **Primary font:** Barlow Condensed (display headings, scores, stats) — condensed, athletic, bold
- **Body font:** Barlow — clean, readable
- **Color palette:**
  - Background: `#0D0D0D` / `#161616` / `#1F1F1F`
  - Stal Blue: `#003DA5`
  - Gold accent: `#C9A84C`
  - Text: `#E8E8E8` / `#888` (muted)
- **CSS variables** for full theme consistency
- Responsive grid — mobile-first
- Fade-in animations with `animation-delay` staggering

---

## 📦 Production Deployment

```bash
# Install dependencies (no dev)
composer install --no-dev --optimize-autoloader

# Build assets
npm run build

# Run migrations
php artisan migrate --force

# Seed production data (optional — use fresh data import instead)
php artisan db:seed --class=ClubSeeder
php artisan db:seed --class=CompetitionSeeder

# Optimize
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Set correct permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Restart PHP-FPM / web server
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

### Nginx config snippet

```nginx
server {
    listen 80;
    server_name stal-mielec.pl www.stal-mielec.pl;
    root /var/www/stal-mielec/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 📝 License

Unofficial fan project. Historical data is for archival and educational purposes.

© 2024 Stal Mielec Archive

---

## 🔒 Security

### Implemented Security Measures

| Layer | Measure | Details |
|---|---|---|
| HTTP | Security headers | CSP, X-Frame-Options, HSTS, Referrer-Policy, Permissions-Policy |
| Auth | Rate limiting | Max 5 login attempts per IP+email per 60 seconds |
| Auth | Session hardening | Regenerate on login, encrypt payload, secure cookie |
| Auth | Audit log | Login success/failure logged to `storage/logs/laravel.log` |
| Auth | Password hashing | bcrypt via Laravel `Hash::make()` |
| Authorization | Role-based policies | Admin: full access. Editor: create/update only. Viewer: no admin access |
| API | Sanctum tokens | Write endpoints require `Authorization: Bearer {token}` |
| Input | Validation | All controller inputs validated with strict rules |
| Input | Mass assignment | All models use explicit `$fillable` — no `$guarded = []` |
| Input | SQL injection | Eloquent parameterized queries throughout |
| Upload | File validation | MIME type, extension whitelist, size limit, dimension check |
| Upload | Random filenames | `ImageUploadService` generates 40-char random names |
| Env | Production config | `APP_DEBUG=false`, session encryption, HTTPS-only cookies |
| Env | Secrets | Admin password from `ADMIN_PASSWORD` env var, not hardcoded |

### Role Permissions Matrix

| Action | Admin | Editor | Viewer |
|---|---|---|---|
| View admin panel | ✅ | ✅ | ❌ |
| Create matches / players / seasons | ✅ | ✅ | ❌ |
| Edit matches / players / seasons | ✅ | ✅ | ❌ |
| Delete any resource | ✅ | ❌ | ❌ |
| Access API read endpoints | ✅ | ✅ | ✅ (public) |
| Access API write endpoints | ✅ | ✅ | ❌ |

### Running Security Tests

```bash
# Create test database first
psql -U postgres -c "CREATE DATABASE stal_mielec_test;"

# Run all security tests
php artisan test --testsuite=Security

# Run with verbose output
php artisan test tests/Feature/Security/ --verbose

# Run a specific test class
php artisan test tests/Feature/Security/AuthSecurityTest.php
```

### Production Hardening Checklist

```bash
# 1. Set production environment
APP_ENV=production
APP_DEBUG=false
ADMIN_PASSWORD=<strong-random-password>

# 2. Generate fresh key
php artisan key:generate

# 3. Run migrations
php artisan migrate --force

# 4. Create admin with env password
php artisan db:seed --class=UserSeeder

# 5. Remove default editor account (production seeder skips it automatically)

# 6. Cache everything
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 7. Verify no debug info leaks
curl -I https://your-domain.com | grep -E "X-Frame|X-Content|CSP"

# 8. Set file permissions
find storage bootstrap/cache -type d -exec chmod 775 {} \;
find storage bootstrap/cache -type f -exec chmod 664 {} \;

# 9. Set up log rotation (/etc/logrotate.d/stal-mielec)
# /var/www/stal-mielec/storage/logs/*.log {
#     daily
#     missingok
#     rotate 14
#     compress
#     notifempty
# }
```

### Generating API Tokens (for external integrations)

```bash
# Via artisan tinker
php artisan tinker

# Create token for admin user
$user = App\Models\User::where('email', 'admin@stal-mielec.pl')->first();
$token = $user->createToken('integration-v1')->plainTextToken;
echo $token;
```

```bash
# Use token in API requests
curl -H "Authorization: Bearer {your_token}" \
     https://stal-mielec.pl/api/v1/seasons/1/table/regenerate \
     -X POST
```

