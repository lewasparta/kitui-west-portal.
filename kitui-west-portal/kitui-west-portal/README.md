# Kitui West Constituency Development & Public Participation Portal

A professional government transparency and citizen engagement portal for the Office of the Member of Parliament (MP), Kitui West Constituency, Kenya.

Built with **PHP 8+, MySQL (PDO), MVC architecture, Bootstrap 5, Chart.js**.

## Features
- Public portal: MP profile & message, projects (search/filter by year, ward, category, status), before/after photo galleries, GPS coordinates, financial transparency archives, bursary records (searchable + original .xlsx download), ward statistics, MP activities, public comments (admin-moderated), WhatsApp & phone contact buttons.
- Admin panel: secure login, dashboard with Chart.js (budget distribution, ward comparison, project completion), full CRUD for all modules, comment moderation, document management, bursary Excel upload (original file preserved, view-only for citizens; CSV import to database), report generation (printable PDF via browser + Excel export), database & file backup/restore, activity logs, English/Kiswahili language switch.
- Security: password hashing (bcrypt), prepared statements everywhere, CSRF tokens on all forms, secure sessions (httponly, samesite, regeneration), file upload validation (type + size + random names), admin activity logging.

## Requirements
- PHP 8.0+ with PDO MySQL, mbstring, fileinfo, zip extensions
- MySQL 5.7+ / MariaDB 10.3+
- Apache with mod_rewrite (or Nginx equivalent)

## Installation
1. Create a MySQL database, e.g. `kitui_west_portal`.
2. Import `database/schema.sql` (creates all tables + seed data: wards, financial years, categories, default admin).
3. Edit `app/config/config.php` with your database credentials and BASE_URL.
4. Point your web server document root to the `public/` folder (or place the whole folder in htdocs and browse to `/kitui-west-portal/public`).
5. Ensure `public/uploads/` and `storage/backups/` are writable by the web server:
   `chmod -R 775 public/uploads storage/backups`
6. Login to the admin panel at `/index.php?r=admin/login`
   - **Username:** `admin`
   - **Password:** `Admin@2025`
   - Change this password immediately (Admin > Settings).

## Bursary Excel uploads
- Upload the original `.xlsx` workbook — it is stored unmodified, downloadable by citizens, and never editable online.
- To populate the searchable bursary database, also upload a CSV export of the same workbook (columns: financial_year, ward, student_name, institution, admission_no, category, amount, approval_date). This avoids heavyweight spreadsheet-parsing dependencies while preserving the original workbook exactly as required.

## Reports
- Development reports render as print-optimized pages — use the browser "Print > Save as PDF" button provided.
- Excel export downloads the report tables as an Excel-compatible file.

## Backups
- Admin > Backups: one-click database backup (pure-PHP SQL dump) and uploads folder backup (ZIP). Backups can be downloaded or restored.

## Default structure
```
public/          web root (index.php front controller, assets, uploads)
app/config       configuration
app/core         Database, Router, Controller, Auth, CSRF, Lang, Upload, Logger
app/controllers  public + admin controllers
app/models       PDO models
app/views        Bootstrap 5 views (public + admin)
app/lang         en.php / sw.php translations
database/        schema.sql
storage/backups  generated backups
```
