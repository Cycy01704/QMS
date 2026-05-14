# Queueing Management System (QMS) — Implementation Plan

## Overview

Build a real-time queueing system where clients select a transaction type, receive a queue ticket, operators call/serve/skip/complete queues from service windows, and public displays update instantly via WebSockets.

**Stack:** Laravel 12 · PHP 8.3 · MySQL · Bootstrap 5 · Alpine.js · Laravel Reverb · Vite

**Environment:**
- PHP 8.3.25 at `C:\laragon\bin\php\php-8.3.25-nts-Win32-vs16-x64\php.exe`
- Composer at `C:\laragon\bin\composer\composer.bat`
- Node.js v24.14.0, NPM 11.9.0
- Laragon (MySQL included)

---

## Phase 1 — Project Scaffolding & Environment Setup

### 1.1 Create Laravel Project

```bash
# From c:\laragon\www\QMS (empty directory)
composer create-project laravel/laravel .
```

### 1.2 Install Dependencies

```bash
# Auth scaffolding
composer require laravel/breeze --dev
php artisan breeze:install blade

# Broadcasting (Reverb)
php artisan install:broadcasting

# NPM dependencies
npm install bootstrap @popperjs/core alpinejs
npm install -D sass
```

### 1.3 Configure Environment

#### `.env` Configuration
```env
APP_NAME="QMS"
DB_DATABASE=qms_db
DB_USERNAME=root
DB_PASSWORD=
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=qms-local
REVERB_APP_KEY=qms-local-key
REVERB_APP_SECRET=qms-local-secret
```

### 1.4 Vite + Bootstrap + Alpine.js Setup

#### [MODIFY] vite.config.js
Configure aliases for Bootstrap SCSS and Alpine.js entry points.

#### [MODIFY] resources/js/app.js
Import Bootstrap JS and Alpine.js, initialize Alpine.

#### [NEW] resources/sass/app.scss
Import Bootstrap with custom CSS variable overrides for the Navy/Red/White theme.

#### [MODIFY] resources/css/app.css → rename to resources/sass/app.scss
Custom design tokens:
- `--qms-navy: #0A2342`
- `--qms-red: #C1121F`
- `--qms-white: #FFFFFF`

---

## Phase 2 — Database Design & Models

