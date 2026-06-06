## Overview
Briefly describe the purpose and context of this Pull Request.

## Changes Made
- List component changes, migrations added, or new classes created.

## Verification Checklist
Before submitting this Pull Request, please ensure the following checks are met:
- [ ] PHPUnit test suite passes successfully: `./vendor/bin/sail artisan test`
- [ ] Laravel Pint style formatter reports no violations: `./vendor/bin/sail pint --test`
- [ ] Vite production assets compile without error: `./vendor/bin/sail npm run build`
- [ ] All database migrations have been reviewed and run correctly
- [ ] New environment variables have been safely documented in `.env.example`
- [ ] No private environment variables or secrets have been committed
- [ ] Project documentation (e.g. README.md) has been updated if relevant
