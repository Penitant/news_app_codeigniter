# Ducky News (CodeIgniter 4)

A simple tech news web application built with CodeIgniter 4, Bootstrap 5, and MySQL.

## Setup

1. Install PHP dependencies:
   ```bash
   composer install
   ```
2. Import `database.sql` into MySQL (creates the `ducky` database and sample articles).
3. Update database credentials in `app/Config/Database.php` (or copy `env` to `.env`) if your MySQL user/password differs from `root` with no password.
4. Start the development server:
   ```bash
   php spark serve
   ```
5. Open `http://localhost:8080` in your browser.
