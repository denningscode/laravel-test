# Mini Tasks

Mini Tasks is a simple Laravel Blade application for basic task management. It is intentionally small and production-test friendly: a landing page, a health check endpoint, and a minimal tasks CRUD flow without frontend build tooling.

## Features

- Blade-based UI with Tailwind via CDN
- Landing page with runtime details
- Health endpoint at `/health`
- Task list, create, toggle, and delete actions
- Request validation and flash messages
- Task creation logging with `Log::info()`

## Setup

1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. Configure your database settings in `.env`
5. `php artisan migrate`
6. `php artisan serve`

## Database Notes

- The default configuration uses MySQL.
- Set your connection string in `.env` with `DB_CONNECTION=mysql` and `DB_URL`.
- The sample default is:
  `DB_URL=mysql://root:@127.0.0.1:3306/mini_tasks`
- If needed, Laravel's database config still supports separate `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` values, but the app now defaults to the URL form.

## Routes

- `GET /` landing page
- `GET /health` health check JSON response
- `GET /tasks` list tasks
- `POST /tasks` create task
- `PATCH /tasks/{task}/toggle` toggle task completion
- `DELETE /tasks/{task}` delete task

## Logging

Task creation is logged through Laravel's logging system in `TaskController@store`.
