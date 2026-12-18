# Lamma (لَمّة) — Modular Community Events Platform

Lamma lets local communities in Syria (reading clubs, developer communities, volunteer teams, photography clubs…) host events: meetups, workshops, discussion sessions and volunteer campaigns. Members RSVP, join a waitlist when an event is full, and check in on the day with a personal code.

The project is built as **independent Laravel modules** (`/Modules`) with a **Blade-only** interface made of reusable components, slots and custom directives. There is no Livewire, Vue or React.

The full analysis is in [`ANALYSIS.md`](ANALYSIS.md).

## Features

- Five modules: Core, Communities, Events, Registrations and Notifications. Each module has its own routes, controllers, models, migrations, views, requests, policies, events, commands and tests.
- Modules talk to each other only through **contracts bound in the service container** (`EventCatalog`, `CommunityDirectory`) or **events**.
- The **Notifications module can be switched off** from `.env`, and the rest of the platform keeps working (covered by a test).
- Upcoming events with filters (city, category, type, date) and pagination.
- RSVP inside `DB::transaction` + `lockForUpdate`, an ordered waitlist, automatic promotion on cancellation, a 3-hour cancellation window, members-only events and check-in codes.
- Organizer dashboard: create and edit events with a cover upload, publish, cancel, registrants list and check-in.
- Mobile API v1 (Sanctum) using the same services as the web pages.
- Queued notifications (Redis + Horizon), scheduled reminders and absence recording.
- Redis cache with tags, flushed automatically by observers.
- Polymorphic comments, media and audit logs.
- Security: CSRF, XSS-safe views, rate limiting, safe uploads, no mass assignment, security headers and CSP.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.3+ | Backend language |
| Laravel 13 | Application framework |
| Blade components / slots / directives | Presentation layer |
| MySQL | Relational database |
| Laravel Sanctum | API token authentication |
| Redis / Predis | Cache (tags), queues, sessions |
| Laravel Horizon | Redis queue monitoring |
| PHPUnit + PCOV/Xdebug | Tests and coverage |

## Requirements

- PHP 8.3 or later with `pdo_mysql`, `gd` (fake images in tests), `fileinfo`, `mbstring`
- Composer
- MySQL 8
- Redis server
- PCOV or Xdebug (for the coverage report only)

## Installation

