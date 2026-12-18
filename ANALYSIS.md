# Lamma — Community Events Platform — System Analysis

## 1. Project Overview

Lamma (لَمّة) is a modular Laravel platform that lets local communities in Syria (reading clubs, developer communities, volunteer teams, photography clubs…) host events: meetups, workshops, discussion sessions and volunteer campaigns.

The platform is built as **independent Laravel modules** under `Modules/`. Each module owns its routes (web and API), controllers, models, migrations, views, form requests, policies, events, commands and tests. The web interface is built with **Blade components, slots and custom directives** only (no Livewire, Vue or React).

### Main User Roles

Roles are **per community**, not global. The same user can be an organizer in one community and a regular member in another.

- **Organizer**: Creates and edits the community's events, uploads cover images, sees the registrants list and checks attendees in with their check-in code.
- **Member**: Joins communities, registers for events (RSVP), joins the waitlist when an event is full, cancels a registration and comments.
- **Guest**: Browses published events and communities and can create an account.

---

## 2. Problems of the Legacy Structure

| Problem | Effect | How the new structure fixes it |
|---|---|---|
| 60+ controllers in `app/Http/Controllers` and a 900-line `routes/web.php` | Three teams edit the same files, so every merge conflicts | Each module has its own `Routes/web.php`, `Routes/api.php` and controllers. Teams work in different folders |
| All models mixed together | Nobody knows where a feature starts or ends | Models live inside the module that owns their table |
| The communities page called the tickets service directly | Removing "paid tickets" broke an unrelated page and touched 20 files | Modules talk only through **contracts** (bound in the container) or **events**. No module imports another module's service or repository |
| The event card was copied in 14 places | A design change was applied to 11 places and missed 3 | One `<x-events::card>` component |
| Three different date formats, some in UTC | Inconsistent and wrong times | One `@datetime` directive that always renders in `Asia/Damascus` |
| A long, repeated `@if` for "is organizer" | An "Edit event" button showed for a regular member | One `@organizer($community)` conditional directive backed by the same contract the policies use |
| `{!! !!}` used for the event description | Stored XSS stole organizers' sessions | `{{ }}` only. Line breaks are kept with CSS `white-space: pre-line`, not HTML |
| No tests and no way to switch off a feature | The team is afraid to change anything | Tests live inside each module, and the Notifications module can be switched off from `.env` with a test that proves the platform still works |

---

## 3. Module Breakdown and Boundaries

The project uses a **manual module structure equivalent to `nwidart/laravel-modules`**. Every module has a `module.json` and its own service provider. One loader (`App\Providers\ModuleServiceProvider`) reads `config/modules.php` and registers only the enabled modules. This makes "enable or disable a module from settings" a single `.env` value, and nothing else in `app/` needs to know about any module.

| Module | Owns (tables) | Responsibility | Does NOT own |
|---|---|---|---|
| **Core** (shared kernel) | `users`, `audit_logs`, `comments`, `media` | Layouts, shared UI components, custom directives, contracts, base `ApiController`, security headers, auth (login/register/logout, API tokens), polymorphic models | Any business rule about communities, events or registrations |
| **Communities** | `communities`, `community_members` | Communities, memberships and roles, community page, implements `CommunityDirectory` | Events, registrations |
| **Events** | `events`, `categories` | Event CRUD, organizer dashboard (events part), cover upload, upcoming events listing and filters, `events:finalize` command, implements `EventCatalog` | Who registered, waitlist order |
| **Registrations** | `registrations` | RSVP, waitlist and promotion, cancellation window, check-in codes, "My registrations" page, registrants list, `registrations:remind` command | Sending notifications |
| **Notifications** | `notifications` | Listens to business events and sends mail and database notifications on the queue | Anything other modules need in order to work |

### Decisions that may look like gaps

- **Two provider classes with similar names on purpose.** `App\Providers\ModuleServiceProvider` is the *loader*: it reads `module.json` and `config/modules.php` and decides which modules are registered. `Modules\Core\Support\BaseModuleServiceProvider` is the *abstract base class* each module provider extends to load its own routes, views, components, migrations, commands and schedule. One decides *which* modules load, the other defines *how* a module loads.
- **Communities has no `Routes/api.php`.** The mobile API in the task covers events, event details, registration and cancellation only. Communities are served by web pages. When the mobile app needs communities, the module gets its own `Routes/api.php`, and the base provider loads it automatically with no other change.

