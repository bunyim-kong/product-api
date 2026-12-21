# Skincare Product Management

A simple responsive skincare product management application built with Laravel 12, Blade, MySQL, and normal CSS.

## Features

- Dynamic product listing from the database
- Responsive product cards: 4 columns on desktop, 2 on tablet, and 1 on mobile
- Horizontal product cards on mobile
- Pagination with 8 products per page
- Create products using a popup form
- Product image upload and form validation
- Success and error notifications
- Seeder with 12 sample skincare products

## Technology Stack

- Laravel 12
- PHP 8.4
- Blade
- MySQL
- HTML, CSS, and JavaScript
- Vite

## Installation

### 1. Install dependencies

```bash
composer install
npm install
```

### 2. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `product_api_db` and update the database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=product_api_db
DB_USERNAME=root
DB_PASSWORD=
```

Use your own local MySQL username and password if they are different.

### 3. Run migrations and seed sample products

```bash
php artisan migrate
php artisan db:seed --class=ProductSeeder
```

The seeder adds or updates the 12 sample products.

### 4. Add product images

Place the sample PNG images in `public/images/`. Ensure their filenames match the image paths in `ProductSeeder.php`.

### 5. Run the application

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Open [http://127.0.0.1:8000/products](http://127.0.0.1:8000/products).

## Routes

| Method | URL | Description |
| --- | --- | --- |
| GET | /products | Display the product listing |
| POST | /products | Save a new product |

## Project Structure

```text
app/
  Http/Controllers/ProductController.php
  Models/Product.php
database/
  migrations/
  seeders/ProductSeeder.php
public/
  images/
resources/
  css/app.css
  js/app.js
  views/products/
    index.blade.php
    create.blade.php
    notification.blade.php
routes/
  web.php
```

## Development Status

Product listing and creation are the current scope. Shopping cart functionality, product editing, deletion, and authentication are not included in this version. Add authorization before deploying product management publicly.
