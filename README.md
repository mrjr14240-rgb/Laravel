# Lara Product Management System

Laravel 11 + Breeze (Blade) authentication + Product CRUD (with optional image upload).

## Functionality

- Authentication (Laravel Breeze): register, login, logout
- Profile management (edit profile, change password)
- Product management (CRUD): create, list (paginated), view, update, delete
- Product image upload (optional): stored on the public disk and shown in list/details
- Admin UI: responsive sidebar + top nav
- UX: SweetAlert2 toast notifications, delete confirmations, and “View details” modal

## Requirements

- PHP 8.2+
- Composer
- Node.js + npm
- MySQL/MariaDB (XAMPP is fine)

## Setup

1) Install dependencies

- `composer install`
- `npm install`

2) Configure environment

- Copy `.env.example` to `.env`
- Set your database values in `.env` (example for XAMPP):

	- `DB_CONNECTION=mysql`
	- `DB_HOST=127.0.0.1`
	- `DB_PORT=3306`
	- `DB_DATABASE=lara_product_management`
	- `DB_USERNAME=root`
	- `DB_PASSWORD=`

3) App key + migrations

- `php artisan key:generate`
- `php artisan migrate --seed`

4) Storage link (needed for product images)

- `php artisan storage:link`

5) Run the app

- Development assets: `npm run dev`
- Start server: `php artisan serve`

For a production build, use `npm run build`.

Open: `http://127.0.0.1:8000`

## Pages

- Home: `/`
- About: `/about`
- Register: `/register`
- Login: `/login`
- Dashboard: `/dashboard` (redirects to products)
- Products: `/products` (requires login)

## Users table & login (database-backed)

- The `users` table is created by the migration `0001_01_01_000000_create_users_table`.
- Registration inserts a new record into `users`.
- Login checks credentials against the `users` table (Laravel auth provider) and the UI reads the logged-in user from the database using `Auth::user()`.

After login, all users can access the Products pages (no roles).

### Default seeded user

When you run `php artisan migrate --seed`, a user is created (or reused if it already exists):

- Email: `test@example.com`
- Password: `password`

You can also register your own account at `/register`.

## Product images

- Upload an image on Create/Edit product.
- Images are stored under `storage/app/public/products` and served via `public/storage`.
