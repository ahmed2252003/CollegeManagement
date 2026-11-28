# College Management System

A web-based College Student Management System built with Laravel 13, PHP 8.4, MySQL/MariaDB, Bootstrap 5, and Blade.

## Features

- **Admin Authentication:** Secure administrator login, logout, and protected routes.
- **Dashboard:** Overview of students, courses, departments, and enrollments.
- **Student Management:** Create, view, update, search, and manage student records.
- **Department Management:** Manage academic departments.
- **Course Management:** Manage courses and their department associations.
- **Enrollment Management:** Manage student course enrollments, semesters, academic years, and statuses.
- **Reports & Analytics:** Statistics, filters, charts, and CSV exports.
- **Access Control:** Administrator-only access to protected modules.
- **Automated Tests:** Feature and unit tests for application functionality.

## Technology Stack

- Laravel 13
- PHP 8.4+
- MySQL / MariaDB
- Bootstrap 5
- Blade Templates
- JavaScript
- Vite
- PHPUnit

## Requirements

- PHP 8.4 or newer
- Composer
- Node.js and npm
- MySQL or MariaDB
- XAMPP or another compatible local development environment

## Installation

Clone the repository:

```bash
git clone https://github.com/ahmed2252003/CollegeManagement.git
cd CollegeManagement
```

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create your environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=college_management
DB_USERNAME=root
DB_PASSWORD=
```

Create the `college_management` database in phpMyAdmin or MySQL.

Run migrations and seed the database:

```bash
php artisan migrate --seed
```

Build frontend assets:

```bash
npm run build
```

Start the development server:

```bash
php artisan serve
```

Open:

http://127.0.0.1:8000

## Administrator Account

Create an administrator account using Laravel Tinker:

```bash
php artisan tinker
```

```php
$admin = new \App\Models\User();
$admin->name = 'College Administrator';
$admin->email = 'admin@college.local';
$admin->password = \Illuminate\Support\Facades\Hash::make('YOUR_PRIVATE_PASSWORD');
$admin->is_admin = true;
$admin->save();
```

Replace the example password with a strong private password.

Login:

http://127.0.0.1:8000/login

Do not commit real passwords, `.env` files, or application secrets.

## Running Tests

Run the automated test suite:

```bash
php artisan test
```

## CSV Reports

Administrators can access reports and export filtered student and enrollment data from the Reports section.

## Security Notes

- The `.env` file is excluded from Git.
- Dependencies and generated files are excluded.
- Protected routes require administrator authorization.
- Login attempts are rate-limited.
- CSV exports include protection against spreadsheet formula injection.

## License

This project is currently maintained as an educational/software development project. Specify a license before permitting reuse or redistribution.
