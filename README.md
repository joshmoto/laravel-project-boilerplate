# Antigravity Test Laravel Web Application

A clean, modern Laravel 13 web application development environment configured with Filament 5, Tailwind CSS 4, Alpine.js 3, and MySQL 8.4 LTS, running locally via Laravel Sail.

## Project Requirements

To run this application locally, you need:
- **macOS** (or compatible host OS)
- **Docker Desktop** installed and running

## Local Architecture Stack

- **Backend:** PHP 8.5 (running in Sail CLI container)
- **Framework:** Laravel 13.x
- **Administration Area:** Filament 5.x
- **Frontend Interactivity:** Alpine.js 3.x
- **Frontend Styling:** Tailwind CSS 4.x (Vite Integration)
- **Asset Compilation:** Vite 8.x
- **Database:** MySQL 8.4 LTS

---

## Getting Started

### 1. Run Sail Environment
Start the Docker containers in detached mode:
```bash
./vendor/bin/sail up -d
```

### 2. Prepare Database & Seed
Run database migrations and seed the local development administrator account:
```bash
./vendor/bin/sail artisan migrate --seed
```

### 3. Build & Run Frontend Assets
For local asset hot reloading (Development Server):
```bash
./vendor/bin/sail npm run dev
```

To compile assets for production:
```bash
./vendor/bin/sail npm run build
```

---

## Application Access & Credentials

- **Web Application URL:** [http://localhost](http://localhost)
- **Filament Administration URL:** [http://localhost/admin](http://localhost/admin)

### Local Development Credentials
> [!WARNING]
> These credentials are for local development purposes only. Never use them in production environments.

* **Email:** `admin@example.test`
* **Password:** `password`

---

## Development & Maintenance Commands

### Run Code Quality Checks
Verify code formatting standards using Laravel Pint:
```bash
./vendor/bin/sail pint
```
To run Pint in test mode (without modifying files):
```bash
./vendor/bin/sail pint --test
```

### Run Test Suite
Execute the PHPUnit feature and unit tests:
```bash
./vendor/bin/sail artisan test
```

### Stop Containers
Shut down the Sail environment:
```bash
./vendor/bin/sail down
```

### Stop Containers & Destroy Volumes
Stop the containers and completely wipe out the MySQL volume storage (useful for full resets):
```bash
./vendor/bin/sail down -v
```

### Rebuild Sail Containers
If you make changes to container configurations or need to rebuild the environment from scratch:
```bash
./vendor/bin/sail build --no-cache
```

### Complete Database Reset
To completely drop all tables, re-run all migrations, and re-seed the administrator:
```bash
./vendor/bin/sail artisan migrate:fresh --seed
```