### Why is this rule in Events and not in Registrations?

- **Seat capacity and the "full" status are Events data.** The event row is the thing being locked, and `capacity`, `seats_taken` and `status` are columns of `events`. Registrations asks the Events module to lock the event and update `seats_taken` through the `EventCatalog` contract.
- **Who registered, in which order, and with which check-in code is Registrations data.** The Events module never reads the `registrations` table. That is why `seats_taken` is kept as a column on `events`: the event card can show the remaining seats without the Events module depending on Registrations (which would create a circular dependency).
- **Check-in** is in Registrations because the check-in code belongs to the registration, even though the button is on the organizer dashboard. The dashboard page is a Registrations view rendered inside the shared organizer layout.

---

## 4. Module Dependency Map

Arrows point from the module that depends to the module it depends on. There are no cycles.

```mermaid
flowchart RL
    Core["Core<br/>contracts · layouts · components · directives · ViewSlots"]
    Communities -- "implements CommunityDirectory" --> Core
    Events -- "implements EventCatalog<br/>uses CommunityDirectory" --> Core
    Registrations -- "uses EventCatalog + CommunityDirectory" --> Core
    Registrations -. "listens to EventCancelled, EventEnded" .-> Events
    Notifications -. "listens to RegistrationConfirmed, WaitlistPromoted,<br/>RegistrationReminderDue, EventRegistrationsCancelled" .-> Registrations
```

| Module | Code dependencies | Needs at runtime (`module.json` → `requires`) | Who depends on it |
|---|---|---|---|
| Core | — | — | everyone |
| Communities | Core | Core | nobody directly (only through `CommunityDirectory`) |
| Events | Core | Core, Communities (implementation of `CommunityDirectory`) | Registrations (2 event classes only) |
| Registrations | Core, Events (2 event classes) | Core, Communities, Events | Notifications (4 event classes only) |
| Notifications | Core, Registrations (event classes) | Core, Registrations | **nobody**, which is why it can be switched off |

`App\Providers\ModuleServiceProvider` reads `requires` from each `module.json`. If someone disables a module that another enabled module needs, the app stops at boot with a clear message instead of failing later on a random page.

### Pages owned by one module, extended by another (ViewSlots)

A page never includes another module's view directly. Core has a small registry (`ViewSlots`) and a `<x-extension-slot name="...">` component. Each module registers its partials in its own provider:

| Slot | Page (owner) | Partial (module) |
|---|---|---|
| `nav.links` | layout (Core) | links from Communities, Events, Registrations, Notifications |
| `community.show.main` | community page (Communities) | upcoming events of the community (Events) |
| `community.organizer-actions` | community page (Communities) | "Manage events" button (Events) |
| `event.show.sidebar` | event page (Events) | RSVP / cancel / waitlist panel (Registrations) |
| `organizer.event.actions` | organizer events table (Events) | "Registrants & check-in" button (Registrations) |

Partials get their data from **view composers** in their own module, so no partial runs queries. When Notifications is off, its "الإشعارات" link simply disappears.

---

## 5. Inter-Module Communication: Contract or Event?

