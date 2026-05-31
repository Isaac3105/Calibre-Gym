# ltw13g06

## Project layout (Chinook-style)

- **`templates/`** — View layer: `common.tpl.php` (document shell: `drawHtmlHead`, `drawPageStart`, `drawPageEnd`) plus one `*.tpl.php` per screen with a `draw…()` function (same idea as Chinook’s `drawHeader` / page templates).
- **`actions/`** — POST-only handlers (login, signup, enroll, admin actions, etc.), equivalent to Chinook’s `actions/` folder (formerly `php/`).
- **`pages/`** — Public entry scripts (Chinook-style). The repository root [`index.php`](index.php) only redirects to `pages/index.php`.
- **Entry scripts** — Each `pages/*.php` file loads [`includes/bootstrap_pages.php`](includes/bootstrap_pages.php) (sets `LTW_WEB_PREFIX` and loads [`utils/Session.php`](utils/Session.php)), then orchestrates DB/session logic and calls the appropriate `draw…()` from a template. URLs in HTML use `ltw_web_prefix()` / `ltw_web_asset()` from [`templates/common.tpl.php`](templates/common.tpl.php) so links to `actions/`, `api/`, `css/`, and `js/` resolve correctly from under `pages/`.

## Pages and proposed navigation process

**Pages:**
- [Homepage](/pages/index.php) (or open `/` — redirects to the homepage)
- [Profile](/pages/profile.php)
- [Equipment](/pages/equipmentList_pov.php)

**Proposed navigation:**
1. Start at Homepage and click "Train" at the page header to go to **Equipment** page
2. At **Equipment** page click the user photo at the page header to go to **Profile** page
3. **Profile**

## Features

**All users:**
- [x] Register a new account.
- [x] Log in and out.
- [x] Edit their profile, including name, username, password, and profile photo.

**Members:**
- [x] Browse the schedule of available fitness classes, filtering by type, trainer, day, or time.
- [x] Enroll in and cancel enrollment from upcoming classes, subject to capacity limits.
- [x] View trainer profiles, including their specializations and the classes they teach.
- [x] Check the current availability of equipment in the main training area.
- [x] Leave ratings and reviews for classes they have attended.

**Trainers:**
- [x] Manage their public profile, including bio, specializations, and certifications.
- [x] View the roster of members enrolled in their classes.
- [x] Track and manage their assigned class schedule.

**Admins:**
- [x] Manage members and trainers (create, update, and deactivate accounts).
- [x] Manage the class catalog (create, edit, and remove classes) and assign trainers to them.
- [x] Manage equipment in the main training area (add, update availability status, and remove items).
- [x] Elevate a user to admin status.
- [x] Oversee and ensure the smooth operation of the entire system.

**Extra:**
- [x] Membership plans subscription and update.
- [x] Equipment reservation system (with concurrent reservation limits based on user plan).
- [x] Account creation request queue (requires admin approval/rejection for new signups if trainer or admin).

## Security & Hardening

The application is hardened against major security vulnerabilities:

- **SQL Injection Prevention:** All dynamic queries, including search operations and database mutations, are secured using prepared statements with PDO.
- **CSRF Protection:**
  - Anti-forgery tokens are automatically initialized in user sessions.
  - Exposed via global meta tags to AJAX contexts.
  - Injected into all state-changing HTML forms.
  - Sent via `X-CSRF-Token` headers for backend API and dynamic endpoint verification.
  - Validated inside all state-changing POST handlers (`actions/` and `api/`).
- **XSS Mitigation:** 
  - Dynamic client-side components utilize a custom HTML entity escaper (`escapeHtml`) to sanitize dynamic attribute updates and prevent DOM-based XSS.
  - Server-side templates use `htmlspecialchars` for escaping database outputs.
- **Secure Password Storage:** Secure hashing using bcrypt (`PASSWORD_BCRYPT`) for user passwords.

## Running

Initialize the SQLite database (required after clone; `gym.sqlite` is not committed):

    ./database/reset_db.sh

Then start the built-in server from the project root:

    php -S localhost:9000

## Credentials

- **Admin:** `admin1` / `admin123`
- **Trainer:** `lucas_j` / `trainer2` (or `matildemonteiroo_` / `trainer1`)
- **Member:** `carla_m` / `member12` (or `diogo_m` / `member34`)