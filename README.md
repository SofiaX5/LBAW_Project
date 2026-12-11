# GatherGo

> An event-management web app where people create, discover and join events, with polls, comments, tickets, real-time notifications and a full admin back office.

<p align="center">
  <img src="docs/media/hero.gif" alt="GatherGo walkthrough: event roulette, AJAX search with filters, event page with polls and comments" width="800">
</p>

## About

GatherGo is a social event platform: anyone can browse public events, while signed-in users host their own events (public or private, open or capacity-limited, free or ticketed), invite friends, vote in polls and discuss in comment threads. Administrators moderate users, events, tags and reports from a dedicated back office.

It was built for **LBAW (Laboratório de Bases de Dados e Aplicações Web)**, a 3rd-year course of the Bachelor in Informatics and Computing Engineering at **FEUP**, during the 2024/25 fall semester (Sept–Dec 2024), by a team of four (group lbaw24024). The project followed the course's full process: requirements (ER), database design (EBD), architecture & vertical prototype (EAP) and the final product (PA).

## Features

**Visitors**
- Home page with an animated **event roulette** that spins to suggest a random upcoming event, plus upcoming and trending events.
- **Full-text search** over events with AJAX filtering by tags, privacy, timing, capacity and date, and sorting by relevance, date, attendees, name or location.
- Register with email or **sign in with Google** (OAuth).

**Authenticated users**
- Join public events, request to join private ones, accept or reject **invitations**.
- **Tickets** for capacity-limited events.
- **Polls** (one answer per user, changeable) and threaded **comments** with replies, likes and image attachments.
- Personal **calendar** with the events you attend or host, plus a "My events" page.
- **Notifications** (invites, requests, "your event starts in one hour" reminders), pushed in real time with Pusher.
- Report events. Verified hosts can report users.
- Profile editing, password recovery by email, account deletion (hosted events can be kept or removed).

**Hosts**
- Create and edit events with multiple images, tags, capacity, privacy and contextual help.
- Manage attendees, handle join requests, create polls.

**Administrators**
- Search, create, edit, delete and **block/unblock users** (blocked users can submit an appeal).
- Manage events and tags.
- Handle reports and verified-host requests.

### Demo accounts (from the seed data)

| Type | Username | Password |
| --- | --- | --- |
| Administrator | `admin1` | `souadmin` |
| Basic user | `jonhy` | `1234` |
| Verified host | `Da Vinci` | `1234` |

Admins and users share the same login form at `/login`.

## Gallery

<table>
  <tr>
    <td><img src="docs/media/screenshots/01-home-roulette.png" alt="Home page with event roulette"></td>
    <td><img src="docs/media/screenshots/02-search-filters.png" alt="Search with filters"></td>
    <td><img src="docs/media/screenshots/03-event-details.png" alt="Event details"></td>
  </tr>
  <tr>
    <td align="center">Home &amp; event roulette</td>
    <td align="center">Full-text search with AJAX filters</td>
    <td align="center">Event page</td>
  </tr>
  <tr>
    <td><img src="docs/media/screenshots/04-polls-comments.png" alt="Polls and comments"></td>
    <td><img src="docs/media/screenshots/06-create-event.png" alt="Create event form"></td>
    <td><img src="docs/media/screenshots/07-profile-calendar.png" alt="Profile with calendar"></td>
  </tr>
  <tr>
    <td align="center">Polls &amp; threaded comments</td>
    <td align="center">Create event</td>
    <td align="center">Profile &amp; calendar</td>
  </tr>
  <tr>
    <td><img src="docs/media/screenshots/05-notifications.png" alt="Notifications and invites"></td>
    <td><img src="docs/media/screenshots/08-admin-users.png" alt="Admin user management"></td>
    <td><img src="docs/media/screenshots/09-admin-reports.png" alt="Admin reports"></td>
  </tr>
  <tr>
    <td align="center">Notifications &amp; invites</td>
    <td align="center">Admin: users</td>
    <td align="center">Admin: reports</td>
  </tr>
</table>

A short MP4 version of the walkthrough is in [`docs/media/clips/walkthrough.mp4`](docs/media/clips/walkthrough.mp4).

> The screenshots come from a local run of the seed database. Images that users uploaded to the original course server were never committed, so the demo events were given Creative Commons stock photos from Wikimedia Commons for the captures (see [`docs/media/CREDITS.md`](docs/media/CREDITS.md)). Profiles show the app's default avatar.

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.3, **Laravel 10** (MVC, Eloquent, policies, middleware, task scheduler) |
| Database | **PostgreSQL 16** |
| Frontend | Blade templates, CSS, vanilla JavaScript (AJAX via `fetch`) |
| Real-time | Pusher (Laravel broadcasting + `pusher-js`) |
| Integrations | Google OAuth (Laravel Socialite), SMTP mail (password recovery) |
| Deployment | Docker image (Ubuntu + nginx + php-fpm + cron), published to FEUP's GitLab registry |