| Use | When | Examples |
|---|---|---|
| **Contract** (interface in `Modules/Core/Contracts`, bound in the owning module's service provider) | The caller **needs an answer now**, inside its own logic or transaction | `EventCatalog::lockForRegistration()`, `EventCatalog::updateSeatsTaken()`, `CommunityDirectory::isOrganizer()`, `CommunityDirectory::isMember()` |
| **Event** (fired by the owner, handled by listeners) | Something **happened** and the publisher does not care who reacts or whether anyone reacts | `RegistrationConfirmed`, `WaitlistPromoted`, `EventCancelled`, `EventEnded`, `RegistrationReminderDue` |

### How does Registrations know whether an event is full?

1. `RegistrationService::register()` opens a `DB::transaction`.
2. It calls `EventCatalog::lockForRegistration($eventId)`. The Events implementation runs `Event::lockForUpdate()` and returns an `EventSnapshot` DTO (id, community id, capacity, seats taken, starts at, status, members only). Registrations never receives the Eloquent `Event` model.
3. If `seats_taken < capacity`, the registration is `confirmed` and `EventCatalog::updateSeatsTaken()` is called. Otherwise it is `waitlisted` with the next `waitlist_position`.
4. After commit, `RegistrationConfirmed` is fired.

**Where the binding is:** `Modules/Events/Providers/EventsServiceProvider::register()` contains `$this->app->bind(EventCatalog::class, EloquentEventCatalog::class)`.
**If we replace the implementation** (for example a cached or remote catalog), only that one line changes. Registrations and its tests are untouched, and the unit tests already use a fake `EventCatalog`.

### What happens when Notifications is switched off?

`MODULE_NOTIFICATIONS_ENABLED=false` → the loader skips `NotificationsServiceProvider`, so its listeners, routes, views, migration and nav link are never registered. Registrations still fires `RegistrationConfirmed`, but nobody listens, so registering still works. The reminder command still runs and marks `reminded_at`, again with no listener. The test `Modules/Notifications/Tests/Feature/NotificationsModuleDisabledTest.php` boots the app with the flag set to `false` and checks three things: the provider is not loaded; an RSVP still redirects with success, creates a `confirmed` registration and `Notification::assertNothingSent()` passes; and the event page renders while `/notifications` returns 404.

---

## 6. Security Analysis

| Threat | Protection |
|---|---|
| CSRF on web forms | Every form uses `@csrf`. The session-based `web` middleware group validates the token. A test asserts **419** for a POST without a token |
| CSRF on the API | Not needed: the mobile API is stateless and uses a Sanctum **bearer token**, not cookies, so a malicious site cannot make the browser send the credential automatically |
| XSS | Only `{{ }}` is used for user content. **No `{!! !!}`** anywhere in the project (checked by a test that scans module views). Descriptions keep their line breaks with CSS `white-space: pre-line` |
| Broken access control | Policies (`EventPolicy`, `CommunityPolicy`, `RegistrationPolicy`) plus the `organizer` gate. A member opening an organizer dashboard gets **403** (tested) |
| Mass assignment | Explicit `$fillable` on every model. `status`, `seats_taken`, `check_in_code` and `waitlist_position` are never fillable from requests; services set them |
| Brute force and abuse | Named rate limiters: `login` (5/min per email and IP), `register` (3/min per IP), `rsvp` (10/min per user), `organizer-actions` (30/min per user). Each limiter is attached to a route and tested |
| Cover image upload | `image`, `mimes:jpg,jpeg,png,webp`, `max:2048`, `dimensions`. Stored with `hashName()` (random name) on a dedicated `covers` disk. The disk is defined in `config/filesystems.php`, and a test asserts it exists so `Storage::fake` cannot hide a missing disk |
| Security headers | `SecurityHeaders` middleware on **web and api**: `X-Content-Type-Options`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy`, and a `Content-Security-Policy` without inline scripts |
| Overbooking (race condition) | `DB::transaction` + `lockForUpdate()` on the event row |

---

## 7. Role-Based Access Control Matrix

| Operation | Guest | Member (of this community) | Organizer (of this community) | Organizer of another community |
|---|---|---|---|---|
| Browse upcoming events / event details | Yes | Yes | Yes | Yes |
| View community page | Yes | Yes | Yes | Yes |
| Join community | No (login) | — | — | Yes |
| RSVP to a public event | No (login) | Yes | Yes | Yes |
| RSVP to a members-only event | No | Yes | Yes | **No** |
| Cancel own RSVP (≥ 3h before start) | No | Yes | Yes | Yes (own) |
| Comment on event / community | No | Yes | Yes | Yes |
| Open organizer dashboard | No | **No (403)** | Yes | **No (403)** |
| Create / edit / cancel event | No | No | Yes | No |
| View registrants list | No | No | Yes | No |
| Check in an attendee by code | No | No | Yes | No |

The matrix is enforced by policies that call `CommunityDirectory`. The `@organizer` directive calls the same contract, so the UI and the authorization can never disagree.

---

## 8. Entity Relationship Diagram

**Membership decision:** a `community_members` pivot table with a `role` column (enum) and a unique `(community_id, user_id)` index. The role describes the relationship, not the user, so it belongs on the pivot. A pivot model (`CommunityMember`) casts the role to the `MemberRole` enum.

**Polymorphic decision:** `comments`, `media` and `audit_logs` are polymorphic, because comments and images attach to both events and communities, and audit entries attach to any model.

```mermaid
erDiagram
    USERS ||--o{ COMMUNITY_MEMBERS : has
    COMMUNITIES ||--o{ COMMUNITY_MEMBERS : has
    COMMUNITIES ||--o{ EVENTS : hosts
    CATEGORIES ||--o{ EVENTS : classifies
    USERS ||--o{ EVENTS : creates
    EVENTS ||--o{ REGISTRATIONS : receives
    USERS ||--o{ REGISTRATIONS : makes
    USERS ||--o{ COMMENTS : writes

    USERS { bigint id PK
        string name
        string email UK
        string password }
    COMMUNITIES { bigint id PK
        string name
        string slug UK
        string city
        text description
        softdeletes deleted_at }
    COMMUNITY_MEMBERS { bigint id PK
        bigint community_id FK
        bigint user_id FK
        string role "organizer|member"
        timestamp joined_at }
    CATEGORIES { bigint id PK
        string name
        string slug UK }
    EVENTS { bigint id PK
        bigint community_id FK
        bigint category_id FK
        bigint created_by FK
        string title
        string slug UK
        text description
        string type "in_person|online"
        string city
        string venue
        string online_url
        datetime starts_at
        datetime ends_at
        int capacity
        int seats_taken
        bool members_only
        string status
        softdeletes deleted_at }
    REGISTRATIONS { bigint id PK
        bigint event_id FK
        bigint user_id FK
        string status
        int waitlist_position
        string check_in_code UK
        datetime checked_in_at
        datetime cancelled_at }
    COMMENTS { bigint id PK
        bigint user_id FK
        morph commentable
        text body }
    MEDIA { bigint id PK
        morph mediable
        string collection "cover|attachment"
        string disk
        string path
        string mime_type
        int size }
    AUDIT_LOGS { bigint id PK
        bigint user_id FK
        morph auditable
        string action
        json old_values
        json new_values
        string ip_address }
```

Key indexes: `registrations (event_id, user_id)` unique, `registrations (event_id, status, waitlist_position)`, `events (status, starts_at)`, `events (city)`, `events (category_id)`.

---

## 9. Enums vs Tables

| Concept | Decision | Reason |
|---|---|---|
| Event status (draft, published, full, cancelled, ended) | **Enum** `EventStatus` | Fixed lifecycle driven by code. Each value has rules attached |
| Registration status (confirmed, waitlisted, cancelled, attended, absent) | **Enum** `RegistrationStatus` | Same reason |
| Event type (in_person, online) | **Enum** `EventType` | Two fixed values that change validation (venue vs URL) |
| Member role (organizer, member) | **Enum** `MemberRole` | Roles drive policies |
| Category (workshop, meetup, discussion, volunteering…) | **Table** `categories` | Admins add categories without a deploy, and it is a filter on the listing page |

Every enum implements `Modules\Core\Contracts\HasBadge` (`label()` in Arabic, `color()`), so one `<x-status-badge>` component renders any of them.

---

## 10. Business Rules

### Communities

1. A user can belong to many communities with a different role in each.
2. The user who creates a community becomes its first organizer.
3. A user cannot join the same community twice (unique index).

### Events

1. An event belongs to one community and one category.
2. New events start as `draft`. Only published events appear publicly (global scope `published`).
3. Each event gets a unique slug (generated by `EventObserver`).
4. `in_person` events require `city` and `venue`. `online` events require `online_url`.
5. Capacity must be at least 1 and cannot be lowered below `seats_taken`.
6. Only organizers of the event's community can create, edit or cancel it.
7. Cancelling an event fires `EventCancelled`. Registrations cancels all active registrations and fires `EventRegistrationsCancelled` with the affected user ids, which Notifications uses to notify them.

### Registrations

1. Registration runs inside `DB::transaction` with `lockForUpdate()` on the event row.
2. Seats available → `confirmed` with a unique 8-character `check_in_code`.
3. No seats → `waitlisted` with `waitlist_position = max + 1` (strict order).
4. Members-only events accept only members of the community.
5. A user has at most one registration per event. Re-registering after cancelling reuses the same row.
6. Cancelling is allowed **until 3 hours before** `starts_at`.
7. When a confirmed registration is cancelled, the first waitlisted user is promoted to `confirmed` in the same transaction, and `WaitlistPromoted` is fired.
8. Check-in: the organizer enters the code → `attended` with `checked_in_at`. The code is only valid for that event.
9. Registering is not possible for draft, cancelled or ended events.

### Scheduled Operations

1. `registrations:remind`, hourly: fires `RegistrationReminderDue` for confirmed registrations of events starting within 24 hours that were not reminded yet (`reminded_at`).
2. `events:finalize`, every 15 minutes: published or full events whose `ends_at` has passed become `ended` and fire `EventEnded`. Registrations then marks confirmed registrations that were not checked in as `absent`.
3. Both use `withoutOverlapping()`.

---

## 11. Event Status Lifecycle

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> published : organizer publishes
    published --> full : seats_taken = capacity
    full --> published : a confirmed registration is cancelled and the waitlist is empty
    published --> cancelled : organizer cancels
    full --> cancelled : organizer cancels
    published --> ended : events:finalize
    full --> ended : events:finalize
```

| Status | Arabic label | Description |
|---|---|---|
| `draft` | مسودة | Being prepared, not visible publicly |
| `published` | منشورة | Visible and accepting registrations |
| `full` | ممتلئة | Visible. New registrations go to the waitlist |
| `cancelled` | ملغاة | Cancelled by the organizer. Registrants are notified |
| `ended` | منتهية | Finished. Absences have been recorded |

---

## 12. Registration Status Lifecycle

```mermaid
stateDiagram-v2
    [*] --> confirmed : seat available
    [*] --> waitlisted : event full
    waitlisted --> confirmed : promoted
    confirmed --> cancelled : user cancels (>= 3h before)
    waitlisted --> cancelled : user cancels
    confirmed --> attended : check-in code
    confirmed --> absent : events:finalize
```

| Status | Arabic label |
|---|---|
| `confirmed` | مؤكد |
| `waitlisted` | قائمة انتظار |
| `cancelled` | ملغى |
| `attended` | حضر |
| `absent` | غاب |

Every status change is written to `audit_logs` by `RegistrationObserver`.

---

## 13. Presentation Layer (Blade)

### Layouts

| Layout | Slots |
|---|---|
| `<x-layouts.app>` | default slot (page body), `title`, `actions` (buttons at the top of the page), `sidebar` (optional) |
| `<x-layouts.organizer>` | default slot, `title`, `actions`, `community` (organizer menu context) |

The **default slot** is everything between the tags without a name (`$slot`). **Named slots** (`<x-slot:title>`) put content in a specific place in the layout.

### Components

| Component | Type | Why |
|---|---|---|
| `<x-events::card>` | **Class** (`Modules\Events\View\Components\Card`) | Computes remaining seats, "almost full" state and the cover URL. Logic stays out of the view |
| `<x-status-badge>` | **Class** (Core) | Turns any `HasBadge` enum into a color and an Arabic label |
| `<x-communities::card>` | Anonymous | Display only |
| `<x-alert>` | Anonymous | `@props(['type' => 'info'])` + `$attributes->merge()` |
| `<x-form.input>` | Anonymous | Label, input, `old()` value and the error message in one place |
| `<x-form.select>`, `<x-form.textarea>` | Anonymous | Same as input, for selects and text areas |
| `<x-button>` | Anonymous | Variants (primary, danger, ghost) through merged classes |
| `<x-confirm>` | Anonymous | Confirmation using `<details>` with no JS (CSP-friendly) |
| `<x-comments>` | Anonymous | Polymorphic comments block used on event and community pages |
| `<x-events::filters>`, `<x-events::form>` | Anonymous (module) | Filters form; one create/edit form shared by both pages |
| `<x-registrations::row>`, `<x-notifications::item>` | Anonymous (module) | Rows of the "My registrations" and notifications lists |
| `<x-extension-slot>` | **Class** (Core) | Renders the partials other modules registered for a slot |
| `<x-empty-state>` | Anonymous | Repeated "no results" block |

### Custom Directives

| Directive | Type | Output |
|---|---|---|
| `@datetime($date)` | `Blade::directive` | Date in `Asia/Damascus`, one format: `11/12/2026 18:00` |
| `@datetime($date, 'date')` | same | Date only |
| `@seats($event)` | `Blade::directive` | "باقي 5 مقاعد" / "ممتلئة" |
| `@organizer($community) … @endorganizer` | `Blade::if` | Content only for organizers of that community |
| `@member($community) … @endmember` | `Blade::if` | Content only for members |

A normal directive returns **PHP source code as a string**, because Blade compiles the view once and caches it. If the directive returned a ready value, it would be frozen at compile time for every user and every request. `Blade::if` instead registers a closure that runs on every render and returns a boolean.

---

## 14. Architecture and Design Decisions

- **Thin controllers.** Web and API controllers call the same service, for example `RegistrationService::register()`. The only difference is the response: a Blade view and redirect, or an API Resource.
- **Form Requests** for every input, with `authorize()` and Arabic `messages()` / `attributes()`. There is no `$request->validate()` in controllers.
- **Policies** call contracts, not other modules' models.
- **Observers**: `EventObserver` (slug, cache invalidation) and `RegistrationObserver` (audit log on status change).
- **Events and queued listeners** (Redis + Horizon) in the Notifications module, on the `notifications` queue.
- **Caching** (Redis): the upcoming events list (by filter hash) and the community page, using cache tags `events` and `community:{id}`. Tags are flushed by observers.
- **Scopes**: global `PublishedScope` on events, plus local scopes `inCity`, `ofCategory`, `ofType`, `onDate` and `upcoming`. Eager loading (`with(['community', 'category', 'cover'])`) on every list, with `Model::preventLazyLoading()` outside production.
- **Unified API response** `{ success, message, data, meta }` through the shared `ApiController` (kept from week 9).
- **Locale** `ar`, timezone storage `UTC`, display timezone `Asia/Damascus`.

---

## 15. Testing and Quality Assurance

Tests live inside each module (`Modules/*/Tests/Unit` and `Modules/*/Tests/Feature`). **Each test method covers exactly one scenario.**

| Area | Minimum | Examples |
|---|---|---|
| Unit | 4+ | `RegistrationService` with a fake `EventCatalog`, enum labels and colors, `EventCard` seat calculation, cancellation window rule |
| Feature (pages + API) | 12+ | 419 without CSRF, 403 member on organizer dashboard, RSVP confirmed, RSVP waitlisted when full, promotion on cancel, cancel blocked < 3h, members-only rejection, check-in, filters, API list/show/register/cancel, rate limit |
| Components & directives | 4+ | `$this->blade('@datetime(...)')`, `@seats`, `@organizer`, `$this->component(Card::class, …)` |
| Module switch | 1 | Notifications disabled → registration still works |
| Configuration | 1 | `covers` disk is defined in `config/filesystems.php` |

Latest run: **123 tests passed (316 assertions)**, overall line coverage **91.8%**, service layer **89.0%** (target ≥ 75%). Details and the coverage screenshot are in `README.md`.

---

## 16. Week 9 Review — How It Is Addressed

| Week 9 note | What changed in this project | Proof |
|---|---|---|
| The `private` disk was not defined in the config, so real uploads would fail. The test did not catch it because `Storage::fake` creates the disk itself | Cover images use a dedicated `covers` disk defined in `config/filesystems.php` | `ProjectRulesTest::test_the_covers_disk_is_really_defined_in_the_config` |
| No login/register routes, the login rate limiter was defined but never used, and admin operations had no throttling | Web and API login, register and logout routes in the Core module. Every limiter is attached to a route: `login`, `register`, `rsvp`, `organizer-actions`, `comments` | `LoginRateLimitTest`, `RsvpTest::test_rsvp_is_rate_limited` |
| Only 6 feature test functions, each one mixing several scenarios. 12 separate tests were required | Each test method covers exactly one scenario, and the tests live inside each module | `Modules/*/Tests/Feature` |
| No coverage report, and the weekly report command was incomplete | `php artisan test --coverage --min=75` is documented, and the result goes in the README. Both scheduled commands are complete and tested | `ScheduledCommandsTest` |
| README of 11 lines with no setup steps and no policies table. All commits within ten seconds | Full README: setup, Redis/Horizon/scheduler, modules, components and directives tables, permissions table, API, tests, Postman. Commits are made module by module while building | `README.md`, git history |

Kept from week 9, because the review rated it well: random file names for uploads, polymorphic relations, observers, events, scopes, caching, and tests with fakes and mocking.
