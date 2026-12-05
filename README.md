# Mino Candle

An Arabic (RTL) e-commerce store for handmade candles, built with Laravel and Blade. Customers browse products, add them to a cart, check out, create an account, and track their order. The owner manages products and orders from an admin dashboard.

This is a training and portfolio project. It runs locally, has no real customers, and the orders in the screenshots are demo data.

## Features

**Storefront**
- Arabic RTL layout
- Home page, shop page, and a product page per item
- Cart: add, change quantity, remove
- Checkout with customer details, shipping and order total
- Order confirmation page
- Newsletter signup
- Customer accounts: register, login, logout, and a "my account" page listing all their orders
- Order tracking in three steps: قيد التجهيز ← اتشحن ← اتسلّم

**Admin dashboard**
- Separate admin login
- Orders list and order detail, with status changes (جديد / تم التواصل / اتشحن / تم التسليم)
- Products: create, edit, show or hide, delete

## Tech stack

- PHP and Laravel (MVC, routing, Eloquent ORM, migrations, validation)
- Blade templates
- MySQL
- Custom CSS, no front-end framework
- HTML and JavaScript

## Run locally

Requirements: PHP 8.1+, Composer, and MySQL.

```bash
git clone https://github.com/mahmoudassy855-bit/mino-candle.git
cd mino-candle

composer install

cp .env.example .env
php artisan key:generate
```

Set your database details in `.env`, then:

```bash
php artisan migrate
php artisan serve
```

Open http://127.0.0.1:8000

## What I built

I built this project myself to practice backend development with Laravel. My work covers:

- The database tables and migrations for products, orders, order items and customers
- Models, controllers and routes for the storefront, the cart and checkout
- Customer accounts with their own authentication guard, and an account page listing each customer's orders
- The order tracking steps shown to the customer, derived from the order status
- The admin area: a separate login, order management with status changes, and full product management
- The Blade views, the RTL layout and the styling

## What I learned

- Building a full request flow in Laravel, from route to controller to view
- Working with Eloquent relationships between orders, items, products and customers
- Using more than one authentication guard in the same app
- Handling form validation and file-free, database-driven status flows

## Next steps

- Online payment
- Order emails and notifications
- Automated tests

## Author

Mahmoud Abdelshafy — GitHub: [@mahmoudassy855-bit](https://github.com/mahmoudassy855-bit)


<img width="1900" height="908" alt="Screenshot 2026-12-05 175359" src="https://github.com/user-attachments/assets/68e88d5d-2424-4da8-8d86-6eb7fd455499" />
<img width="1900" height="902" alt="Screenshot 2026-12-05 175422" src="https://github.com/user-attachments/assets/818ee527-407e-4c4e-8ac7-b177ff65ed5c" />
<img width="1896" height="921" alt="Screenshot 2026-12-05 175432" src="https://github.com/user-attachments/assets/0a747a90-9f47-448b-b07a-96c3683a399a" />
<img width="1896" height="921" alt="Screenshot 2026-12-05 175444" src="https://github.com/user-attachments/assets/3220235e-9f00-43d1-a27f-a19cd56c7f81" />
<img width="1899" height="907" alt="Screenshot 2026-12-05 175539" src="https://github.com/user-attachments/assets/99e25f92-f202-46d6-8634-1e42179a38ed" />
<img width="1892" height="910" alt="Screenshot 2026-12-05 175552" src="https://github.com/user-attachments/assets/0184dbec-f310-4908-852c-d339aa750d7e" />
<img width="1887" height="905" alt="Screenshot 2026-12-05 175511" src="https://github.com/user-attachments/assets/c954534d-13f9-4669-b800-4a30ca9a14e1" />
<img width="1896" height="906" alt="Screenshot 2026-12-05 175620" src="https://github.com/user-attachments/assets/0dd78718-89e3-4ce5-bda7-f3f2d179e6c6" />
<img width="1893" height="917" alt="Screenshot 2026-12-05 175632" src="https://github.com/user-attachments/assets/5f6f710e-20e5-4bfe-b238-27b859b4f546" />
<img width="1886" height="897" alt="Screenshot 2026-12-05 175647" src="https://github.com/user-attachments/assets/bd0d14a4-4ea0-4ede-b46a-e6bb18358727" />