```bash
git clone https://github.com/<your-github-username>/Asma_Fakhouri_10.git
cd Asma_Fakhouri_10

composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `lamma` (or change `DB_DATABASE` in `.env`), then:

```bash
php artisan migrate --seed
php artisan storage:link        # serves cover images from storage/app/public
php artisan serve
```

Open http://127.0.0.1:8000.

Demo accounts (password: `password`):

| Email | Role |
|---|---|
| `organizer@lamma.test` | Organizer of "مجتمع مبرمجي دمشق" and "نادي القراءة" |
| `member@lamma.test` | Member of "مجتمع مبرمجي دمشق" |

> Do not commit the real `.env` file.

## Queue, Redis and Horizon

`.env.example` already uses Redis for everything:

```env
CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
REDIS_CLIENT=predis
```

Redis must be running before you start the app:

```bash
redis-server                 # or: sudo service redis-server start
php artisan horizon          # processes the "notifications" and "default" queues
```

The dashboard is at http://127.0.0.1:8000/horizon. In the local environment it is open. In other environments it is limited to the emails in `HORIZON_ALLOWED_EMAILS`.

Without Horizon you can run a plain worker:

```bash
php artisan queue:work redis --queue=notifications,default
```

## Scheduled Commands

| Command | Module | Schedule | What it does |
|---|---|---|---|
| `registrations:remind` | Registrations | hourly, `withoutOverlapping()` | Fires a reminder for confirmed registrations of events starting within 24h. Each registration is reminded once (`reminded_at`) |
| `events:finalize` | Events | every 15 minutes, `withoutOverlapping()` | Marks finished events as `ended` and fires `EventEnded`. Registrations then marks no-shows as `absent` |

Each module registers its own schedule in its service provider. Nothing is added to `routes/console.php`.

```bash
php artisan schedule:list    # see both commands
php artisan schedule:work    # run the scheduler locally
```

In production, add one cron entry:

```cron
* * * * * cd /path/to/lamma && php artisan schedule:run >> /dev/null 2>&1
```

## Modules

```text
Modules/
├── Core/           shared kernel: contracts, layouts, shared components, directives, auth, comments/media/audit logs
├── Communities/    communities + memberships (implements CommunityDirectory)
├── Events/         events, categories, listing, organizer events (implements EventCatalog)
├── Registrations/  RSVP, waitlist, cancellation, check-in, reminders, absences
└── Notifications/  queued mail + database notifications (leaf module)
```

Every module has the same layout:

```text
Modules/Events/
├── module.json                 name, provider, priority, requires
├── Providers/                  EventsServiceProvider (routes, views, migrations, policies, observers, commands, schedule)
├── Routes/web.php · api.php
├── Http/Controllers · Requests · Resources
├── Models/ (+ Scopes/)
├── Enums/ · Events/ · Observers/ · Policies/ · Services/ · Console/
├── View/Components/ · View/Composers/
├── Database/Migrations · Factories · Seeders
├── Resources/views/            views under the "events::" namespace
└── Tests/Unit · Tests/Feature
```

### Two provider classes, two different jobs

| Class | Job |
|---|---|
| `App\Providers\ModuleServiceProvider` | **Loader.** Reads `Modules/*/module.json` and `config/modules.php` and decides which module providers get registered |
| `Modules\Core\Support\BaseModuleServiceProvider` | **Abstract base class.** Every module provider extends it to load its own routes, views, components, migrations, commands and schedule |

### Enabling or disabling a module

`App\Providers\ModuleServiceProvider` discovers every `Modules/*/module.json` and registers the provider of each **enabled** module (`config/modules.php`). This is the only place in `app/` that knows modules exist.

```env
MODULE_NOTIFICATIONS_ENABLED=false
```

```bash
php artisan config:clear
```

With Notifications off, its listeners, routes (`/notifications`), views, migration and navigation link are gone. Registering for events, cancelling and reminders keep working, because no module calls Notifications. They only fire events, and nobody is listening. `NotificationsModuleDisabledTest` proves this.

Only modules that no other module requires can be switched off. If a required module is disabled, the app stops at boot with a clear message, for example `Module [Registrations] requires module [Events]`.

### Contracts (where they are bound)

| Contract (`Modules/Core/Contracts`) | Implementation | Bound in |
|---|---|---|
| `EventCatalog` | `Modules\Events\Services\EloquentEventCatalog` | `EventsServiceProvider::register()` |
| `CommunityDirectory` | `Modules\Communities\Services\EloquentCommunityDirectory` | `CommunitiesServiceProvider::register()` |

To replace an implementation, change that one `bind()` line. The tests already swap `EventCatalog` for `FakeEventCatalog` (`Modules/Registrations/Tests/Fakes`).

## Blade Components and Custom Directives

### Layouts

| Component | Slots | Example |
|---|---|---|
| `<x-layouts.app>` | default `$slot`, `title` (required), `actions`, `sidebar` | `<x-layouts.app><x-slot:title>الفعاليات</x-slot:title> … </x-layouts.app>` |
| `<x-layouts.organizer>` | default `$slot`, `title`, `actions`, `community` | `<x-layouts.organizer><x-slot:title>مجتمعاتي</x-slot:title> … </x-layouts.organizer>` |

### Components

| Component | Type | Props | Slots | Usage |
|---|---|---|---|---|
| `<x-events::card>` | Class (`Modules\Events\View\Components\Card`) | `event`, `community` | default | `<x-events::card :event="$event" :community="$communities[$event->community_id] ?? null" />` |
| `<x-status-badge>` | Class (`Modules\Core\View\Components\StatusBadge`) | `status` (any `HasBadge` enum) | — | `<x-status-badge :status="$event->status" />` |
| `<x-extension-slot>` | Class (`Modules\Core\View\Components\ExtensionSlot`) | `name`, `context` | — | `<x-extension-slot name="event.show.sidebar" :context="['eventId' => $event->id]" />` |
| `<x-alert>` | Anonymous | `type` | default | `<x-alert type="success">تم الحفظ</x-alert>` |
| `<x-button>` | Anonymous | `variant`, `href`, `type` | default | `<x-button variant="danger" type="submit">حذف</x-button>` |
| `<x-form.input>` | Anonymous | `name`, `label`, `type`, `value`, `hint` | — | `<x-form.input name="title" label="العنوان" required />` |
| `<x-form.select>` | Anonymous | `name`, `label`, `options`, `value`, `placeholder` | — | `<x-form.select name="type" label="النوع" :options="$types" />` |
| `<x-form.textarea>` | Anonymous | `name`, `label`, `value` | — | `<x-form.textarea name="description" label="الوصف" rows="6" />` |
| `<x-confirm>` | Anonymous | `action`, `method`, `label`, `confirmLabel`, `variant` | default (question) | `<x-confirm :action="$url" method="DELETE" label="إلغاء">متأكد؟</x-confirm>` |
| `<x-empty-state>` | Anonymous | `icon` | default, `action` | `<x-empty-state icon="📅">لا توجد فعاليات</x-empty-state>` |
| `<x-comments>` | Anonymous | `type`, `id`, `comments` | — | `<x-comments type="event" :id="$event->id" :comments="$event->comments" />` |
| `<x-communities::card>` | Anonymous (module) | `community` | default | `<x-communities::card :community="$community" />` |
| `<x-communities::member-list>` | Anonymous (module) | `members` | — | `<x-communities::member-list :members="$community->members" />` |
| `<x-events::filters>` | Anonymous (module) | `filters`, `cities`, `categories`, `types` | — | `<x-events::filters :filters="$filters" … />` |
| `<x-events::form>` | Anonymous (module) | `action`, `method`, `event`, `categories`, `types`, `submit` | — | used by both create and edit pages |
| `<x-registrations::row>` | Anonymous (module) | `registration`, `event` | — | one row in "تسجيلاتي" |
| `<x-notifications::item>` | Anonymous (module) | `notification` | — | one notification |

All anonymous components use `@props` and `$attributes->merge()` / `$attributes->class()`, so extra classes and attributes pass through.

### Custom Directives

| Directive | Type | Output | Example |
|---|---|---|---|
| `@datetime($date)` | `Blade::directive` | `11/12/2026 18:00` in Asia/Damascus | `@datetime($event->starts_at)` |
| `@datetime($date, 'date')` | `Blade::directive` | `11/12/2026` | `@datetime($event->starts_at, 'date')` |
| `@seats($event)` | `Blade::directive` | `باقي 5 مقاعد` / `ممتلئة` | `@seats($event)` |
| `@organizer($community) … @else … @endorganizer` | `Blade::if` | content for organizers of that community | `@organizer($event->community_id) <a>تعديل</a> @endorganizer` |
| `@member($community) … @endmember` | `Blade::if` | content for members | `@member($community) عضو @endmember` |

All directives are registered in `Modules/Core/Support/BladeDirectives.php`.

## Security

| Area | Implementation |
|---|---|
| CSRF | `@csrf` in every form. The test `CsrfProtectionTest` gets **419** without a token |
| XSS | `{{ }}` only. No `{!! !!}` anywhere (enforced by `ProjectRulesTest`). Descriptions keep line breaks with CSS `white-space: pre-line` |
| Authorization | Policies + the `organize-community` gate. A member gets **403** on the organizer dashboard |
| Rate limiting | `login` 5/min, `register` 3/min, `rsvp` 10/min, `organizer-actions` 30/min, `comments` 10/min |
| Cover upload | Real image only (`image`, `mimes`, `dimensions`), 2 MB max, random file name (`hashName()`), dedicated `covers` disk defined in `config/filesystems.php` |
| Mass assignment | Explicit `$fillable`. `Registration` has none: every column is set by the service |
| Headers | `SecurityHeaders` middleware on web **and** api: `nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy`, CSP on pages, `no-store` on the API |

**Why the API does not need CSRF tokens:** the mobile API authenticates with a Sanctum **bearer token** sent in the `Authorization` header, not with cookies. CSRF works by making a browser send cookies automatically to another site. A malicious page cannot make the browser add the bearer header.

### Permissions

| Operation | Guest | Member | Organizer (this community) | Organizer (other community) |
|---|---|---|---|---|
| Browse events / communities | ✅ | ✅ | ✅ | ✅ |
| RSVP public event | login | ✅ | ✅ | ✅ |
| RSVP members-only event | ❌ | ✅ | ✅ | ❌ |
| Cancel own RSVP (≥ 3h before) | — | ✅ | ✅ | ✅ |
| Organizer dashboard / edit event | ❌ | ❌ 403 | ✅ | ❌ 403 |
| Registrants list / check-in | ❌ | ❌ 403 | ✅ | ❌ 403 |

## API Authentication

```http
POST /api/v1/login
Accept: application/json