### Technical highlights

- **Database-level business rules.** PL/pgSQL triggers enforce event capacity for both attendees and active tickets, stop a host from joining their own event as an attendee, allow one like per comment and one answer per poll (re-answering swaps the option).
- **Weighted full-text search.** A trigger keeps a `tsvector` column up to date (name > description > location, weights A/B/C). A **GIN index** backs it, and admin search ranks results with `ts_rank`.
- **Performance indexes.** A B-tree index on event dates with `CLUSTER`, plus hash indexes on the foreign keys queried most often (comments, attendees, notifications per user).
- **Large realistic dataset.** The seed script loads about **10,900 users**, 100 events, about 92,000 attendances, comments, polls and reports, so pagination and search could be tested at scale.
- **Authorization with Laravel policies** for events, comments, polls, invites and users, plus admin, user and blocked-user middleware.
- **Scheduled notifications.** A Laravel scheduler job (cron in the container) runs every minute and notifies attendees one hour before their event starts, broadcast live through Pusher.
- **REST-style AJAX endpoints**, documented in an OpenAPI 3 spec ([`docs/reports/a7_openapi.yaml`](docs/reports/a7_openapi.yaml)).

## Architecture

```
app/
├── Http/Controllers/        # Event, User, Comment, Poll, Option, Invite, Request, Ticket,
│   ├── Admin/               #   Notification, Google (OAuth), Mail, Static…
│   └── Auth/                # Admin back office (users, events, tags, reports) · login/register
├── Models/                  # Eloquent models: User, Admin, Event, Comment, Poll, Option, Ticket…
├── Policies/                # Authorization rules per resource
├── Traits/                  # Shared logic (EventTrait, UserTrait, ImageTrait, AdminTrait)
├── Events/EventNotif.php    # Broadcast event for real-time notifications
└── Console/Kernel.php       # Scheduler: one-hour event reminders
database/gather_go.sql       # Schema + triggers + indexes + population (loaded by the seeder)
resources/views/             # Blade layouts, pages and partials
public/{css,js}/             # Stylesheets and page scripts (search, roulette, calendar, polls…)
docs/reports/                # Course deliverables (ER, EBD, EAP, PA) and OpenAPI spec
```

<table>
  <tr>
    <td width="70%"><img src="docs/media/diagrams/uml-conceptual-model.png" alt="UML conceptual data model"></td>
    <td width="30%"><img src="docs/media/diagrams/actors.png" alt="Actors"></td>
  </tr>
  <tr>
    <td align="center">Conceptual data model (UML)</td>
    <td align="center">Actors</td>
  </tr>
</table>

## Build & run

The original image (`gitlab.up.pt:5050/lbaw/lbaw2425/lbaw24024`) lives on FEUP's private registry and is probably no longer available, so run the app from source.

**Requirements:** PHP 8.3 with the `pgsql`, `mbstring`, `xml`, `curl` and `zip` extensions, Composer, and Docker (for PostgreSQL).

```bash
# 1. Start PostgreSQL (and pgAdmin on http://localhost:4321)
docker compose up -d

# 2. Configure the app
cp .env.example .env
composer install
php artisan key:generate

# 3. Create the schema and load the demo data (large script: takes several minutes)
php artisan db:seed

# 4. Run
php artisan serve --port=8001     # http://localhost:8001
```

Notes:
- Pusher, Google sign-in and email need your own keys in `.env`. Without them, the rest of the app works normally.
- The seed data is dated around December 2024, so "Upcoming events" and the roulette start out empty. To move the demo forward in time:
  ```sql
  UPDATE lbaw2424.event SET date_time = date_time + (now() - timestamp '2024-12-20');
  ```
- `Dockerfile` and `upload_image.sh` build the production image that the course used (they expect a `.env.production` and a prior `composer install`).

## Team & credits

Group **lbaw24024**, LBAW 2024/25 @ FEUP:

- **Alexandre Costa**: back end and database: admin back office (users, tags, reports, block/unblock and appeals), Google sign-in, tickets for limited events, AJAX search & filters, the 10k-user population script, roulette integration and controller refactoring
- **Sofia Gonçalves**
- **Max Ribeiro**
- **Mateus Lima**

## Links

- 📄 Course deliverables: [Wiki home](docs/reports/Home.pdf) · [ER: Requirements](docs/reports/ER_Requirements.pdf) · [EBD: Database](docs/reports/EBD_Database.pdf) · [EAP: Architecture & prototype](docs/reports/EAP_ArchitecturePrototype.pdf) · [PA: Product](docs/reports/PA_Product.pdf)
- 🔌 API spec: [OpenAPI 3](docs/reports/a7_openapi.yaml)
- 🎬 Walkthrough clip: [`docs/media/clips/walkthrough.mp4`](docs/media/clips/walkthrough.mp4)
