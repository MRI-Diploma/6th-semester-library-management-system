# Online Library Management System

A PHP and MySQL/MariaDB library management application for managing books, categories, authors, students, and book issues. It includes separate student and administrator interfaces.

## Features

### Student
- Register and log in
- Browse the available book catalog
- Check book availability
- View and update profile information
- Change password
- View issued-book history
- Recover a forgotten password

### Administrator
- Manage books, categories, and authors
- Register and manage students
- Issue and return books
- View issued-book records
- Update and track fine amounts
- Manage administrator passwords

## Technology Stack

- PHP 8+
- MySQL or MariaDB
- PDO database access
- Apache
- HTML, CSS, JavaScript, jQuery, and Bootstrap-compatible assets
- XAMPP or a similar local PHP development environment

The project uses local CSS and JavaScript assets, so it does not require a CDN.

## Project Structure

```text
admin/                  Administrator pages and assets
admin/bookimg/          Uploaded and sample book images
assets/                 Student-facing CSS and JavaScript
database/               Database reset and migration scripts
includes/               Shared PHP configuration and layout files
tests/                  PHP compatibility tests
```

## Getting Started

### 1. Install XAMPP

Install XAMPP and start **Apache** and **MySQL**.

### 2. Place the Project

Copy this repository into the XAMPP web root:

- Windows: `C:\xampp\htdocs\Library-app`
- macOS/Linux: `$XAMPP_ROOT/htdocs/Library-app`

The folder name must match the URL you open in your browser.

### 3. Create the Database

1. Open `http://localhost/phpmyadmin`
2. Choose **Import**
3. Import `database/library.sql`
4. Use the default database name `library`

The SQL file creates the database, tables, and demo records. It replaces existing library tables, so back up important data before importing it.

To upgrade an existing database without replacing all data, import:

```text
database/migrate_password_hash_columns.sql
```

### 4. Configure the Database

The default configuration works with a standard XAMPP installation:

| Setting | Default |
| --- | --- |
| Host | `localhost` |
| Username | `root` |
| Password | Empty |
| Database | `library` |

You can override these values with environment variables:

| Variable | Description |
| --- | --- |
| `DB_HOST` | Database host |
| `DB_USER` | Database username |
| `DB_PASS` | Database password |
| `DB_NAME` | Database name |

Example for PowerShell:

```powershell
$env:DB_HOST = "localhost"
$env:DB_USER = "root"
$env:DB_PASS = ""
$env:DB_NAME = "library"
```

### 5. Run the Application

Open:

- Student interface: `http://localhost/Library-app/`
- Administrator interface: `http://localhost/Library-app/adminlogin.php`

## Demo Accounts

For local testing only:

| Role | Login | Password |
| --- | --- | --- |
| Administrator | `admin` | `admin123` |
| Student | `rakib@example.com` | `student123` |
| Student | `nadia@example.com` | `student123` |

Change all demo credentials before deploying the application.

## File Permissions

Student signup and book image uploads need writable directories on Linux or macOS:

```text
studentid.txt
admin/bookimg/
```

## Running Tests

Run the password compatibility test from the project root:

```bash
php tests/passwords_test.php
```

## Security Notes

- Passwords use PHP `password_hash()` and `password_verify()`.
- Do not use the demo credentials in a public or production environment.
- Configure database credentials through environment variables or secure server configuration.
- Keep database backups, and never import the reset script over production data.

## Additional Documentation

See [README_XAMPP.md](README_XAMPP.md) for XAMPP-specific setup instructions.

<img width="944" height="719" alt="Screenshot 2026-12-21 225629" src="https://github.com/user-attachments/assets/dbe60ce4-8f6f-4664-be19-b5f48bd2d1c7" />

# Author
MD Razowan Islam
