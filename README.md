# OE — Online Exam

A PHP online exam / question-bank management system with an RTL Persian admin dashboard theme.

## Description

OE is an exam and question-bank management system. Administrators manage
subjects, categories, departments/divisions, and a bank of multiple-choice
questions, then assemble exams for users to take; users log in, take an
exam, and see their results. The admin UI uses an RTL (right-to-left)
Persian/Dari ("Farsi") Bootstrap admin-theme asset bundle.

## Tech Stack

- Plain PHP (procedural) with the `mysqli` extension for MySQL access
- MySQL/MariaDB
- Bootstrap-based RTL admin dashboard theme (`build/`, `vendors/`), with
  jQuery, DataTables, Chart.js and related front-end libraries bundled
  under `vendors/`
- Server-rendered pages (`public/*.php`) with shared `header.php` /
  `footer.php` includes

## Features

- **Question bank** — add/manage multiple-choice questions, organized by
  subject and category (`addQuestion.php`, `subjectsManagment.php`,
  `categoriesManagment.php`).
- **Exams** — create and manage exams, start/take a quiz, and track
  question counts (`examsManagment.php`, `startQuiz.php`,
  `countquestion.php`).
- **Results** — record and review user results and answers
  (`results.php`, `resultsList.php`, `resultUser.php`, `saveChoice.php`).
- **Organizational structure** — manage departments and divisions used to
  group users and questions (`departmentsManagment.php`,
  `deputiesManagment.php`).
- **User management & auth** — registration, login/logout, session
  handling, and admin rules (`register.php`, `login.php`, `logout.php`,
  `auth.php`, `adminRule.php`, `expireSession.php`).

## Architecture

- `public/` — all PHP entry points/pages, plus `config.php` (database
  connection) and `test1.sql` (database schema + seed data).
- `build/` and `vendors/` — compiled and third-party front-end assets for
  the Bootstrap-based RTL admin theme.
- `src/` — source Sass/JS used to build the theme assets in `build/`.

## Getting Started

### Prerequisites

- PHP 7.x with the `mysqli` extension
- MySQL/MariaDB
- A web server (Apache/Nginx) or PHP's built-in server

### Installation

```bash
git clone <repo-url>
cd OE
```

Create a database and import the schema/seed data:

```bash
mysql -u <your-user> -p <your-database> < public/test1.sql
```

Update `public/config.php` with your own database connection details (see
Configuration below), then serve the `public/` directory, e.g.:

```bash
php -S localhost:8000 -t public
```

## Configuration

`public/config.php` holds the database connection settings
(`$dbUser`, `$dbPass`, `$dbHost`, `$dbDatabase`). These are now
**placeholders** (`<DB_USER>`, `<DB_PASSWORD>`, `<DB_HOST>`,
`<DB_DATABASE>`) — fill in your own local MySQL credentials before running
the app.

**Sample data note:** `public/test1.sql` is a database dump used for local
setup/demo purposes. The organizational department and division names in
its seed data have been anonymized (e.g. "Department A", "Division B") —
the original dump referenced real-looking organizational names, which have
been replaced with generic placeholders. Dummy test accounts in the dump
are left as-is.

## Project Context

This is a portfolio project demonstrating a classic PHP + MySQLi web
application with a question-bank/exam workflow and an RTL admin dashboard
theme.

## Author

Sayed Abdul Azeem Zahed
