# Laravel Starter Boilerplate

An opinionated, minimal, and highly polished Laravel 13 starter template repository designed for fast local development using Docker Desktop and Laravel Sail.

---

## 1. Overview
This repository is a structured foundation for building robust, modern Laravel applications. It abstracts standard environment setup, asset compile flows, database configuration, and administrative interfaces into a single, cohesive boilerplate.

---

## 2. Included Stack
- **Framework:** Laravel 13.x
- **Admin Panel:** Filament 5.x (with profile editing page enabled)
- **Frontend Interactivity:** Alpine.js 3.x
- **Frontend Styling:** Tailwind CSS 4.x
- **Asset Compilation:** Vite 8.x
- **PHP Version:** PHP 8.5.x (in Sail container)
- **Database:** MySQL 8.4 LTS
- **Containers:** Laravel Sail

---

## 3. Requirements
To use this template, your system must have:
- **macOS** or a standard Unix-like environment
- **Docker Desktop** installed and running

---

## 4. Creating a New Project with GitHub "Use This Template"
To create a new repository from this boilerplate:
1. Navigate to this repository on GitHub.
2. Click the **Use this template** button (above the file list) and select **Create a new repository**.
3. Choose the owner organization or account.
4. Input your desired project repository name (this creates a fresh git repository without carrying over the template's commit history).
5. Choose your repository visibility setting (Public/Private).
6. Click **Create repository from template**.

*Note: If you are the owner maintaining the template repository, make sure to mark it as a template by going to `GitHub Repository → Settings → General → Template repository`.*

---

## 5. Cloning the New Repository
Clone your newly generated repository to your local machine (replace with your repository URI):
```bash
git clone git@github.com:your-username/your-new-project.git
cd your-new-project
```

---

## 6. Running the Guided Setup
Initialize your project environment by running the guided setup command from your terminal:
```bash
./bin/setup
```
This script performs the complete, end-to-end installation including:
* **PHP dependency installation** via Composer
* **Docker containers startup** via Sail
* **Database configuration & health checks** (waiting until MySQL is ready)
* **Application key generation**
* **Database migrations** execution
* **Administrator creation** (seeding local admin account securely)
* **Storage symbolic link handling**
* **Application cache clearing**
* **NPM dependency installation** (using lockfile `npm ci` or falling back to `npm install`)
* **Vite production asset compilation**
* **Automated PHPUnit tests** validation
* **Code style validation** using Laravel Pint

After setup completes, your application is fully built, tested, and ready to use without requiring any manual follow-up setup commands.

---

## 7. Setup Questions and What They Control
During `./bin/setup`, you will be prompted to configure:
* **Application Name:** The user-facing name of your app (`APP_NAME`). *Default: `My Laravel Application`*
* **Application Slug:** The slug identifier used for Docker container isolation (`COMPOSE_PROJECT_NAME`). *Default: derived from App Name*
* **Database Name:** The local MySQL schema database name (`DB_DATABASE`). *Default: derived from Slug*
* **Local Application Port:** The host port mapped to your Laravel container (`APP_PORT`). *Default: `80`*
* **Local Vite Port:** The hot reloading development server port (`VITE_PORT`). *Default: `5173`*
* **Administrator Name/Email/Password:** Account credentials seeded into your database to log in to Filament. *Default: `Local Administrator`, `admin@example.test`, `password`*

---

## 8. Starting the Application
The setup script automatically boots your local environment. To start it again in the future:
```bash
./vendor/bin/sail up -d
```

---

## 9. Frontend and Admin URLs
Once Sail is running, access the local sites in your browser:
- **Public Homepage:** [http://localhost](http://localhost) (or `http://localhost:PORT` if a custom port was selected)
- **Filament Admin Dashboard:** [http://localhost/admin](http://localhost/admin) (or `http://localhost:PORT/admin`)

---

## 10. Starting Vite for Development
For live template asset compilation and Hot Module Replacement (HMR) styling hot reloads, start the Vite development server:
```bash
./vendor/bin/sail npm run dev
```

---

## 11. Project Customization Checklist
After setup completes, review the following steps to configure your app fully:
- Check out the detailed [docs/NEW-PROJECT-CHECKLIST.md](docs/NEW-PROJECT-CHECKLIST.md) file.
- Update `composer.json` metadata description and repository authors.
- Replace the homepage text in `resources/views/home.blade.php`.
- Check locale and timezone variables inside `config/app.php`.

---

## 12. Application Naming and Environment Settings
Project parameters are configured in your local `.env` file (which is ignored by git). Update `APP_NAME` and `APP_URL` there to alter system branding and paths.

---

## 13. Changing the Local Ports
If port collisions occur, you can easily change the host ports in `.env`:
- Change `APP_PORT` to map to a different host port (e.g. `APP_PORT=8080`).
- Change `VITE_PORT` to map to a different frontend build port.
Restart Sail (`./vendor/bin/sail down` then `./vendor/bin/sail up -d`) to apply the new port mappings.

---

## 14. Database Configuration
Database connections run on the standard Laravel MySQL parameters:
```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=sail
DB_PASSWORD=password
```

---

## 15. Creating or Updating an Administrator
To create a new administrator or update an existing user's password securely without exposing credentials in tracked files, run:
```bash
./vendor/bin/sail artisan app:create-admin
```
The command will ask for the Name, Email, and Password securely. You can also specify option parameters:
```bash
./vendor/bin/sail artisan app:create-admin --name="Admin" --email="admin@example.test" --password="securepassword"
```

---

## 16. Running Migrations and Seeders
Run migrations:
```bash
./vendor/bin/sail artisan migrate
```
To run migrations and seed test database fixtures:
```bash
./vendor/bin/sail artisan migrate --seed
```

---

## 17. Testing
Execute PHPUnit tests using:
```bash
./vendor/bin/sail artisan test
```

---

## 18. Code Formatting
Check code style and formatting standards using Laravel Pint:
```bash
./vendor/bin/sail pint --test
```
To automatically fix style issues, run:
```bash
./vendor/bin/sail pint
```

---

## 19. Building Production Assets
To build the compiled, minified CSS and JS assets:
```bash
./vendor/bin/sail npm run build
```

---

## 20. Stopping and Rebuilding Sail
Stop local Docker containers:
```bash
./vendor/bin/sail down
```
To stop the environment and destroy MySQL volume storage:
```bash
./vendor/bin/sail down -v
```
To rebuild your Sail image from runtime recipes:
```bash
./vendor/bin/sail build --no-cache
```

---

## 21. Resetting the Local Database
To drop all tables and start migrations fresh:
```bash
./vendor/bin/sail artisan migrate:fresh
```

---

## 22. Updating Composer and npm Dependencies
Maintainers should run package updates through Sail to ensure the local locks are generated correctly:
```bash
./vendor/bin/sail composer update
./vendor/bin/sail npm update
```

---

## 23. Maintaining the Starter Repository
Refer to [docs/STARTER-MAINTENANCE.md](docs/STARTER-MAINTENANCE.md) for maintainer-specific guidance, update testing pipelines, and versioning rules.

---

## 24. Creating Future Projects from Updated Template Versions
When this template updates on GitHub, you can pull improvements or modifications into your generated project by adding the template repository as a remote or pulling changes as a git subtree.

---

## 25. Security Notes
- Never commit the local `.env` file to your repository.
- Use secure passwords for production environments. The console command `app:create-admin` hashes passwords through bcrypt automatically.

---

## 26. Troubleshooting
- **Docker Daemon not found:** Verify Docker Desktop is active.
- **Port already in use:** Modify `FORWARD_DB_PORT`, `APP_PORT`, or `VITE_PORT` in your `.env` file to avoid collisions.
- **Vite Manifest not found:** While `./bin/setup` builds production assets automatically, you should run `./vendor/bin/sail npm run dev` during active local development to start the Vite HMR server.

---

## 27. License
This starter template is open-source software licensed under the [MIT license](LICENSE).