### 2.1 Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ queues : "serves"
    users ||--o| windows : "assigned_to"
    transactions ||--o{ queues : "generates"
    transactions }o--o{ windows : "assigned_via_pivot"
    windows ||--o{ queues : "serves_at"

    users {
        bigint id PK
        string name
        string email
        string password
        enum role "admin,operator"
        boolean is_active
    }

    transactions {
        bigint id PK
        string name
        string prefix
        text description
        boolean is_active
    }

    windows {
        bigint id PK
        string name
        bigint operator_id FK
        boolean is_active
    }

    window_transaction {
        bigint window_id FK
        bigint transaction_id FK
    }

    queues {
        bigint id PK
        string queue_number
        bigint transaction_id FK
        bigint window_id FK "nullable"
        bigint served_by FK "nullable"
        enum status "waiting,serving,completed,skipped,cancelled"
        timestamp called_at "nullable"
        timestamp completed_at "nullable"
        date queue_date
    }
```

### 2.2 Migrations

#### [NEW] database/migrations/xxxx_create_transactions_table.php
Fields: `id`, `name`, `prefix` (unique, max 5 chars), `description`, `is_active`, timestamps.

#### [NEW] database/migrations/xxxx_create_windows_table.php
Fields: `id`, `name`, `operator_id` (FK → users, nullable), `is_active`, timestamps.

#### [NEW] database/migrations/xxxx_create_window_transaction_table.php
Pivot: `window_id`, `transaction_id` (composite unique).

#### [NEW] database/migrations/xxxx_create_queues_table.php
Fields: `id`, `queue_number`, `transaction_id` (FK), `window_id` (FK, nullable), `served_by` (FK → users, nullable), `status` (enum, default 'waiting'), `called_at`, `completed_at`, `queue_date` (date, indexed), timestamps.

#### [MODIFY] database/migrations/xxxx_create_users_table.php
Add `role` enum (`admin`, `operator`) default `operator`, `is_active` boolean default true.

### 2.3 Models

#### [NEW] app/Models/Transaction.php
- Relationships: `windows()` (belongsToMany), `queues()` (hasMany)
- Scopes: `active()`

#### [NEW] app/Models/Window.php
- Relationships: `operator()` (belongsTo User), `transactions()` (belongsToMany), `queues()` (hasMany)
- Scopes: `active()`

#### [NEW] app/Models/Queue.php
- Relationships: `transaction()` (belongsTo), `window()` (belongsTo), `servedBy()` (belongsTo User)
- Scopes: `today()`, `waiting()`, `serving()`, `forTransaction($id)`
- Accessors: formatted queue number

#### [MODIFY] app/Models/User.php
- Add `role`, `is_active` to fillable/casts
- Relationships: `window()` (hasOne), `servedQueues()` (hasMany Queue)
- Helpers: `isAdmin()`, `isOperator()`

### 2.4 Seeders & Factories

#### [NEW] database/seeders/TransactionSeeder.php
Seed: Cashier (C), Registrar (R), Enrollment (E)

#### [NEW] database/seeders/WindowSeeder.php
Seed: Window 1 → Cashier, Window 2 → Registrar, Window 3 → Cashier+Enrollment

#### [NEW] database/seeders/UserSeeder.php
Seed: 1 admin, 3 operators (one per window)

#### [NEW] database/seeders/QueueSeeder.php
Seed: ~20 sample queues for today in various statuses

#### [MODIFY] database/seeders/DatabaseSeeder.php
Call all seeders in order.

---

## Phase 3 — Authentication & Authorization

### 3.1 Auth Setup (Laravel Breeze)
Breeze blade scaffolding provides login/register/forgot-password. We customize:

#### [MODIFY] app/Http/Controllers/Auth/RegisteredUserController.php
Remove public registration (admin-only user creation) or keep it disabled. Redirect based on role.

#### [MODIFY] app/Http/Controllers/Auth/AuthenticatedSessionController.php
Redirect admin → `/admin/dashboard`, operator → `/operator/dashboard`.

### 3.2 Middleware

#### [NEW] app/Http/Middleware/RoleMiddleware.php
Check `$request->user()->role` against allowed roles. Register as `role` middleware.

### 3.3 Policies

#### [NEW] app/Policies/QueuePolicy.php
- `call`: operator must own the window
- `manage`: admin only

---

## Phase 4 — Admin Module (CRUD)

### 4.1 Controllers

#### [NEW] app/Http/Controllers/Admin/DashboardController.php
Statistics: total queues today, waiting, serving, completed, by transaction type.

#### [NEW] app/Http/Controllers/Admin/TransactionController.php
Full CRUD: index, create, store, edit, update, destroy. Validation for unique prefix.

#### [NEW] app/Http/Controllers/Admin/WindowController.php
Full CRUD with multi-select for transaction types and operator assignment.

#### [NEW] app/Http/Controllers/Admin/UserController.php
CRUD for operators. Assign roles. Toggle active status.

#### [NEW] app/Http/Controllers/Admin/ReportController.php
Queue reports by date range, transaction type, operator. Export-ready views.

### 4.2 Views — Admin Layout

#### [NEW] resources/views/layouts/admin.blade.php
- Fixed navy sidebar with logo, navigation links (Dashboard, Transactions, Windows, Users, Reports)
- Top navbar with user dropdown
- Content area with breadcrumbs
- Footer

#### [NEW] resources/views/admin/dashboard.blade.php
- Stat cards (Today's Queues, Waiting, Serving, Completed)
- Recent queue activity table
- Queues by transaction chart (Chart.js or simple bar)

#### [NEW] resources/views/admin/transactions/ (index, create, edit)
- DataTable-style listing
- Modal or page-based forms with prefix validation

#### [NEW] resources/views/admin/windows/ (index, create, edit)
- Window cards with assigned transactions as badges
- Operator assignment dropdown

#### [NEW] resources/views/admin/users/ (index, create, edit)
- User listing with role badges
- Toggle active/inactive

#### [NEW] resources/views/admin/reports/index.blade.php
- Date range picker
- Filter by transaction type
- Summary table + statistics

### 4.3 Routes

```php
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('transactions', TransactionController::class);
    Route::resource('windows', WindowController::class);
    Route::resource('users', UserController::class);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
```

---

## Phase 5 — Queue Ticketing (Client Kiosk)

### 5.1 Queue Number Generation Logic

```php
// Service: QueueService.php
public function generateTicket(Transaction $transaction): Queue
{
    $today = now()->toDateString();
    $lastQueue = Queue::where('transaction_id', $transaction->id)
        ->where('queue_date', $today)
        ->orderByDesc('id')
        ->first();

    $nextNumber = $lastQueue
        ? (int) substr($lastQueue->queue_number, strlen($transaction->prefix)) + 1
        : 1;

    $queueNumber = $transaction->prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

    return Queue::create([
        'queue_number' => $queueNumber,
        'transaction_id' => $transaction->id,
        'status' => 'waiting',
        'queue_date' => $today,
    ]);
}
```

### 5.2 Controller & Views

#### [NEW] app/Services/QueueService.php
Queue generation, next-queue logic, transfer logic.

#### [NEW] app/Http/Controllers/Kiosk/KioskController.php
- `index()`: show transaction type buttons
- `store()`: generate queue ticket, broadcast event, return ticket view

#### [NEW] resources/views/kiosk/index.blade.php
- Fullscreen layout, large transaction-type buttons (Navy Blue cards)
- Touch-friendly design for kiosk/tablet

#### [NEW] resources/views/kiosk/ticket.blade.php
- Print-friendly queue ticket showing: queue number, transaction type, date/time
- Auto-print option via JavaScript

### 5.3 Routes

```php
Route::prefix('kiosk')->name('kiosk.')->group(function () {
    Route::get('/', [KioskController::class, 'index'])->name('index');
    Route::post('/ticket', [KioskController::class, 'store'])->name('store');
});
```

---

## Phase 6 — Operator Dashboard

### 6.1 Controller

#### [NEW] app/Http/Controllers/Operator/DashboardController.php
- `index()`: Show operator's window, current serving queue, waiting queues for their transaction types
- `callNext()`: Call next waiting queue → set status=serving, window_id, served_by, called_at
- `recall()`: Re-broadcast the current serving queue
- `complete()`: Set status=completed, completed_at
- `skip()`: Set status=skipped
- `transfer($queueId, $windowId)`: Reassign queue to different window

### 6.2 Views

#### [NEW] resources/views/operator/dashboard.blade.php
Alpine.js powered dashboard:
- **Current Serving** card (large queue number, red highlight)
- **Action Buttons**: Call Next (navy), Recall (outline), Skip (warning), Complete (success), Transfer (info)
- **Waiting Queue** list (real-time updated via Echo)
- **Recent History** table (last 10 completed/skipped)
- Audio notification on new queue

### 6.3 Routes

```php
Route::prefix('operator')->middleware(['auth', 'role:operator'])->name('operator.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/call-next', [DashboardController::class, 'callNext'])->name('call-next');
    Route::post('/recall', [DashboardController::class, 'recall'])->name('recall');
    Route::post('/skip/{queue}', [DashboardController::class, 'skip'])->name('skip');
    Route::post('/complete/{queue}', [DashboardController::class, 'complete'])->name('complete');
    Route::post('/transfer/{queue}', [DashboardController::class, 'transfer'])->name('transfer');
});
```

---

## Phase 7 — Public Display Screen

### 7.1 Controller

#### [NEW] app/Http/Controllers/Display/DisplayController.php
- `index()`: Return the display view with current serving queues per window and upcoming waiting queues

### 7.2 View

#### [NEW] resources/views/display/index.blade.php
- **Fullscreen** responsive layout (TV/monitor optimized)
- **Now Serving** section: Large grid cards per window showing window name + current queue number
  - Navy blue background, white text, red highlight for active queue
  - Animated pulse effect on newly called queue
- **Upcoming Queues** ticker/list at bottom
- **Clock** display
- Alpine.js + Laravel Echo: listen for broadcast events and update DOM in real-time
- Text-to-speech announcement when queue is called
- Auto-fullscreen button

### 7.3 Routes

```php
Route::get('/display', [DisplayController::class, 'index'])->name('display');
```

---

## Phase 8 — Real-Time Broadcasting (Laravel Reverb)

### 8.1 Events

#### [NEW] app/Events/QueueCalled.php
- Channel: `queue-display` (public channel)
- Payload: queue_number, window_name, transaction_name, status

#### [NEW] app/Events/QueueUpdated.php
- Channel: `queue-display` (public channel)
- Payload: full queue state for display refresh

#### [NEW] app/Events/QueueCreated.php
- Channel: `queue-updates` (public channel)
- Payload: new queue info for operator dashboards

### 8.2 Frontend Echo Setup

#### [MODIFY] resources/js/echo.js (auto-created by broadcasting install)
Configure Echo with Reverb connection settings.

### 8.3 Broadcasting Flow

```
Client creates ticket → QueueCreated event → Operator hears ping
Operator calls next   → QueueCalled event  → Display animates, TTS announces
Operator completes    → QueueUpdated event  → Display removes, next queue shifts
```

---

## UI/UX Design Specification

### Color System
| Token | Value | Usage |
|-------|-------|-------|
| `--qms-navy` | `#0A2342` | Headers, sidebar, primary buttons, display backgrounds |
| `--qms-red` | `#C1121F` | Active queue highlight, danger buttons, alerts |
| `--qms-white` | `#FFFFFF` | Main background, card backgrounds |
| `--qms-navy-light` | `#1B3A5C` | Hover states, secondary panels |
| `--qms-gray` | `#F4F6F9` | Page background, table stripes |

