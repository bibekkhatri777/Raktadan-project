# Nepal Raktadaan — Blood Donation Management System

A small HTML/CSS/PHP + MySQL system for connecting people who need blood
with registered donors in Nepal, with an admin panel to approve donors,
record donations, and issue verifiable certificates.

## What it does

- **Search** — anyone picks a blood group and a district and sees a list
  of approved donors with name, phone number, and how many times they've
  donated. Donors who gave blood in the last 90 days are marked "resting"
  so people know to try someone else first.
- **Donor registration** — anyone can submit a request with their photo,
  name, phone, address, district, blood group, and (optional) age. New
  requests are held as "pending" until an admin approves them.
- **Admin panel** — approve/reject donor requests, see the full approved
  roster, and record a donation for any approved donor.
- **Certificates** — recording a donation automatically generates a
  numbered certificate (`NBDC-YYYY-000123`), printable to PDF, which
  anyone can look up and verify at any time.

## Requirements

- PHP 8.0+ with the `pdo_mysql` and `fileinfo` extensions
- MySQL or MariaDB
- A web server (Apache/Nginx) or PHP's built-in server for testing

## Setup

1. **Create the database.**
   ```bash
   mysql -u root -p < schema.sql
   ```
   This creates the `blood_donation` database, its tables, and a default
   admin account:
   - Username: `admin`
   - Password: `bloodadmin123`

   **Change this password after your first login** — there's no in-app
   password screen yet, so generate a new hash and update the row directly:
   ```bash
   php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT);"
   ```
   then `UPDATE admins SET password_hash = '...' WHERE username = 'admin';`

2. **Set your database credentials** in `includes/config.php`
   (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).

3. **Make `uploads/` writable** by the web server:
   ```bash
   chmod 755 uploads
   ```

4. **Run it.** For local testing:
   ```bash
   php -S localhost:8000
   ```
   Then open `http://localhost:8000`. For real hosting, point your web
   server's document root at this folder.

## Project structure

```
index.php              Home page + search form
search.php              Search results
donate.php               Donor registration form
thankyou.php              Confirmation page
verify_certificate.php     Public certificate lookup
cert.php                    Printable certificate
admin/
  login.php                 Admin sign-in
  logout.php
  dashboard.php               Pending requests, donor roster, certificates
  approve.php                  Approve/reject handler
  record_donation.php           Record a donation → generates certificate
includes/
  config.php                     DB connection + helpers
  districts.php                    Nepal's 77 districts, by province
  header.php / footer.php
css/style.css              All styling
uploads/                     Donor photos (kept out of version control)
schema.sql               Database schema + default admin
```

## Notes on the design

The theme pulls from Nepal's flag (crimson + navy, and the double-pennant
silhouette used as a page divider) and blood-drop shapes (the logo mark,
the teardrop-shaped search card, and the certificate's red/navy double
border). Fonts are 'Yatra One' for headings and 'Hind' for body text,
loaded from Google Fonts.

## Security notes

- Admin passwords are hashed with `password_hash()`/`password_verify()`.
- All database queries use prepared statements.
- Uploaded photos are renamed to random filenames, checked by real MIME
  type (not just file extension), and the `uploads/` folder has an
  `.htaccess` that blocks PHP execution even if something malicious
  slips through.
- All user-supplied output is escaped with `htmlspecialchars()` via the
  `h()` helper.

## Ideas for extending it

- Add a change-password screen for admins.
- Let donors edit or withdraw their own listing (e.g. via a link emailed/
  texted to them).
- SMS notifications to nearby donors when a search comes up empty.
- Pagination once the donor list grows large.
