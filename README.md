# Laboratory Sample Tracker

A PHP web application for recording, managing, and tracking laboratory samples.

## Features

- **Authentication:** User sign-in (`login.php`), sign-out (`logout.php`), password generation/setup (`makepassword.php`), and a profile page (`dashboard/profile.php`).
- **Sample Management (CRUD):**
  - **Read / View:** Browse and inspect sample records (`index.php` and `view.php`).
  - **Create:** Add new samples (`insert.php`).
  - **Update:** Edit existing records (`edit.php` and `update.php`).
  - **Delete:** Remove records (`delete.php`).
- **Shared Layout:** Reusable header and footer templates (`includes/header.php` and `includes/footer.php`).

## Project Structure

```text
Laboratory Sample Tracker/
├── assets/
│   ├── font/
│   └── img/
│       └── parallax.jpg
├── css/
│   ├── project.css
│   └── style.css
├── dashboard/
│   └── profile.php
├── db/
│   ├── config.php          # Database connection settings
│   └── database.sql        # Database schema and initial SQL setup
├── includes/
│   ├── footer.php
│   └── header.php
├── delete.php              # Delete a sample record
├── edit.php                # Edit sample form
├── index.php               # Main entry point / sample listing
├── insert.php              # Insert a new sample
├── javascript.js           # Client-side scripts
├── login.php               # Authentication page
├── logout.php              # End user session
├── makepassword.php        # Password helper script
├── update.php              # Persist sample updates
└── view.php                # Sample detail view
```

## Tech Stack

- **Backend:** PHP
- **Database:** SQL (MySQL / MariaDB compatible with `database.sql`)
- **Frontend:** HTML, CSS (`style.css`, `project.css`), JavaScript (`javascript.js`)

## Installation & Setup

1. **Place the project files:**
   Copy the `Laboratory Sample Tracker` directory into your local web server's document root (for example, `htdocs` in XAMPP).

2. **Create the database:**
   - Create a new database (for example, via phpMyAdmin).
   - Import `db/database.sql` to create the required tables.

3. **Configure database credentials:**
   Update `db/config.php` with your host, database name, username, and password.

4. **Create a password (optional):**
   Use `makepassword.php` if you need to generate or configure a user password.

5. **Run the app:**
   Open your browser and navigate to:
   ```text
   http://localhost/Laboratory%20Sample%20Tracker/
   ```
````[cite: 1]