### Typography
- Primary font: **Inter** (Google Fonts)
- Display font: **Outfit** (for large queue numbers)
- Queue numbers on public display: **120px+ bold**

### Component Styles
- Cards: `border-radius: 12px`, `box-shadow: 0 2px 12px rgba(0,0,0,0.08)`
- Buttons: `border-radius: 8px`, smooth hover transitions (0.2s)
- Sidebar: Fixed, navy blue, 260px wide, white nav links with icon indicators
- Tables: Striped, rounded corners, hover highlight

### Animations
- Queue called: Pulse animation on the "Now Serving" card
- New queue: Slide-in animation on waiting list
- Status change: Fade transition
- Kiosk ticket: Print-ready slide-up confirmation

---

## Folder Structure

```
app/
├── Events/
│   ├── QueueCalled.php
│   ├── QueueCreated.php
│   └── QueueUpdated.php
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── TransactionController.php
│   │   │   ├── WindowController.php
│   │   │   ├── UserController.php
│   │   │   └── ReportController.php
│   │   ├── Operator/
│   │   │   └── DashboardController.php
│   │   ├── Kiosk/
│   │   │   └── KioskController.php
│   │   └── Display/
│   │       └── DisplayController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/
│   ├── Queue.php
│   ├── Transaction.php
│   ├── User.php
│   └── Window.php
├── Policies/
│   └── QueuePolicy.php
└── Services/
    └── QueueService.php

resources/
├── views/
│   ├── layouts/
│   │   ├── admin.blade.php
│   │   └── app.blade.php
│   ├── admin/
│   │   ├── dashboard.blade.php
│   │   ├── transactions/
│   │   ├── windows/
│   │   ├── users/
│   │   └── reports/
│   ├── operator/
│   │   └── dashboard.blade.php
│   ├── kiosk/
│   │   ├── index.blade.php
│   │   └── ticket.blade.php
│   └── display/
│       └── index.blade.php
├── sass/
│   └── app.scss
└── js/
    ├── app.js
    └── echo.js
```

