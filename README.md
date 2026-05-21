# Mini Tasks

Mini Tasks is a simple Laravel Blade application for basic task management. It is intentionally small and production-test friendly: a landing page, a health check endpoint, and a minimal tasks CRUD flow without frontend build tooling or a database.

## Features

- Blade-based UI with Tailwind via CDN
- Landing page with runtime details
- Health endpoint at `/health`
- Session-backed task list, create, toggle, and delete actions
- Request validation and flash messages
- Task creation logging with `Log::info()`
- No database configuration or migrations required

## Setup

1. `composer install`
2. `cp .env.example .env`
3. `php artisan key:generate`
4. `php artisan serve`

## Storage Notes

- Tasks are stored in the session, so they reset when the session is cleared or expires.
- No database setup, migration, or connection string is needed for this test app.

## Routes

- `GET /` landing page
- `GET /health` health check JSON response
- `GET /tasks` list tasks
- `POST /tasks` create task
- `PATCH /tasks/{task}/toggle` toggle task completion
- `DELETE /tasks/{task}` delete task

## Logging

Task creation is logged through Laravel's logging system in `TaskController@store`.
