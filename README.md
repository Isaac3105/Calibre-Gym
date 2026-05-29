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
- [ ] Register a new account.
- [ ] Log in and out.
- [ ] Edit their profile, including name, username, password, and profile photo.

**Members:**
- [ ] Browse the schedule of available fitness classes, filtering by type, trainer, day, or time.
- [ ] Enroll in and cancel enrollment from upcoming classes, subject to capacity limits.
- [ ] View trainer profiles, including their specializations and the classes they teach.
- [ ] Check the current availability of equipment in the main training area.
- [ ] Leave ratings and reviews for classes they have attended.

**Trainers:**
- [ ] Manage their public profile, including bio, specializations, and certifications.
- [ ] View the roster of members enrolled in their classes.
- [ ] Track and manage their assigned class schedule.

**Admins:**
- [ ] Manage members and trainers (create, update, and deactivate accounts).
- [ ] Manage the class catalog (create, edit, and remove classes) and assign trainers to them.
- [ ] Manage equipment in the main training area (add, update availability status, and remove items).
- [ ] Elevate a user to admin status.
- [ ] Oversee and ensure the smooth operation of the entire system.

**Extra:**
- [ ] Something extra (e.g., personal training bookings, membership plans, waitlist, ...).

## Running

Initialize the SQLite database (required after clone; `gym.sqlite` is not committed):

    ./database/reset_db.sh

Then start the built-in server from the project root:

    php -S localhost:9000

## Credentials

- admin/p4s5w0rd
- member/1234
- trainer/1234