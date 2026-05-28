# ltw13g06

## Pages and proposed navigation process

**Pages:**
- [Homepage](/index.html)
- [Profile](/profile.html)
- [Equipment](/equipmentList.html)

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