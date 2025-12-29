# Freelance Marketplace

A robust freelance marketplace platform built with Laravel.

## Features
- **User Roles**: Client, Freelancer, Admin.
- **Jobs**: Posting, Searching, Proposals.
- **Contracts**: Milestones, Escrow, Submissions.
- **Communication**: Real-time Chat.
- **Financials**: Wallet System, Disputes, Refunds.
- **Analytics**: Admin Dashboard.

## Prerequisites
Ensure you have the following installed:
- PHP 8.2+
- Composer
- Node.js & NPM
- SQLite (or MySQL)

## Installation Guide

### 1. Clone the Repository
```bash
git clone <repository-url>
cd freelance_marketplace
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
Copy the example environment file and configure it.
```bash
cp .env.example .env
php artisan key:generate
```

By default, the app is configured to use **SQLite**. 
Create the database file:
```bash
touch database/database.sqlite
```
*If you prefer MySQL, update `DB_CONNECTION` in `.env`.*

### 4. Database Migration & Seeding
Run migrations to create tables and seeders to populate initial data (skills, test users).
```bash
php artisan migrate --seed
```

### 5. Link Storage
Link the public storage for file uploads (avatars, attachments).
```bash
php artisan storage:link
```

### 6. Run the Application
Start the backend server:
```bash
php artisan serve
```

 in a separate terminal, start the frontend asset bundle (Vite):
```bash
npm run dev
```

### 7. Run Queue Worker (Optional but Recommended)
For email notifications and background tasks:
```bash
php artisan queue:work
```

---

## Test Accounts (Seeded)

| Role | Email | Password |
|------|-------|----------|
| **Admin** | `admin@example.com` | `password` |
| **Client** | `client@example.com` | `password` |
| **Freelancer** | `freelancer@example.com` | `password` |

---

## Troubleshooting

**Missing Tables?**
Run `php artisan migrate`.

**Permission Issues?**
Ensure `storage/` and `bootstrap/cache/` are writable.
```bash
chmod -R 775 storage bootstrap/cache
```