{ "email": "member@lamma.test", "password": "password", "device_name": "android" }
```

Send the returned token on the protected endpoints:

```http
Authorization: Bearer <token>
```

| Method | Endpoint | Auth | Module |
|---|---|---|---|
| POST | `/api/v1/register` | — | Core |
| POST | `/api/v1/login` | — | Core |
| POST | `/api/v1/logout` | token | Core |
| GET | `/api/v1/events?city=&category=&type=&date=&page=` | — | Events |
| GET | `/api/v1/events/{slug}` | — | Events |
| POST | `/api/v1/events/{id}/registrations` | token | Registrations |
| DELETE | `/api/v1/registrations/{id}` | token | Registrations |
| GET | `/api/v1/me/registrations` | token | Registrations |

The Communities module has web pages only. The task asks the mobile API for events, event details, registration and cancellation, so communities have no API endpoints by design.

Every response has the same shape:

```json
{ "success": true, "message": "الفعاليات القادمة", "data": [ ... ], "meta": { "current_page": 1, "last_page": 3, "per_page": 9, "total": 25 } }
```

## Testing

Tests live **inside each module** (`Modules/*/Tests/Unit` and `Modules/*/Tests/Feature`), and each test method covers one scenario.

```bash
php artisan test                                 # everything
php artisan test Modules/Registrations/Tests     # one module
php artisan test --testsuite=Unit
php artisan test --coverage --min=75             # needs PCOV or Xdebug
```

| Area | Examples |
|---|---|
| Unit | Date/seat formatters, view slots, enums, cancellation window, `RegistrationService` with a fake `EventCatalog` and a mocked `CommunityDirectory`, event catalog contract |
| Feature (pages + API) | 419 without CSRF, 403 member on organizer dashboard, RSVP confirmed / waitlisted / full, promotion on cancel, cancel < 3h refused, members-only, check-in, filters, pagination, cover upload rules, API list / details / register / cancel / 401 / 422, rate limits, cache invalidation, audit log, scheduled commands |
| Components & directives | `$this->blade('@datetime(...)')`, `@seats`, `@organizer` / `@member`, `$this->component(Card::class)`, `$this->component(StatusBadge::class)`, `<x-alert>` attribute merging, `<x-form.input>` errors |
| Module switch | `NotificationsModuleDisabledTest` |

### Latest Test Results

Run on Laravel 13.48, PHP 8.3, PHPUnit 12.5, with PCOV:

| Metric | Result |
|---|---|
| Tests | **123 passed**, 0 failed |
| Assertions | 316 |
| Overall line coverage | **91.8%** (1046 / 1139 lines) |
| Service layer (`Modules/*/Services`) | **89.0%** (314 / 353 lines), target ≥ 75% |

| Service | Line coverage |
|---|---|
| `RegistrationService` | 99.2% |
| `EventListingService` | 100% |
| `EloquentCommunityDirectory` | 100% |
| `AuthService` | 100% |
| `EloquentEventCatalog` | 95.0% |
| `RegistrationQueryService` | 89.2% |
| `EventService` | 78.4% |
| `MediaService` | 68.8% |
| `CommunityService` | 59.5% |

![Coverage report](docs/screenshots/coverage.png)

To reproduce the coverage report:

```bash
# Xdebug
php artisan test --coverage --min=75

# PCOV: point it at the whole project, otherwise it only watches app/
php -d pcov.enabled=1 -d pcov.directory=. vendor/bin/phpunit --coverage-html coverage-report
```

## Screenshots

| Upcoming events with filters | Event details + RSVP panel |
|---|---|
| ![](docs/screenshots/events-index.png) | ![](docs/screenshots/event-show.png) |
| **Community page (events added by the Events module)** | **My registrations** |
| ![](docs/screenshots/community.png) | ![](docs/screenshots/my-registrations.png) |
| **Organizer: create event (shared form + cover upload)** | **Organizer: registrants and check-in** |
| ![](docs/screenshots/organizer-create.png) | ![](docs/screenshots/organizer-checkin.png) |
| **Organizer: events table** | **Organizer: my communities** |
| ![](docs/screenshots/organizer-events.png) | ![](docs/screenshots/organizer-home.png) |
| **Notifications** | **403 for a member on the organizer dashboard** |
| ![](docs/screenshots/notifications.png) | ![](docs/screenshots/member-forbidden.png) |

## Postman Collection

`postman/Lamma_API.postman_collection.json` is grouped by module: **Core (Auth)**, **Events** and **Registrations**.

1. Import it into Postman.
2. Check the `base_url` variable (`http://127.0.0.1:8000/api/v1`).
3. Run **Core (Auth) → Login (member)**. The token is saved automatically.
4. Run **Events → Upcoming events**. The first event's id and slug are saved.
5. Run the **Registrations** requests.

## Project Structure

```text
app/
├── Http/Controllers/Controller.php
├── Models/User.php                      shared identity only
└── Providers/
    ├── AppServiceProvider.php           preventLazyLoading
    ├── ModuleServiceProvider.php        discovers and loads enabled modules
    └── HorizonServiceProvider.php
config/modules.php                       enabled modules
Modules/                                 all business code (see "Modules")
lang/ar/                                 Arabic validation / auth messages
public/css/app.css                       plain CSS, no build step
postman/                                 API collection
ANALYSIS.md                              system analysis
```

## Documentation

- [`ANALYSIS.md`](ANALYSIS.md): legacy problems, module boundaries, dependency map, contracts vs events, security, permissions matrix, ERD, business rules, status lifecycles, Blade layer, testing plan.
- This README: setup, Redis/Horizon/scheduler, modules, components and directives, API, tests, Postman.

## Important Notes

- Dates are stored in UTC and always shown in **Asia/Damascus** through `@datetime`. Organizer forms are typed in Damascus time and converted to UTC in `EventService`.
- `Model::preventLazyLoading()` is on outside production, so any N+1 query fails loudly during development.
- Cache tags need a store that supports tags (Redis in development, `array` in tests). The `database` and `file` stores do not support tags.
