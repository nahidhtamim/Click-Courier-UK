# Project memory: Click Courier UK

Read this before starting work, and update it when a decision is made or something here stops being true.
Never put passwords, keys, server paths or personal data in this file.

_Last updated: 20 December 2026_

## What this is

Website for UK self-employed courier drivers. Drivers register, upload their licence and insurance, buy a plan and wait for approval. Admins review drivers and manage plans, FAQs, messages and site text.

Laravel 12, PHP 8.2+, SQLite, Blade, Tailwind 4 with Vite, Stripe Checkout (one-off payments), Pest tests.

## Run it locally

1. `composer install` and `npm install`
2. Copy `.env.example` to `.env`, then run `php artisan key:generate`. Leave `DB_DATABASE` unset so it uses `database/database.sqlite`.
3. `php artisan migrate --seed` (new database only) and `php artisan storage:link`
4. `php artisan serve`, then open http://127.0.0.1:8000

- Local logins are defined in `database/seeders/AdminSeeder.php` and `TestUserSeeder.php`. The test driver is not seeded when `APP_ENV=production`.
- With no `STRIPE_SECRET`, sign-ups and purchases skip payment. Use only `sk_test_` keys locally.
- Keep `MAIL_MAILER=log` locally; emails go to `storage/logs/laravel.log`.
- Tests: `php artisan test`. They use an in-memory database, never the real one.
- `public/build` is committed. After changing CSS, JS or Tailwind classes, run `npm run build` and commit the result.

## Open decisions (ask the owner, don't assume)

1. **Auto-renewal isn't built.** The pricing and register pages promise a monthly price after the first period, and drivers can tick "auto renew", but nothing ever charges them. The Terms say no renewal payment is taken without asking first. Building it needs Stripe subscriptions, plus matching changes to the Terms and the register page.
2. **When does a cancelled plan end?** The cancellation email says access continues until the end date and mentions a "free tier". The code ends the plan immediately, and there is no free tier. Make the two match.
3. **Advertised but not built:** jobs, live map, payouts, driver self-invoicing and the mobile app. Find out whether they are planned or the site text should change.
4. **Legal text needs the owner's review**, ideally by a solicitor. Still missing: company number, registered office address and ICO registration number.

## To do

- Update the Composer and npm packages. The locked versions have known security advisories (`composer audit`, `npm audit`).
- Try the whole payment flow with Stripe test keys. The webhook and checkout logic have tests, but real Stripe calls have not been tried.
- Review the 8 starter FAQs in `FaqSeeder`.

## Deployment checklist

- `APP_ENV=production` and `APP_DEBUG=false`
- Set `SEED_ADMIN_PASSWORD` before seeding. Change every seeded password, and make sure the test driver doesn't exist
- Cron, every minute: `php artisan schedule:run`. It expires old plans and deletes abandoned registrations with their documents. The Privacy Policy relies on this.
- Stripe webhook: send `checkout.session.completed` to `/stripe/webhook`, and set `STRIPE_WEBHOOK_SECRET`
- `php artisan storage:link`, and real mail settings
- Back up the database and `storage/app/private` before updating

## Client review demo (Render, free plan)

- Lives on the `demo` branch. `render.yaml`, `Dockerfile` and `docker/` set it up; pushing to `demo` redeploys it.
- It sleeps after 15 minutes without visitors and takes about a minute to wake. All test data resets each time it restarts, so never use this setup for real customers.
- Render generates the admin and driver passwords: see `SEED_ADMIN_PASSWORD` and `SEED_DRIVER_PASSWORD` in the service's Environment tab.
- No Stripe keys and no real emails. `DEMO_MODE` shows the banner.

## Things to know in the code

- **Prices:** always use `Plan::priceInPence()`. `(int) (79.99 * 100)` gives 7998.
- **New subscriptions:** create them with `Subscription::startFor()`. Paid Stripe sessions go through `Subscription::fulfilCheckout()`, which trusts Stripe's record, not the browser, and runs only once per session.
- **Current plan:** use `$user->activeSubscription` or `Subscription::current()`, not just `status = active`.
- **Past payments:** show `$subscription->plan_name` (the name at purchase), not `$subscription->plan->name`.
- **2FA:** the driver and admin areas share `ManagesTwoFactor`. QR codes are made locally by `App\Support\QrCode`. Never send the secret to an outside service.
- **Rate limits:** `login`, `two-factor` and `forms` are defined in `AppServiceProvider`.
- **Driver documents:** they live on the private `local` disk. Never move them to `public`.
- **Site text:** comes from the `settings` table through `setting('group.key', 'default')` and is cached for an hour. `Setting::set()` and the admin page clear the cache.
- **Terms and Privacy:** defaults are in `resources/views/legal/`. Text saved under Admin > Site Content replaces them. Update the Privacy Policy whenever stored data, outside services or retention change.
