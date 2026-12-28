# LinkNest

A simple social platform built to practice and demonstrate my web development skills.

## Features

- User Authentication (Register, Login, Google Sign-In)
- User Profile Management
- Post CRUD
- Like and Unlike Posts
- Comment and Reply CRUD
- Follow and Unfollow (Not included in this version)

## Tech Stack

- Laravel
- Vue 3
- Inertia.js
- Tailwind CSS
- MySQL
- Axios

## Installation

```bash
git clone https://github.com/zawsheinmaung-dev/link-nest.git
cd link-nest

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Configure your database and environment variables in `.env`.

```bash
php artisan migrate

# Optional: Seed sample data
php artisan db:seed

npm run dev
php artisan serve
```

## Purpose

This is a personal portfolio project created for learning and improving my full-stack web development skills.