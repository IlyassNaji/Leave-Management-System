# Leave Management System

A Laravel web app where employees request leave and an administrator approves or rejects requests, with each employee's leave balance updated automatically.

> **Context:** Laravel 10 project built in 2024. The interface is in French.

## Features

- **Authentication** with Laravel Jetstream / Fortify: login, registration, password reset, optional two-factor authentication (TOTP), browser session management.
- **Two roles** (`usertype`): employee (`0`) and administrator (`1`); `/dashboard` sends each role to its own home page.
- **Employee**: submit a leave request (start/end date, reason, replacement), follow its status, see the remaining balance as a progress chart (Chart.js). Every employee starts with 18 days.
- **Administrator**:
  - lists all requests (newest first), searches them by employee name, accepts or rejects;
  - on acceptance, the number of days is deducted from the employee's balance and the approval date is recorded;
  - manages users (CRUD + search);
  - bulk-imports employees from Excel/CSV (`name`, `email`, `phone`, `password` columns, passwords hashed with bcrypt).

## Architecture

```mermaid
flowchart LR
    U[Browser] --> R[routes/web.php]
    R --> HC[HomeController<br/>role redirect, Excel import]
    R --> DC[DemandeController<br/>leave requests]
    R --> UC[UserController<br/>user CRUD]
    HC & DC & UC --> M[(MySQL<br/>users, demandes)]
    HC --> X[Maatwebsite Excel]
    U --> J[Jetstream / Fortify<br/>auth, 2FA]
```

```mermaid
stateDiagram-v2
    [*] --> EnCours: employee submits
    EnCours --> Acceptee: admin accepts (balance -= days)
    EnCours --> Refusee: admin rejects
```

Data model: `users` (name, email, phone, team, `solde` balance, `usertype`) 1..n `demandes` (start, end, status, reason, request date, approval date, replacement).

## Tech stack

PHP 8.1+, Laravel 10, Jetstream 4 (Livewire 3), Fortify, Sanctum, MySQL, Maatwebsite Excel, Blade, Tailwind CSS, Bootstrap, Chart.js, Vite.

## Run locally

```bash
composer install
npm install && npm run build
cp .env.example .env          # set DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate
php artisan serve             # http://127.0.0.1:8000
```

Register an account, then promote it to administrator:

```bash
php artisan tinker --execute "App\Models\User::where('email','you@example.com')->update(['usertype' => '1']);"
```

## Screenshots

| Employee dashboard | Admin request list |
| --- | --- |
| _screenshot placeholder_ | _screenshot placeholder_ |

## Security notes

What the framework provides: CSRF tokens on forms, bcrypt password hashing, Eloquent parameter binding (no SQL injection), optional 2FA.

Known weaknesses of this version (a review I did afterwards), to fix before any real deployment:

- **Missing access control**: the `/demande`, `/utilisateur` and `/import` routes have no `auth` middleware or role check, so a guest could list users, accept requests or import accounts. Fix: wrap them in `auth` + an `admin` gate/policy.
- **State changes over GET** (`/accepted`, `/refused`, `/destroy`): these bypass CSRF protection and can be triggered by a link or an image tag. They should be POST/PUT/DELETE requests.
- **Mass assignment**: `Demande::create($request->all())` lets a user set fields such as `statut` themselves; use `$request->validated()` or `only()`.
- **IDOR**: requests are loaded by ID without checking that they belong to the current user.
