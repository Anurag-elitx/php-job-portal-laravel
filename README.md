# HireHub - Advanced Laravel Job Portal

![Laravel](https://img.shields.io/badge/Laravel-12.x-red)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue)
![MySQL](https://img.shields.io/badge/Database-MySQL-orange)
![MVC](https://img.shields.io/badge/Architecture-MVC-green)

HireHub is a professional, full-featured Job Portal Web Application built with **Laravel 12**. It provides a seamless connection between job seekers and recruiters, featuring a modern UI, robust role-based access control, and comprehensive dashboard analytics.

---

## 🚀 Key Features

### For Job Seekers (Users)
- **Smart Job Search:** Filter jobs by category, role, and location.
- **Easy Applications:** One-click applications with resume upload support.
- **Application Tracking:** Real-time status updates (Shortlisted, Hired, etc.).
- **Saved Jobs:** Bookmark interesting opportunities for later.
- **Profile Management:** Detailed profile with expertise and experience tracking.

### For Recruiters (Admins)
- **Job Management:** Create, update, and manage job listings efficiently.
- **Applicant Tracking System (ATS):** Manage candidate applications, update statuses, and add internal notes.
- **Advanced Analytics:** Interactive dashboards with charts for hiring metrics.
- **Role Management:** Fine-grained control over job categories and roles.
- **Notifications:** Stay updated on new applications and system events.

---

## 🛠️ Tech Stack

- **Backend:** Laravel 12 (PHP)
- **Frontend:** Blade Templates, Bootstrap 4, AdminLTE 3
- **Database:** MySQL
- **Real-time:** Laravel Notifications
- **Security:** Built-in Laravel Auth with custom Middleware & Policies

---

## 📂 Project Structure

- `app/` — Core business logic, Controllers, and Models.
- `resources/views/` — Responsive Blade templates and UI components.
- `routes/web.php` — Well-organized web routes with middleware protection.
- `database/` — Migrations for structured data management.
- `public/` — Compiled assets and third-party libraries.

---

## ⚙️ Installation Guide

### 1. Prerequisites
Ensure you have **PHP 8.2+**, **Composer**, and **MySQL** installed.

### 2. Setup
```bash
# Clone the repository
git clone https://github.com/Anurag-elitx/php-job-portal-laravel.git
cd php-job-portal-laravel

# Install dependencies
composer install
npm install && npm run build

# Environment configuration
cp .env.example .env
php artisan key:generate
```

### 3. Database Migration
Update your `.env` with database credentials, then run:
```bash
php artisan migrate --seed
php artisan storage:link
```

### 4. Launch
```bash
php artisan serve
```
Visit `http://127.0.0.1:8000` to explore HireHub.

---

## 👨‍💻 Developer
**Anurag-elitx**  
Full Stack Developer | Laravel Enthusiast  

GitHub: [Anurag-elitx](https://github.com/Anurag-elitx)

---

> [!TIP]
> This project is designed for scalability and clean code architecture. Feel free to contribute or star the repo if you find it useful!

