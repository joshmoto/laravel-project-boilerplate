# Starter Template Maintenance Guide

This guide is for maintainers of the **Laravel Starter Boilerplate** repository. It outlines how to keep the template up-to-date, secure, and compatible with the target runtime ecosystems.

## 📦 Dependency Maintenance

To ensure future projects receive the latest security patches and minor fixes, periodically update dependencies in the template:

### 1. Update PHP Packages
Run Composer updates inside the Sail container to update the lock file without affecting the PHP 8.5 requirement:
```bash
./vendor/bin/sail composer update
```
*Note: Keep `composer.lock` committed to lock versions during setup.*

### 2. Update JavaScript Packages
Run npm updates inside Sail:
```bash
./vendor/bin/sail npm update
```
*Note: Keep `package-lock.json` committed to lock frontend versions during setup.*

---

## 🔬 Testing Template Upgrades

Before tagging a new version of the starter repository, verify the setup pipeline:

1. **Simulate Project Creation:**
   Create a temporary directory copy of the project root excluding `vendor`, `node_modules`, and `.env` files.
2. **Execute Setup:**
   Run `./bin/setup` inside the temporary clone.
3. **Verify Execution:**
   - Confirm that Compose environments boot cleanly.
   - Confirm that the database migrates and seeds successfully.
   - Verify that the administrator account command `php artisan app:create-admin` runs successfully.
   - Confirm that `npm ci` and `npm run build` finish without errors.
   - Ensure PHPUnit tests (`artisan test`) and Pint styling formats (`pint --test`) report 100% success.

---

## 🚀 Upgrading Stack Versions

When upgrading Laravel, Filament, PHP, or Tailwind major versions:
- Review compatibility constraints in `composer.json` and `package.json`.
- Modify `compose.yaml` to pull the new container images if base PHP/MySQL requirements change.
- Verify that Sail runtimes build cleanly without caching: `./vendor/bin/sail build --no-cache`.
- Document major version bumps clearly in the commit logs and git release tags.

---

## 🔐 Security Checks

- Monitor the repository's GitHub Dependabot alerts weekly.
- Avoid committing any default production credentials or keys to the repository.
- Ensure that `.env` is ignored by checking `git check-ignore -v .env`.
