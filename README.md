# Laravel + Blade CRUD Tutorial

Student Management System using Laravel MVC structure.

This project mirrors a plain PHP CRUD idea but uses Laravel conventions:

- Migrations for schema
- `.env` for environment config
- Controllers for request logic
- Eloquent models for data access
- Blade views for UI

Laravel docs: https://laravel.com/docs

## What You Will Learn

1. Installing Laravel with Composer
2. Configuring `.env`
3. Creating database and running migrations
4. MVC responsibilities in Laravel
5. Building model, controller, Blade view, and routes
6. Running and testing the app

## 1. Prerequisites

- PHP and MySQL installed (XAMPP is fine)
- Composer installed

Check PHP:

```bash
php -v
```

Laravel 10+ typically requires PHP 8.1+.

Start Apache and MySQL from XAMPP. Optional UI: http://localhost/phpmyadmin

## 2. Install Composer, Then Laravel

Verify Composer:

```bash
composer -V
```

Create project (if starting from scratch):

```bash
composer create-project laravel/laravel student-crud
cd student-crud
```

If the project already exists, install dependencies:

```bash
composer install
```

Generate application key:

```bash
php artisan key:generate
```

## 3. `.env` Setup

Copy example file if needed:

```bash
cp .env.example .env
php artisan key:generate
```

Important variables:

```dotenv
APP_NAME=StudentCrud
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stud_crud
DB_USERNAME=root
DB_PASSWORD=
```

Notes:

- Use your real local database name for `DB_DATABASE`
- Never commit real `.env` values to public repos
- Use `APP_DEBUG=false` in production

## 4. Create Database

Create an empty database in phpMyAdmin or MySQL CLI matching `DB_DATABASE`.

You do not need to manually create tables when using migrations.

## 5. Migration

Migration file: `database/migrations/2026_04_10_135053_create_students_table.php`

Schema:

- `id`
- `first_name` (50)
- `last_name` (50)
- `age` (unsigned tiny int)
- timestamps

Run migrations:

```bash
php artisan migrate
```

If you see `Table 'students' already exists`, it means the table was created manually before migration history was tracked. Options:

- safest reset for local dev:

```bash
php artisan migrate:fresh
```

- or keep existing table and mark migration state manually (advanced).

## 6. Structure (MVC)

Relevant structure:

```text
app/Http/Controllers/StudentController.php
app/Models/Student.php
resources/views/students/index.blade.php
routes/web.php
database/migrations/*students*
```

MVC rule of thumb:

- Model: data/table logic
- Controller: request handling + validation + orchestration
- View (Blade): presentation only

## 7. Model and Controller

Model: `app/Models/Student.php`

- Uses `$fillable` for safe mass assignment (`first_name`, `last_name`, `age`)

Controller: `app/Http/Controllers/StudentController.php`

- `index()` list students
- `store()` validate and create
- `update()` validate and update
- `destroy()` delete student

## 8. Blade View

View file: `resources/views/students/index.blade.php`

Includes:

- table list of students
- create modal
- edit modal
- delete confirmation modal
- flash success and validation error display
- CSRF token via `@csrf`

## 9. Routes

Routes are defined in `routes/web.php`:

- `GET /` -> list students
- `POST /students` -> create student
- `PUT /students/{student}` -> update student
- `DELETE /students/{student}` -> delete student

Check routes:

```bash
php artisan route:list --path=students
```

## 10. Run and Testing

Run app:

```bash
php artisan serve
```

Open http://127.0.0.1:8000

Run tests:

```bash
php artisan test
```

Feature tests for student CRUD are in `tests/Feature/StudentCrudTest.php`.

## Troubleshooting

### `php artisan` exits with code 255 and missing `vendor/autoload.php`

Install dependencies first:

```bash
composer install
```

### SQLSTATE Access denied

Check `DB_USERNAME` and `DB_PASSWORD` in `.env`.

### Base table or view not found

Run migrations:

```bash
php artisan migrate
```

### 419 on form submit

Ensure forms include `@csrf` and browser accepts session cookies.

## Summary

This project uses Laravel MVC to implement the same student CRUD flow from plain PHP, with cleaner separation of concerns and safer defaults.

Next steps:

1. Add pagination and search
2. Use Form Request classes for validation
3. Convert routes to `Route::resource()`
