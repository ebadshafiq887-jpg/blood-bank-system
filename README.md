# Online Blood Bank System

Final-year project — The Islamia University of Bahawalpur, Department of Software Engineering.

A web-based platform that lets patients search for blood donors by city and blood group, donors manage their availability, and admins oversee the donor base and blood requests.

## Tech stack

- **PHP 8.5** (built-in dev server)
- **SQLite** (file-based; zero install)
- **HTML5 + CSS3 + vanilla JS**

> The original SRS specified MySQL. The code uses PDO so switching back to MySQL is a one-line change in `includes/db.php` — just point the DSN at MySQL and run `database.sql`.

## Quick start

```bash
bash run.sh
```

Then open <http://localhost:8000>.

The script seeds the DB on first run with a default admin and six demo donors.

| Login        | Email                       | Password    |
|--------------|-----------------------------|-------------|
| Admin        | `admin@bloodbank.com`       | `admin123`  |
| Demo donor   | `ali@example.com` (or sara/bilal/ayesha/usman/hira) | `donor123` |

## Modules (per SRS/SDD)

- **Public** — home page with donor search by city + blood group, blood-info page, blood-tips page, blood-request form
- **Donor** — registration, login, edit profile, availability toggle, password change
- **Admin** — dashboard, manage donors (view/edit/delete/toggle availability), add donors, manage blood requests (pending / fulfilled / cancelled)

## Security

- All DB access via **PDO prepared statements** — no SQL injection
- **CSRF tokens** on every POST form
- **bcrypt** password hashing (`password_hash` + `password_verify`)
- **Session regeneration** on login
- ENUM/status fields validated server-side
- Destructive actions (delete, toggle) use POST + CSRF, never GET

## Project structure

```
blood_bank/
├── index.php              # public home + donor search
├── login.php              # unified donor/admin login
├── register.php           # donor signup
├── edit_profile.php       # donor self-service
├── blood_info.php         # SRS §2.2.5
├── blood_tips.php         # SRS §2.2.6
├── request_blood.php      # public blood-request form
├── logout.php
├── includes/
│   ├── db.php             # PDO connection, auto-init schema
│   ├── schema.php         # CREATE TABLEs
│   ├── auth.php           # session + CSRF helpers
│   ├── navbar.php
│   └── footer.php
├── admin/
│   ├── dashboard.php
│   ├── donors.php         # list / search / toggle / delete
│   ├── edit_donor.php
│   ├── add_donor.php
│   ├── requests.php       # blood requests management
│   ├── sidebar.php
│   ├── login.php          # redirects to /login.php?mode=admin
│   └── logout.php
├── css/style.css
├── data/                  # SQLite DB lives here (gitignored)
├── database.sql           # original MySQL schema (kept for reference)
├── seed.php               # seed default admin + demo donors
└── run.sh                 # dev server launcher
```

## Authors

- Faizan Shafiq — F22BSEEN1M01210
- Ebad Shafiq   — F22BSEEN1M01154
- Swaiz Anjum   — F22BSEEN1M01124

Supervisor: Dr. Ishrat Hayat
Session: 2022–2026
