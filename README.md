# eBuddy College E-Library

## Requirements
- PHP 8.0+ with mysqli and fileinfo extensions
- MySQL 8.0+ or compatible MariaDB
- Apache (XAMPP is supported)

## Setup
1. Copy the `cl` folder into your XAMPP `htdocs` directory.
2. Start Apache and MySQL.
3. Import `database/schema.sql` into MySQL (phpMyAdmin or MySQL CLI).
4. Check `db_connect.php` and adjust DB_HOST, DB_NAME, DB_USER, DB_PASS and DB_PORT if required.
5. Open `http://localhost/cl/home.php`.

## Default administrator
- Email: `admin@example.com`
- Password: `admin`

The default password is intentionally provided to match the project requirement. Change it before deploying the site publicly. The database stores a password hash, not plaintext.

## Authentication and navigation
- The Login / Sign Up page has no role-selection screen.
- Admin credentials authenticate against the `admin` table and open `admin_dashboard.php`.
- Student credentials authenticate against `students` and open `student_dashboard.php`.
- Student sign-up creates a student record, signs the student in and opens the student dashboard.
- Shared navigation changes based on the authenticated session role.
- Admin-only and student-only pages enforce server-side role checks.

## Database
The canonical schema is `database/schema.sql`. It defines `students`, `admin`, `materials`, `courses` and `feedback` once each, with consistent column definitions and indexes. For a new installation, import `database/schema.sql`. If you already have the earlier `cld` database, back it up first and run `database/migrate_legacy.sql` to add the missing columns and reconcile the old feedback fields. Do not drop the existing database unless you have exported a backup.

## File organization
- `css/`: stylesheets
- `js/`: browser scripts
- `includes/`: shared authentication, navigation and footer
- `assets/`: brand assets
- `database/`: canonical SQL schema
- `uploads/`: uploaded PDF materials
