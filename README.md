# East Coast Hospital — IP Census &amp; Discharge Board

Laravel 13 + MySQL + React (JSX via Inertia) rewrite of the hospital's Google Apps Script
spreadsheet board (`../Code.gs` + `../*.html`, master data `../IP Details_new.xlsx`).

Replaces the spreadsheet with a relational database, real accounts, role-based access control,
an audit trail, and database-level guarantees that the sheet could never enforce.

## Stack

| Layer | Choice |
|---|---|
| Framework | Laravel 13.45 (PHP 8.3+, tested on 8.5) |
| Database | MySQL / MariaDB 10.11 (InnoDB) |
| Frontend | React 19 + Inertia 3 + Vite 6 + Bootstrap 5 |
| Auth | Session login (`username` + password), `spatie/laravel-permission` |
| Tests | PHPUnit 12 — 194 feature tests, 1411 assertions |

## What it does

* **Navigation** — a collapsible sidebar: expanded it shows icons plus menu labels, collapsed it shows
  icons only (hover shows the menu name as a tooltip). The toggle sits in the top bar and the choice is
  remembered per browser; the content area widens automatically when the sidebar collapses. A **Back**
  button on the right (just before the profile menu) returns to the previous page on every screen except
  the home dashboard. On phones
  the sidebar becomes an off-canvas drawer with a hamburger button.
* **Patients** — a patient directory with one record per person. Search by name, mobile, UHID / MRN,
  ABHA, OP number or any IP number; each row shows a **visit count** — clicking it lists every IP visit
  (admitted, discharged, bed, consultant, status) with a link to the full admission file — plus when the
  patient was added. The list is ordered by the newest **added** record by default and every sortable
  heading (UHID / MRN, patient, mobile, blood, visits, last admitted, added) can be clicked to re-sort.
  New admissions can pick an existing patient, so readmissions and (future) OP visits share the same
  demographics instead of duplicating them.
* **Home** — live bed census by ward, with unassigned patients shown (the old app silently hid them),
  discharge intimation and room change from the bed tile.
* **Six TV wall boards** — `/tv/sw`, `/tv/tetra`, `/tv/icu-1`, `/tv/icu-2`, `/tv/icu-3`, `/tv/ds-vip`.
  Boards covering several wards (Tetra 1–4, SW + EX, DS + VIP) are shown as one section per ward, in the
  order configured in `config/hospital.php`.
  Full-screen kiosk layout, auto-refresh every 60 s, live clearance timers.
* **Admission Detail** — a fully responsive, **tabbed** admission form:
  1. *Patient details* — "Existing patient?" lookup, then patient, contact, address and the extra
     patient fields;
  2. *Admission details* — identification (IP), admission (speciality, consultant, bed, payment mode,
     date/time) and clinical (diagnosis);
  3. *Referral* — the single place referral details are entered: any number of referral rows, each with
     a type (**self, doctor, secondary doctor, marketing, staff, ambulance or outside doctor**) showing
     only the fields that type needs. The encounter keeps a summary (referral source, source name,
     referring doctor and secondary doctor) filled automatically from the rows; referrals are stored
     against the encounter so OP visits can carry the same kinds;
  4. *Remarks*.
  Tabs mark the ones holding validation errors, and the whole form reflows on mobile. Searchable
  consultant and bed pickers list only vacant beds grouped by ward (the edit screen adds the patient's
  current bed); duplicate IP numbers and occupied beds are refused. Captures the patient identity
  block: UHID / MRN, salutation, mobile / alternate / WhatsApp, email, Aadhaar (masked on screen),
  nationality, date of birth, marital status, blood group, ABHA, relation and full address (country
  defaults to India). Mandatory on **create and edit**: salutation, UHID / MRN, mobile, speciality, address,
  country and payment mode (no pre-selected default); the rest are optional.
* **Admission List** — searchable register of every admission (IP number, UHID / MRN, patient name or
  mobile) with admission-date range, bed, consultant, payment and status filters. The admission dates
  default to the **last 7 days**, are both required, and may span at most **92 days**. It is sorted by
  admission date descending by default, and any column heading (bed, admitted, IP, patient, consultant,
  payment, status) can be clicked to re-sort. Paginated 25 per page.
