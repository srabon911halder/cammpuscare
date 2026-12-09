# CampusCare — Smart Campus Complaint & Maintenance Management System

A role-based **Laravel 12** web application that streamlines campus facility maintenance from student complaint submission to assignment, repair tracking, completion photo verification, notifications, and administrative analytics.

---

## Features

### Student Module
- Self-registration and login (new registrations are restricted to the `student` role)
- Submit maintenance complaints with category, campus location, description, and optional photo (`.jpg`, `.jpeg`, `.png`, `.webp`, max 5 MB)
- Unique tracking code generated per complaint (`CC-YYMMDD-XXXXX`)
- Personalized dashboard with complaint counts, recent activity feed, and unread database notifications
- Dynamic, timestamped **Tracking Timeline** powered by `complaint_status_histories`
- View both original complaint photos and staff completion photos via authorized routes
- Submit a 1–5 star rating and feedback comment after resolution

### Maintenance Staff Module
- View and filter assigned tasks (`Assigned`, `In Progress`, `Resolved`, `Closed`)
- Update task status (`In Progress` → `Resolved`) with work remarks, completion notes, and completion photo uploads
- Personalized dashboard with task metrics and recent task updates

### Administrator Module
- Manage complaints with 7-criteria search and filtering (ID/title, status, category, priority, assigned staff, and submission date range)
- Assign active maintenance staff and priority (`Low`, `Normal`, `High`, `Urgent`), reject invalid complaints with a reason, or close resolved tickets
- Strict status transition enforcement (`Pending → Assigned → In Progress → Resolved → Closed`, or `Rejected`)
- Create, edit, activate, and deactivate maintenance staff accounts (inactive staff cannot log in or receive assignments)
- Create, edit, activate/deactivate, and safely delete categories (categories with existing complaints cannot be deleted)
- Analytics dashboard and **Reports** page with Chart.js visualizations (Status, Category, Priority), resolution rate, average resolution time, student rating average, and staff workload table

---

## Tech Stack

- **Backend:** Laravel 12 (PHP 8.2+)
- **Database:** SQLite (default) or MySQL (XAMPP)
- **Frontend:** Blade Templates, Bootstrap 5.3.3, Chart.js 4.4.4
- **Authentication & Authorization:** Laravel Session Auth + custom `RoleMiddleware` (`admin`, `staff`, `student`) + active-account checks
- **Notifications:** Laravel Database Notifications (`ComplaintStatusUpdated`), with `toMail()` ready for SMTP

---

## Local Setup (XAMPP / Windows)

### 1. Clone the Repository
```bash
git clone https://github.com/<your-username>/<your-repo-name>.git
cd <your-repo-name>
```

### 2. Install Dependencies & Configure Environment
```bash
composer install
cp .env.example .env
php artisan key:generate
```
*(On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.)*

### 3. Configure Database

#### Option A: MySQL (XAMPP)
1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin` and create a database named `campuscare`.
3. Update `.env`:
   ```env
   APP_NAME=CampusCare
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=campuscare
   DB_USERNAME=root
   DB_PASSWORD=
   ```

#### Option B: SQLite
1. Keep `DB_CONNECTION=sqlite` in `.env`.
2. Create the database file if it does not exist:
   ```bash
   type nul > database\database.sqlite
   ```

### 4. Run Migrations, Seed Demo Data & Start Server
```bash
php artisan migrate:fresh --seed
php artisan serve
```
Open **`http://127.0.0.1:8000`** in your browser.

---

## Demo Accounts (Non-Production Only)

`DatabaseSeeder` creates demo accounts only when `APP_ENV` is not `production` (password for all accounts: **`password`**):

| Role | Email |
| --- | --- |
| **Admin** | `admin@campuscare.test` |
| **Maintenance Staff** | `staff@campuscare.test` |
| **Student** | `student@campuscare.test` |

---

## Enabling Email Notifications (Optional)

Dashboard notifications work out of the box via the `notifications` table. To also send emails:
1. Configure `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, and `MAIL_FROM_ADDRESS` in `.env`.
2. In `app/Notifications/ComplaintStatusUpdated.php`, update `via()` to return `['database', 'mail']`.

---

## License

This project is open-source under the [MIT License](https://www.google.com/search?q=https%3A%2F%2Fopensource.org%2Flicenses%2FMIT).
