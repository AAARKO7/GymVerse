# GymVerse

A gym membership and training-session booking web app built with **Laravel 12**.
Visitors can browse membership plans and trainers. Members can sign up, keep a fitness profile and book sessions. Admins manage everything from a dashboard.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

<!--
## Screenshots
Add images to docs/screenshots/ and uncomment:

| Home | Admin dashboard |
|------|-----------------|
| ![Home](docs/screenshots/home.png) | ![Admin dashboard](docs/screenshots/admin.png) |
-->

## Features

**Public site**
- Landing page listing all active membership plans and the trainer team
- Package detail page with full description and price
- Session booking form for logged-in members

**Members**
- Sign up with an optional fitness profile (age, gender, height, weight)
- Profile page showing booking history and status (pending / approved / rejected)
- Update profile details and change password

**Admin panel** (`/admin-panel`)
- Dashboard with totals for members, active plans, trainers and bookings, plus recent activity
- Create, edit, delete and activate/deactivate membership plans
- Create, edit and delete trainers
- Approve, reject, reset or delete booking requests
- View all registered members and their bookings

## Tech stack

| Layer     | Technology |
|-----------|------------|
| Backend   | Laravel 12, PHP 8.2+, Eloquent ORM |
| Frontend  | Blade templates, Bootstrap 5, Bootstrap Icons, Owl Carousel, WOW.js / Animate.css |
| Alerts    | [realrashid/sweet-alert](https://github.com/realrashid/sweet-alert) |
| Database  | MySQL or SQLite |
| Testing   | PHPUnit |

All CSS, JS, fonts and images are served locally from `public/site/`, so the site works fully offline.

## Getting started

### Prerequisites

- PHP 8.2 or newer (with the `pdo_sqlite` or `pdo_mysql` extension)
- [Composer](https://getcomposer.org/)
- MySQL (optional: SQLite works out of the box)

Node.js is **not** required to run the app, because the front end does not use the Vite build.

### Installation

```bash
git clone https://github.com/AAARKO7/GymVerse.git
cd GymVerse

composer install
php -r "copy('.env.example', '.env');"
php artisan key:generate
```

### Database setup

**Option A: SQLite (quickest, no server needed)**

`.env.example` already uses SQLite. Create the database file, then migrate and seed:

```bash
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
```

**Option B: MySQL (e.g. XAMPP)**

Create an empty database named `gymverse`, then update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gymverse
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
```

### Run the app

```bash
php artisan serve
```

Open <http://127.0.0.1:8000>.

### Demo accounts

The seeder creates these accounts, 5 membership plans and 4 trainers:

| Role   | Email             | Password    |
|--------|-------------------|-------------|
| Admin  | `admin@gmail.com` | `admin123`  |
| Member | `john@gmail.com`  | `member123` |

> **Note:** `php artisan db:seed` **wipes** the existing users, plans and trainers before re-seeding. Change or remove the demo accounts before deploying anywhere public.

## Database schema

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : makes
    SERVICES ||--o{ BOOKINGS : "booked as"

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        boolean isAdmin
        int age
        string gender
        int height "cm"
        decimal weight "kg"
        string password
    }
    SERVICES {
        bigint id PK
        string title
        string image_url
        text description
        decimal price
        boolean isActive
    }
    BOOKINGS {
        bigint id PK
        bigint user_id FK
        bigint service_id FK
        string name
        string email
        string phone
        text message
        string status "pending | approved | rejected"
    }
    TRAINERS {
        bigint id PK
        string name
        text description
        string image_url
    }
```

"Services" in the code are the membership plans/packages shown on the site. Deleting a user or service also deletes its bookings.

## Project structure

```
app/
├── Http/Controllers/
│   ├── AuthController.php      # signup, login, logout, profile
│   ├── HomeController.php      # landing page, package details
│   ├── BookingController.php   # create bookings, admin booking management
│   ├── ServiceController.php   # admin CRUD for membership plans
│   ├── TrainerController.php   # admin CRUD for trainers
│   └── UserController.php      # admin member list
└── Models/                     # User, Service, Booking, Trainer
database/
├── migrations/
└── seeders/                    # DatabaseSeeder (users, trainers), PackageSeeder (plans)
public/site/                    # local CSS, JS, fonts, images, vendor libraries
resources/views/
├── pages/                      # public pages + admin-panel/*
├── layouts/dashboard.blade.php # admin layout
└── common/admin-panel/         # admin sidebar
routes/web.php                  # all web routes
```

Plan and trainer images are referenced by path. When adding one in the admin panel, put the image in `public/site/img/` and enter a URL like `/site/img/yoga.jpg`.

## Running tests

```bash
php artisan test
```

## License

Released under the [MIT License](LICENSE).
