# TaskFlow – Task Management System

A Laravel-based Task Management System built as a Final Project assignment. Features full CRUD, task status toggling, category relationships, conditional UI, and input validation.

---

## Requirements

- PHP 8.1+
- Composer
- Node.js (optional, for Vite/assets)
- MySQL or SQLite

---

## Setup Instructions

### 1. Clone / Extract the project

```bash
git clone <your-repo-url> taskflow
cd taskflow
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and set your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskflow
DB_USERNAME=root
DB_PASSWORD=
```

> **Quick SQLite setup** (no MySQL needed):
> Set `DB_CONNECTION=sqlite` and create the file: `touch database/database.sqlite`

### 4. Run migrations

```bash
php artisan migrate
```

### 5. Seed the database (pre-populate categories + sample tasks)

```bash
php artisan db:seed
```

This creates the following categories: **Work, Personal, Study, Health, Shopping** — and 3 sample tasks.

### 6. Start the development server

```bash
php artisan serve
```

Visit: [http://localhost:8000](http://localhost:8000)

---

## Database Summary

The application uses **two tables** with a one-to-many relationship:

### `categories`
| Column     | Type    | Notes                         |
|------------|---------|-------------------------------|
| id         | bigint  | Primary key                   |
| name       | string  | e.g. Work, Personal, Study    |
| color      | string  | Hex color for UI badge        |
| timestamps | —       | created_at, updated_at        |

### `tasks`
| Column      | Type    | Notes                                |
|-------------|---------|--------------------------------------|
| id          | bigint  | Primary key                          |
| title       | string  | Required                             |
| description | text    | Nullable                             |
| category_id | bigint  | **Foreign key → categories.id**      |
| due_date    | date    | Required, cannot be in the past      |
| status      | enum    | `pending` or `completed`             |
| timestamps  | —       | created_at, updated_at               |

### Eloquent Relationship

- `Category` **hasMany** `Task`
- `Task` **belongsTo** `Category`

The `category_id` foreign key on the `tasks` table links each task to a category. Deleting a category cascades and deletes its associated tasks (`onDelete('cascade')`).

---

## Features

- ✅ Dashboard split into **Pending** and **Completed** sections
- ✅ Stats: pending count, completed count, overdue count
- ✅ **One-click toggle** to mark tasks done / undo
- ✅ Overdue tasks highlighted in red, due-today in yellow
- ✅ Category badges with color coding
- ✅ Filter by category, sort by due date / title / newest
- ✅ Full CRUD (Create, Edit, Delete)
- ✅ Flash success messages on every action
- ✅ Validation: required title, valid category, date not in the past

---

## Project Structure

```
app/
  Http/
    Controllers/TaskController.php
    Requests/StoreTaskRequest.php
    Requests/UpdateTaskRequest.php
  Models/
    Category.php
    Task.php
database/
  migrations/
    ..._create_categories_table.php
    ..._create_tasks_table.php
  seeders/
    CategorySeeder.php
    DatabaseSeeder.php
resources/views/
  layouts/app.blade.php
  tasks/
    index.blade.php   ← main workspace
    create.blade.php
    edit.blade.php
routes/web.php
```