* **Admission file** — the patient's page uses a tab layout: *Admission details* (which also carries
  the referral rows), *Patient details*, *Bed / Room* (change bed and transfer history),
  *Discharge / Clearances*, and *Remarks*. The clearance tab is a milestone timeline —
  Admitted → Intimated → Summary → Accounts → Pharmacy → Discharged — where intimation is measured from
  admission and every clearance (and the discharge) from the intimation, shown as `2d 3h 15m` when over
  a day and `4h 05m` otherwise, plus total stay and total clearance time.
* **Discharge intimation** (`discharge.initiate`) — requires an assigned room; once intimation starts the
  room is frozen (no room change) until the patient is discharged or the intimation is cancelled.
* **Edit admission** (`admissions.update`) — correct any field of an existing record; if the bed
  changes it is written to the room-change history and the activity log instead of overwriting the
  previous bed silently.
* **Discharge Intimation** — a "Start a discharge intimation" panel (a searchable picker over admitted
  patients by bed, IP number, name or ward) plus two tabs: *Ongoing Discharge Process* (intimated
  patients with their four clearance steps) and *Recently Discharged*. The patient is discharged
  automatically when all four steps (summary committed, summary completed, accounts, pharmacy) are
  stamped.
* **Admission / Discharge reports** — both registers use one **Search** box (IP number, UHID / MRN,
  patient name or mobile). The admission register defaults to the **last 7 days**, requires the admission
  from/to dates, rejects ranges longer than **92 days**, and also filters by bed, consultant and payment.
  It is sorted by admission date descending and its column headings can be clicked to re-sort; it
  downloads the filtered register as a **PDF** (all columns) or CSV.
  The discharge register defaults to the **last 7 days**, requires the discharged from/to dates and
  rejects ranges longer than **93 days**. It shows the time each clearance took (intimation → summary,
  accounts, pharmacy) beneath its timestamp — `2d 3h 15m` above a day, `4h 05m` below — plus the total
  clearance time, and downloads as PDF or CSV.
* **Masters** — separate pages for Wards, Ward Beds, Departments, Specialities, Consultant, Payment
  modes and Marketing Persons (name, mobile, email, WhatsApp, address), plus **Lookup lists** for the
  encounter lists (patient types, price lists, case types, admission/referral sources, patient statuses,
  bed types, pharmacy pay types, identifier types), each with add, edit, a list of active records,
  **Block** (soft delete) and restore. Ward Beds groups the beds into a per-ward accordion (the first ward open,
  the rest collapsed). A ward cannot be blocked while it still has beds, and a bed cannot be blocked
  while a patient occupies it. Lists sort by clicking a column heading. Every change is written to the
  activity log.
* **Branches** — `hospitals` is the branch master; users carry a `hospital_id` and patients, admissions,
  encounters and identifiers are scoped to the signed-in user's hospital. The Users screen lets an
  administrator assign the hospital.
* **Users &amp; Access** — accounts, roles, and an **editable role-permission matrix**: tick what each
  role may do, add roles (optionally cloning an existing one) and add permissions. Changes are saved to
  the database and logged; the `admin` role always keeps every permission, and re-running the seeder no
  longer overwrites edited roles.
* **Activity log** — every admission, bed move, clearance and login, with user, IP and timestamp.

## Roles

| Role | Can do |
|---|---|
| `admin` | Everything |
| `front_desk` | Admit patients, move beds, view reports |
| `ward` | Start discharge, stamp summary clearances, move beds |
| `accounts` | Stamp accounts clearance, reports |
| `pharmacy` | Stamp pharmacy clearance, reports |
| `viewer` | Read-only census and reports |
| `tv` | Wall boards only |

Demo accounts (change before real use):
`admin`, `frontdesk`, `ward`, `accounts`, `pharmacy`, `viewer`, `tv`.
Fresh installs seed every account with `Hospital@2026`; on this installation the admin
password has been changed to `Ech@2026`. Any user can change their own password from the
account menu (top-right → Change password).

## Local setup

```bash
composer install
cp .env.example .env        # then set DB_* and APP_TIMEZONE=Asia/Kolkata
php artisan key:generate
php artisan migrate --seed
npm install
npm run build               # or: npm run dev
```

### Serving

