# WordPress Headless Voting System (Laravel + WordPress)

This project demonstrates a secure, scalable full-stack application using **WordPress as a headless CMS** and **Laravel as the frontend**.  
It includes a complete **authenticated voting system** with per-user vote state management.

---

## 🧩 Architecture Overview

- **WordPress**
  - Manages posts/content
  - Stores aggregated vote counts (`_upvotes`, `_downvotes`)
  - Exposes custom REST API endpoints
  - Uses object caching for performance

- **Laravel**
  - Handles user authentication
  - Displays posts via WordPress REST API
  - Enforces three-state voting logic per user
  - Communicates securely with WordPress API

---

## 🚀 Features

- Headless WordPress backend
- Laravel frontend with Breeze authentication
- Upvote / Downvote system
- Three voting states per user:
  - Upvoted
  - Downvoted
  - No vote
- Vote toggle & switch logic
- Secure AJAX voting
- WordPress admin dashboard with sortable vote table
- API key–secured server-to-server communication

---

## 🛠️ Setup Instructions

### 1️⃣ Laravel Setup

```bash
git clone <laravel-repo-url>
cd laravel
composer install
npm install
cp .env.example .env


## Update .env
DB_DATABASE=runcloud_laravel
DB_USERNAME=root
DB_PASSWORD=

## Run migrations & seed admin user:
php artisan migrate
php artisan db:seed

Email    : admin@example.com
Password : Admin@123

## Start server:
php artisan serve