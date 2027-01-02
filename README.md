# Task Management System

Laravel 11 project with authentication and role-based authorization.

## Test accounts

All accounts use the password `password`.

| Role | Email | What they can do |
|---|---|---|
| Admin | admin@example.com | Sees everything, including /admin pages |
| Manager | manager1@example.com, manager2@example.com | Manages tasks of their own department |
| Employee | employee1@example.com to employee10@example.com | Sees only their own tasks |
| Suspended employee | inactive@example.com | Cannot log in |

## Setup

1. `composer install` and `npm install`
2. Copy `.env.example` to `.env` and set the MySQL database
3. `php artisan key:generate`
4. `php artisan migrate:fresh --seed`
5. `npm run build` then `php artisan serve`

## How access is controlled

- Public registration does not exist: `/register` returns 404.
- Middleware `active` blocks suspended accounts, and `role:admin` protects /admin pages.
- `TaskPolicy` decides who can view, create, edit, delete and assign tasks.
- `Task::visibleTo($user)` limits every task list to what the user may see.
- A custom Arabic 403 page is shown when access is denied.

Screenshots are in `docs/screenshots`.
