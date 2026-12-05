# IT Helpdesk

A role-based IT helpdesk application built on the official Laravel Livewire starter kit. Customers raise tickets, while agents, supervisors, and administrators triage and resolve them through threaded conversations with internal notes, email notifications, file attachments, and a complete change history.

## Table of contents

- [Tech stack](#tech-stack)
- [Features](#features)
- [Requirements](#requirements)
- [Getting started](#getting-started)
- [Demo accounts](#demo-accounts)
- [Available commands](#available-commands)
- [Testing and code quality](#testing-and-code-quality)
- [Continuous integration](#continuous-integration)
- [License](#license)

## Tech stack

| Layer | Technology |
| --- | --- |
| Language | PHP 8.3+ (CI runs PHP 8.6) |
| Framework | Laravel 13 |
| UI / components | Livewire 4, Flux UI 2, Tailwind CSS 4 |
| Authentication | Laravel Fortify (registration, login, email verification, password reset, password confirmation) |
| Frontend bundling | Vite (via `vite-plus` / `vp`) |
| Database | SQLite by default |
| Testing | Pest 5 |
| Static analysis | Larastan (PHPStan level 7) |
| Formatting | Laravel Pint |
| CI | GitHub Actions |

## Features

- **Authentication and accounts** — registration, login, email verification through signed public links, password reset, and recent-password confirmation for security settings.
- **Role-based access control** — four roles (customer, agent, supervisor, admin) enforced through gates and route middleware.
- **Ticket management** — create, view, update, and delete tickets with requester, assignee, organization, group, and status.
- **Conversations** — public replies and internal notes on each ticket. Internal messages are hidden from other users unless they authored them.
- **Attachments** — upload files up to 10 MB per file. Images (JPEG, PNG, GIF, WebP) can be previewed inline and all files can be downloaded. Access is checked against the related message.
- **Change history** — every ticket field change is recorded as a ticket event with the actor, field, old value, and new value.
- **Email notifications** — queued notifications are sent to the requester and assignee when a ticket changes or a public message is posted, excluding the person who performed the action.
- **Dashboard** — ticket status breakdown chart, latest ticket events, open tickets, and recent messages, scoped to the signed-in user.
- **Administration** — manage organizations, groups, and statuses (staff) and users (admins).


## Requirements

- PHP 8.3 or newer with the usual Laravel extensions
- Composer 2
- Node.js 22 or newer and npm
- SQLite (default) or another database supported by Laravel

## Getting started

### Quick start

```bash
git clone <repository-url> it_helpdesk
cd it_helpdesk

# Install PHP/JS dependencies, create .env, generate the key,
# migrate the database, and build frontend assets
composer setup

# Load demo organizations, users, tickets, and messages
php artisan db:seed

# Start the app with its supporting processes
composer dev
```

Then open <http://localhost:8000>. Guests are redirected to the login page; authenticated users are redirected to the dashboard.

### Manual setup

If you prefer to run each step yourself:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan db:seed
npm install
npm run build
php artisan serve
```

Set `APP_NAME` in `.env` (for example `APP_NAME="IT Helpdesk"`). The default `.env.example` uses SQLite, database-backed sessions/cache/queues, and the `log` mail driver.

> Frontend assets are required. If pages fail to load with "Unable to locate file in Vite manifest", run `npm run build` (or `npm run dev` during development).

## Demo accounts

`php artisan db:seed` creates the following accounts. Every demo account uses the password `password`.

| Name | Email | Role | Organization |
| --- | --- | --- | --- |
| Avery Admin | `admin@example.com` | Admin | — |
| Riley Supervisor | `supervisor@example.com` | Supervisor | Acme Corp |
| Jordan Agent | `agent.acme@example.com` | Agent | Acme Corp |
| Taylor Agent | `agent.globex@example.com` | Agent | Globex |
| Casey Agent | `agent@example.com` | Agent | — |
| Morgan Customer | `customer.acme@example.com` | Customer | Acme Corp |
| Jamie Customer | `customer.globex@example.com` | Customer | Globex |
| Alex Customer | `customer@example.com` | Customer | — |

The seeder also creates the starter-kit account `test@example.com` / `password` with no organization.

> `.sample_data/credentials.md` is a local, gitignored copy of these credentials. It is not read by any seeder.

## Available commands

| Command | Description |
| --- | --- |
| `composer setup` | Full bootstrap: install dependencies, copy `.env`, generate key, migrate SQLite, install and build frontend assets. |
| `composer dev` | Runs `php artisan dev` (application server plus supporting dev processes). |
| `composer test` | Clears config, runs Pint check, PHPStan, and the Pest suite. |
| `composer ci:check` | The CI gate — same checks as `composer test`. |
| `composer lint` | Fix code style with Pint. |
| `composer lint:check` | Check code style without changing files. |
| `composer types:check` | Run Larastan / PHPStan analysis (level 7). |
| `php artisan test` | Run the full test suite. |
| `php artisan test --compact tests/Feature/TicketTest.php` | Run a single test file. |
| `vendor/bin/pest --filter="test name"` | Run tests matching a filter. |
| `npm run build` | Build production frontend assets. |
| `npm run dev` | Start the Vite dev server. |

## Testing and code quality

Tests live in `tests/Feature` and `tests/Unit` and are written with Pest. Feature tests use `RefreshDatabase` and the in-memory SQLite database configured in `phpunit.xml`, so no separate test database is needed.

Run the narrowest set of tests that covers your change, for example:

```bash
php artisan test --compact tests/Feature/MessageTest.php
vendor/bin/pest --filter="customers can only access"
```

Before finishing a code change, run the full CI gate:

```bash
composer ci:check
```

## Continuous integration

The GitHub Actions workflow in `.github/workflows/tests.yml` runs on pushes to `main` and on pull requests. It sets up PHP 8.6 and Node 22, runs `composer setup`, then runs `composer ci:check`.

## License

This project is released under the MIT license, as declared in `composer.json`.