**XAMPP Apache (current setup).** A vhost block marked
`East Coast Hospital Laravel app` at the end of
`D:\xampp85\apache\conf\extra\httpd-vhosts.conf` points `localhost:8080` at
`portal/public`, so the app runs at <http://localhost:8080/login> with no extra process.
`APP_URL` must be `http://localhost:8080`. phpMyAdmin stays at
<http://localhost:8080/phpmyadmin>. To revert: delete that marked block (a timestamped
backup sits beside the file as `httpd-vhosts.conf.bak-*`) and restart Apache.

**Artisan dev server.** `php artisan serve --host=0.0.0.0 --port=8000`, with
`APP_URL=http://127.0.0.1:8000`. Only one of the two should own port 8080/8000 at a time.

### Data import

The legacy workbook is imported by a script, not by hand:

```bash
python tools/import_xlsx.py     # writes database/seeders/data/hospital.json
php artisan db:seed --class=MasterDataSeeder
php artisan db:seed --class=AdmissionSeeder
```

`tools/import_xlsx.py` documents the clean-up it applies: duplicate active IP numbers are skipped
(reported in `hospital.json` → `skipped`), rooms that do not exist in the bed master are imported
as *unassigned* with a remark, payment-mode spellings are normalised, and date + time are merged
into one `DATETIME`.

## Database guarantees

`hospitals` is the branch master; every patient and admission carries `hospital_id`, and the MRN
(`patients.mrn`, unique per hospital) is what the screens label **UHID / MRN**. `patients` holds the
demographics (name, gender, age/DOB with estimated-age fields, address, blood group, VIP/MLC flags),
while `patient_identifiers` stores Aadhaar/ABHA/national IDs encrypted (with a SHA-256 hash for the
uniqueness check), `patient_contacts` holds contacts and `patient_consents` holds SMS consent.

`patient_encounters` is the visit master: every admission now has one IP encounter
(`admissions.encounter_id`), ready for the OP module. `admissions` holds the IP episode (IP number,
consultant, speciality, payment mode, diagnosis, admission type, day care, bed types, expected
discharge, clearance timestamps and statuses). Bed allocation history lives in
`patient_bed_movements`, which records every allocation and move and is the only source of bed
occupancy; it guarantees one current movement per admission and one current patient per bed. Referral
rows belong to the encounter (`referrals.encounter_id`). The old plaintext identity, contact and
referral-morph columns have been removed; identity numbers and contacts are read through the patient
accessors from `patient_identifiers` and `patient_contacts`.

Patient names, MRNs and IP numbers are stored **upper case** and the form uppercases them as they
are typed.
The next OP module is expected to reuse the same `patients` and `patient_encounters` tables.

`admissions` carries a `STORED` generated column, `live_ip`, that collapses to `NULL` once a patient
is discharged. A unique index on it means MySQL itself refuses a second live admission for the same
IP number. Beds and wards are foreign keys, so a room name that does not exist in the bed master
cannot be stored at all.

## Notes for this machine

* XAMPP MySQL listens on **3308** (`mysql/bin/my.ini`), Apache on **8080**.
* `php.ini` has `ext-zip` disabled, so Composer needs `php -d extension=zip …`; the app itself does
  not need it.
* `tools/patch_vendor_writable.php` and `tools/build_manifest.php` are **sandbox workarounds only**
  (the agent sandbox makes `is_writable()` return false; a normal machine does not need them).
* Development helpers: `tools/import_xlsx.py`, `tools/build_brand_assets.py`, `tools/http_check.mjs`,
  `tools/screenshot.mjs`.

## Brand theme

Colours are sampled from `../east-coast-hospitals-logo.png` and applied through CSS custom properties
in `resources/css/app.css`:

| Token | Hex | Use |
|---|---|---|
| Blue | `#0E81C1` | primary actions, occupied beds, "admitted" |
| Teal | `#339B94` | leaf gradient midpoint, discharge in progress |
| Green | `#5DB238` | vacant beds, completed clearances |
| Deep navy | `#052A44` | sidebar (derived from the logo blue) |

`tools/build_brand_assets.py` regenerates `public/images/{logo,logo-white,mark,favicon,apple-touch-icon}.png`
from the logo and prints the sampled palette.

## Testing

```bash
php artisan test --compact
```

The suite runs against MySQL (`ech_test`) so the generated-column constraints are exercised too.
