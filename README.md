# Laravel Roles & Permissions

A Laravel application demonstrating role and permission management built on
[spatie/laravel-permission](https://spatie.be/docs/laravel-permission), with a
**Super Admin** that bypasses all permission checks and a full UI to create and
manage roles, permissions, and user assignments.

## Features

- **Super Admin** role that has access to everything via `Gate::before` (no
  explicit permissions needed).
- **Roles CRUD** — create roles and attach permissions.
- **Permissions CRUD** — define granular permissions (e.g. `edit posts`).
- **User role assignment** — assign one or more roles to any user.
- Routes protected with Spatie's `permission` middleware; nav and action buttons
  guarded with `@can`.
- Authentication scaffolding via Laravel Breeze (Blade + Tailwind).

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm

## Setup

```bash
composer install
npm install
cp .env.example .env        # if .env is missing
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run build               # or: npm run dev
php artisan serve
```

## Seeded accounts

| Role        | Email                    | Password   |
|-------------|--------------------------|------------|
| Super Admin | superadmin@example.com   | `password` |
| Admin       | admin@example.com        | `password` |
| User        | test@example.com         | `password` |

> Change these credentials before deploying anywhere.

## How it works

- The `User` model uses Spatie's `HasRoles` trait.
- `AppServiceProvider::boot()` registers `Gate::before` so any user with the
  `Super Admin` role passes every authorization check.
- The Spatie middleware aliases (`role`, `permission`, `role_or_permission`) are
  registered in `bootstrap/app.php`.
- `RolesAndPermissionsSeeder` creates the default permissions, the `Super Admin`,
  `Admin`, and `User` roles, and the seeded accounts above.

## Tests

```bash
php artisan test
```

See `tests/Feature/RolePermissionTest.php` for coverage of the Super Admin
bypass, role/permission CRUD, and user role assignment.
