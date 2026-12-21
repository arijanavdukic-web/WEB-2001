# NutriTrack | Web Programming through Week 11

NutriTrack helps you look up foods, log servings, follow daily nutrition targets and review meal history. The course reference is [IBU Web Programming 2026](https://github.com/ibu-web-programming2001/web-programming-2026/tree/main/campus-events-app/week-11). This version uses the same layered structure with the six NutriTrack entities.

## Run locally

Extract the full folder into a new location. Back up your existing NutriTrack database first. Start MySQL or MariaDB, then run the Windows launcher in the parent directory or execute the commands below from the NutriTrack directory. Use 64-bit PHP 8.2+ with pdo_mysql, curl, mbstring, DOM, XML and XMLWriter enabled.

```sh
php setup.php
php -S localhost:8000 server.php
```

The launcher uses the same setup steps. The ZIP includes the locked PHP packages. When working from a Git checkout without backend/vendor, run `composer install` inside backend first.

Setup generates backend/config/config.php with a random local JWT secret if missing. Review database settings in this file if MySQL needs a different host, port, username, password or database. Keep your private settings out of Git. A new or empty database can be initialized with the included SQL. For the original six-table database, setup offers to add the four account fields. It asks for YES before changing the database. It skips the import on subsequent runs. Never import the sample SQL over existing data.

Open [NutriTrack](http://localhost:8000/frontend/). Register or sign in and try adding 100 g of Apple to a new diary. The dashboard should show 52 kcal. For a read-only configuration check, use `php setup.php check`. The old mainpage.html and backend/public/index.php are retired.

Bootstrap, jQuery, icons and photos load locally. Google login, USDA, Swagger UI and Highcharts need internet access. If Highcharts is unavailable, a progress bar shows calorie goals. For Apache with mod_rewrite enabled, run setup first, then open the project's frontend/ directory through Apache. The bundled launcher is the tested PHP server workflow.

## Accounts and integrations

- Personal meals, entries, goals and manually saved daily summaries belong to the signed-in account. History calculates totals directly from entries. Manual summaries are independent records.
- Manage records supports all six entities. Admins can maintain the shared foods and user accounts. Private nutrition records stay personal. Users can save a USDA result as part of a diary transaction.
- To create a local admin, register your own account and run the following in phpMyAdmin after replacing the email with yours. Sign in again. Leave demo accounts unprivileged.

```sql
UPDATE users SET role = 'admin' WHERE email = 'your-own-address@example.org';
```

- Two-factor login is optional. Select Set up in Profile, enter the displayed key into an authenticator, then enter its current six-digit code and choose Enable. Verify a new login before closing the original session.
- Set external_api.usda_api_key in config.php for USDA search. Local catalogue search works independently.
- Optional Google sign-in requires a Google web client ID and an authorized JavaScript origin matching the site. Use a new email for Google registration. Existing password accounts are never automatically linked.
- Sign-out removes the local JWT. Issued tokens expire after one hour. This is a coursework build for local use. Before public deployment add request throttling, token revocation and encrypted storage for authenticator secrets, and remove demo accounts.

## Verify

- [Swagger UI](http://localhost:8000/backend/public/v1/docs/) documents 41 operations. Use the token from POST /auth/login in Authorize. The 2FA setup endpoint returns an enrollment key only during setup.
- From backend, run `composer test` for isolated unit tests. Use a separate test database with the supplied sample foods for `composer test:api`. Start the server first. Set API_URL if the API is elsewhere. The integration tests create temporary-use accounts that remain in that database.
- Import docs/postman/NutriTrack.postman_collection.json and run it in order against a test database. It registers a new account and stores the token in a collection variable. Clear the token before sharing exports.
- See docs/WEEK11.md for the architecture and test results. The original diagram is docs/erd.png. The new account fields are listed in database/upgrade.sql.

Keep config.php, vendor, logs, test caches and API keys out of Git. Replace the older NutriTrack folder in a working copy after backing it up. Overlaying files leaves the previous unprotected routes and local test scripts in place.
