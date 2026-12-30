# DentalLink

An e-commerce platform for dental products.

## Features

- Products with variants, brands and categories
- Cart, wishlist, coupons and offers
- Orders, payments, invoices and shipment tracking
- Clinics, reviews and support tickets
- Editable home page, header and footer

## Tech stack

PHP, Laravel, Blade, Vite

## Run it locally

```sh
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```
