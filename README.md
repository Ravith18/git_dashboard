# Project Dashbord

Simple local trading journal app using:
- Frontend: `TSB_Journal_V3.html` + `css/styles.css`
- Backend API: `api/*.php`
- Database: MySQL (`tsb_journal`)

## Restructured API layout

- `api/config/database.php` - Central database connection function.
- `api/lib/http.php` - Shared JSON response helper.
- `api/db.php` - Backward-compatible bootstrap that provides `$pdo`.
- `api/get_trades.php` - Trades endpoint used by the frontend.

## Run locally

1. Start XAMPP: Apache + MySQL.
2. Ensure MySQL is reachable on port `3307`.
3. Open:
   - `http://localhost/Project%20Dashbord/TSB_Journal_V3.html`

## Notes for development

- Keep frontend calls pointed to `api/get_trades.php`.
- Add future endpoints in `api/` and reuse:
  - `require_once __DIR__ . "/config/database.php";`
  - `require_once __DIR__ . "/lib/http.php";`
