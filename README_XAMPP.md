# Online Library Management System (XAMPP Ready)

This project was verified with PHP 8.3, Apache 2.4, and MariaDB 10.11 (included in XAMPP). It uses PDO and is compatible with current MySQL/MariaDB releases.

## Quick XAMPP Setup
1. Copy the `library-app` folder into `C:\xampp\htdocs\` (Windows) or `/opt/lampp/htdocs/` (Linux) or `/Applications/XAMPP/htdocs/` (macOS).
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Click **Import** -> choose `library-app/database/library.sql` -> click **Go / Import**.
   - This is a demo reset script: it drops and recreates the six tables in the `library` database, then loads sample records. Back up any existing library data before importing.
5. Open `http://localhost/library-app/` in your browser.

## Existing Database Upgrade
- To preserve existing data, run `database/migrate_password_hash_columns.sql` in phpMyAdmin instead of re-importing `library.sql`.
- Passwords use PHP `password_hash()` and `password_verify()` compatibility APIs.
- Configure database connection values with `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` environment variables if your XAMPP credentials differ from the local defaults.

## Demo Login Credentials (Local Lab Testing)
- **Admin Login** (`http://localhost/library-app/adminlogin.php`)
  - Username: `admin`
  - Password: `admin123`
- **Student Login** (`http://localhost/library-app/`)
  - Email: `rakib@example.com` | Password: `student123` (Active, Student ID: `SID001`)
  - Email: `nadia@example.com` | Password: `student123` (Active, Student ID: `SID002`)
  - Email: `tanvir@example.com` (Blocked — good for demonstrating blocked-student validation!)

## Database Config (`includes/config.php`)
- `DB_HOST`: `localhost`
- `DB_USER`: `root`
- `DB_PASS`: `` (empty — default in XAMPP)
- `DB_NAME`: `library`
- `admin/includes/config.php` reuses this shared connection configuration.

Note: On macOS/Linux, ensure `studentid.txt` and `admin/bookimg/` are writable by Apache so student signup and book image uploads work smoothly.

The local assets under `assets/` and `admin/assets/` are lightweight project-owned offline styles/scripts. They provide Bootstrap-compatible markup, a small DOM/AJAX helper, and table filtering for the demo without a CDN or internet access.