---

## Verification Plan

### Automated Tests
1. `php artisan migrate --seed` — verify all migrations and seeders run without error
2. `php artisan test` — run feature tests for:
   - Queue generation produces correct format (C001, R001, etc.)
   - Queue number increments correctly per transaction type per day
   - Operator actions (call, skip, complete) update status correctly
   - Role middleware blocks unauthorized access

### Manual Verification
1. **Kiosk Flow**: Select transaction → generate ticket → verify queue number format
2. **Operator Flow**: Login as operator → call next → verify queue appears as serving → complete → verify status
3. **Display**: Open `/display` in separate browser → verify real-time updates when operator calls queue
4. **Admin**: Login as admin → CRUD all entities → view reports
5. **Broadcasting**: Run `php artisan reverb:start` → verify WebSocket connection in browser console → verify live updates

### Browser Testing
- Open kiosk, operator, and display in 3 separate browser windows
- Generate ticket on kiosk → see it appear on operator dashboard → operator calls → display updates

---

## Execution Order

1. **Phase 1**: Create Laravel project, install all dependencies, configure environment
2. **Phase 2**: Create migrations, models, seeders — run `migrate --seed`
3. **Phase 3**: Set up auth, role middleware, policies
4. **Phase 4**: Build admin CRUD (transactions, windows, users, reports)
5. **Phase 5**: Build kiosk ticketing
6. **Phase 6**: Build operator dashboard
7. **Phase 7**: Build public display
8. **Phase 8**: Wire up Laravel Reverb broadcasting for all real-time features
9. **Polish**: Animations, TTS, responsive testing, final UI refinement

> [!IMPORTANT]
> This is a large system with ~40+ files. Each phase will be implemented sequentially with verification checkpoints. The total implementation will take several iterations.

> [!NOTE]
> The public display and kiosk routes are intentionally **unauthenticated** so they can run on separate devices (TVs, tablets) without login.
