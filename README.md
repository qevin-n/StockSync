# StockSync

StockSync is a modern inventory and stock management web application built with PHP 8+, MySQL, and Bootstrap 5. It helps businesses track products, manage suppliers and customers, handle purchases and sales, and monitor stock levels in real time.

## Features

- **Multi-tenant**: Businesses are fully isolated — each business has its own users, products, categories, and transactions.
- **Role-based access control**: Admin, Manager, and Staff roles with different permissions.
- **Authentication**: Secure login, registration, and password reset with CSRF protection.
- **Products & Categories**: Manage products with SKUs, pricing, stock levels, and low-stock alerts.
- **Suppliers & Customers**: Full contact management with search and pagination.
- **Purchases**: Record purchases from suppliers, auto-increase stock on receipt, and track purchase history.
- **Sales**: Record sales to customers, auto-decrease stock, and track payment status.
- **Stock Movements**: Every purchase receipt and sale automatically logs a stock movement entry for full traceability.
- **Dashboard**: Dynamic stats showing total products, low stock alerts, sales and purchase totals for the current month, and recent transactions.
- **Responsive design**: Clean Bootstrap 5 UI with a dark sidebar, mobile-friendly layout, and icon navigation.

## Tech Stack

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Bootstrap 5.3 + Bootstrap Icons
- vanilla JavaScript
- Apache (mod_rewrite) or Nginx with URL rewriting

## Installation

1. Clone the repository into your web server document root (e.g., `public_html` or `htdocs`).
2. Import the database schema:
   ```bash
   mysql -u your_db_user -p your_database_name < database.sql
   ```
3. Copy `.env.example` to `.env` and fill in your database credentials and app settings.
4. Make sure the web server points to the `public/` directory as the document root.
5. For Apache, ensure `mod_rewrite` is enabled and the `.htaccess` file in `public/.htaccess` is active.
6. For Nginx, use the following rewrite rules:
   ```nginx
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   ```
7. Open the app in your browser and register the first business account.

## Default Roles

- **Admin**: Full access, can manage users, roles, and all business data.
- **Manager**: Can manage products, purchases, sales, suppliers, customers, and view reports.
- **Staff**: Can manage products and sales, but cannot delete records or manage users.

## Password Reset

The app generates a password reset token and stores it in the `password_resets` table. To enable email sending, update the mail configuration in `app/config/config.php` and wire in your email transport (SMTP, SendGrid, etc.). Tokens expire after 1 hour.

## Security

- All user input is escaped using the `e()` helper function.
- CSRF tokens are generated for every state-changing form and verified on POST requests.
- Passwords are hashed with PHP's `password_hash()`.
- Database queries are parameterized via PDO prepared statements.
- All model queries filter by `business_id` to ensure multi-tenant isolation.
- Sensitive config files are blocked via `.htaccess` rules.

## Copyright and Licensing

Copyright © 2026 NIYIGENA Kevin.

Developed under the XEVENTION brand.

StockSync is proprietary software. All rights reserved. Unauthorized copying, redistribution, modification, or commercial use requires prior authorization from the rights holder. Third-party components remain subject to their respective licenses.
