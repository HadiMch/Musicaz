[![PHP syntax checks](https://github.com/HadiMch/Musicaz/actions/workflows/php-lint.yml/badge.svg?branch=main)](https://github.com/HadiMch/Musicaz/actions/workflows/php-lint.yml)

# Musicaz — Music Website

A PHP-based academic web application with account registration and login, music-content pages,
and an administrator area.

## Features

- User registration and login
- Password hashing for new accounts, with legacy plaintext-password upgrade after successful login
- Administrator-only dashboard access
- Account listings that never display stored password values
- Music content pages
- Session logout and cookie clearing

## Technology

- PHP
- MySQL / MariaDB
- HTML, CSS, JavaScript and Bootstrap

## Run Locally

1. Install PHP, MySQL or MariaDB, and a local web server such as XAMPP.
2. Create a database named `authen` and the `login` and `feedback` tables expected by the application.
3. Run [the password-column migration](database/migrations/001_password_hashes.sql) before deploying the updated PHP handlers. The `login.password` column must be `VARCHAR(255)`.
4. Configure the database using environment variables:
   - `MUSICAZ_DB_HOST` (defaults to `localhost`)
   - `MUSICAZ_DB_USER` (defaults to `root`)
   - `MUSICAZ_DB_PASSWORD` (defaults to an empty local-development password)
   - `MUSICAZ_DB_NAME` (defaults to `authen`)
5. Place the repository in the web server document root and open `src/html/index.html`.
6. Create or promote an administrator account directly in the database using a password hash. New public registrations are assigned the normal-user category.

## Security and Limitations

This is an academic demonstration, not a production-ready authentication system. Registration and login now use prepared statements, new passwords are stored with PHP `password_hash()`, legacy plaintext passwords are upgraded after a successful login, and the admin page requires an administrator session. Apply the database migration before using the updated authentication code.

The old password-reset form did not verify account ownership. Its endpoint is intentionally disabled until a secure, email-verified, single-use reset-token flow is implemented. The static home page is not currently protected by server-side session authorization, and the authentication forms still need CSRF protection, login throttling, and runtime integration tests. The SQL migration must be applied before using the updated password handlers. Configure HTTPS and a least-privilege database account before any shared or hosted deployment.

## Verification

GitHub Actions runs PHP 8.3 syntax checks across the `src/` PHP files on pushes and pull requests. The latest recorded syntax-check run passed. CI does not execute the application against a live MySQL database or provide end-to-end browser testing.

## Project Structure

- `src/html/` — browser pages
- `src/php/` — server-side handlers
- `src/css/` — stylesheets
- `src/js/` — client-side behavior
- `database/migrations/` — database upgrade scripts
- `Assets/` — image assets

## Author

**Hadi Mcheimech** — [GitHub](https://github.com/HadiMch) · [LinkedIn](https://www.linkedin.com/in/hadi-mcheimech-a23791309)
