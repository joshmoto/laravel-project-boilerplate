# New Project Checklist

Follow this checklist immediately after running `./bin/setup` to finish customizing your new application.

## 1. Project Branding & Identity
- [ ] Review and update `APP_NAME` in `.env` if changed.
- [ ] Rename the title tags and meta descriptions in `resources/views/layouts/app.blade.php`.
- [ ] Replace or redesign the landing content in `resources/views/home.blade.php`.
- [ ] Review page layouts and logo assets in Filament config (if you wish to customize admin branding).

## 2. Localization & Timezone
- [ ] Open `config/app.php` and configure:
  - `'timezone'` (e.g. `'UTC'`, `'America/New_York'`)
  - `'locale'` and `'fallback_locale'`

## 3. Database & Service Adjustments
- [ ] Verify database connection variables in `.env`.
- [ ] If you need additional services (e.g. Redis caching, Mailpit sandbox, Meilisearch), add them to `compose.yaml` and `.env` as required.

## 4. Mail Configuration
- [ ] Set up SMTP or API driver credentials in `.env` to enable email delivery:
  - `MAIL_MAILER`
  - `MAIL_HOST`
  - `MAIL_PORT`
  - `MAIL_USERNAME`
  - `MAIL_PASSWORD`

## 5. Security & Domain Controls
- [ ] Set a secure `APP_KEY` (automatically done by setup, but verify it is present in production `.env`).
- [ ] Define the target production `APP_URL` in your production environments.
- [ ] Configure `canAccessPanel()` permissions in `app/Models/User.php` to restrict panel access to authorized users in production.

## 6. Cleanup & Repository Files
- [ ] Update `composer.json` metadata (name, description, author) for your specific project.
- [ ] Replace `README.md` with your new application's README guide.
- [ ] Add or update the `LICENSE` file.
- [ ] Verify you have marked your GitHub repository appropriately.
