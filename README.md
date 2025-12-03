# MoonTech Practical - Order Management System

A Laravel 11 based Order Management System with Bootstrap UI, featuring multiple order creation, editing capabilities, and DataTables integration for efficient data management.

## Features

- 📦 **Multiple Order Creation** - Create multiple orders for a single customer in one submission
- ✏️ **Order Editing** - Edit existing orders and add new orders from the edit page
- 📊 **DataTables Integration** - Server-side rendering with Yajra DataTables for fast data loading
- 👥 **User Management** - Laravel Breeze authentication system
- 🎨 **Bootstrap 5** - Modern, responsive UI with Bootstrap Icons
- 🔄 **Dynamic Forms** - JavaScript-powered dynamic form additions and calculations
- 🗑️ **Soft Deletes** - Orders can be safely deleted and restored

## Requirements

- PHP >= 8.3
- Composer
- MySQL Database
- Apache/Nginx Web Server (WAMP/XAMPP/MAMP)
- Node.js & NPM (for asset compilation)

## Installation Steps

### 1. Clone or Download the Project

```bash
cd c:\wamp64\www
git clone <repository-url> MoonTechPractical
# Or extract the ZIP file to c:\wamp64\www\MoonTechPractical
```

### 2. Install PHP Dependencies

```bash
cd c:\wamp64\www\MoonTechPractical
composer install
```

### 3. Configure Environment

```bash
# Copy the example environment file
copy .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database

Open `.env` file and update database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=moontech_orders
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Create Database

Create a new MySQL database named `moontech_orders` using phpMyAdmin or command line:

```sql
CREATE DATABASE moontech_orders;
```

### 6. Run Migrations and Seeders

```bash
# Run all migrations
php artisan migrate

# Seed database with sample users
php artisan db:seed --class=UserSeeder
```

### 7. Install Node Dependencies

```bash
npm install
```

### 8. Compile Assets

```bash
# For development
npm run dev

# For production
npm run build
```

### 9. Configure Virtual Host (Optional but Recommended)

**For WAMP:**

1. Edit `c:\wamp64\bin\apache\apache2.x.x\conf\extra\httpd-vhosts.conf`
2. Add this configuration:

```apache
<VirtualHost *:80>
    DocumentRoot "c:/wamp64/www/MoonTechPractical/public"
    ServerName laravel.local
    <Directory "c:/wamp64/www/MoonTechPractical/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Edit `C:\Windows\System32\drivers\etc\hosts` (as Administrator)
4. Add: `127.0.0.1 laravel.local`
5. Restart WAMP

### 10. Clear Cache

```bash
php artisan optimize:clear
```

### 11. Start the Application

Access the application:
- **With Virtual Host**: http://laravel.local
- **Without Virtual Host**: http://localhost/MoonTechPractical/public

## Default Login Credentials

After running the UserSeeder, you can login with:

**Admin User:**
- Email: `admin@example.com`
- Password: `password`

**Test Users:**
- User 1: `user1@example.com` / `password`
- User 2: `user2@example.com` / `password`

## Project Structure

```
MoonTechPractical/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── OrderController.php
│   │   └── Requests/
│   │       └── OrderRequest.php
│   └── Models/
│       ├── Order.php
│       └── User.php
├── database/
│   ├── migrations/
│   │   └── 2025_12_03_110319_create_orders_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── UserSeeder.php
├── public/
│   └── js/
│       ├── orders-index.js
│       ├── orders-create.js
│       └── orders-edit.js
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── navigation.blade.php
│       └── orders/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
└── routes/
    └── web.php
```

## Usage Guide

### Creating Orders

1. Navigate to **Orders** from the navigation menu
2. Click **Create New Order** button
3. Select a customer from the dropdown
4. Fill in order details (Product Name, Quantity, Price)
5. Click **Add Another Order** to add more orders for the same customer
6. Click **Create All Orders** to submit

### Editing Orders

1. From the orders list, click the **Edit** button
2. Customer selection is disabled (locked to original customer)
3. Edit existing order details
4. Click **Add Another Order** to add new orders for the same customer
5. Click **Update All Orders** to save changes

### Viewing Orders

1. Click the **View** button to see order details
2. View complete order information and customer details

### Deleting Orders

1. Click the **Delete** button in the orders list
2. Confirm deletion in the popup dialog
3. Order will be soft-deleted (can be restored if needed)

## Technologies Used

- **Backend**: Laravel 11, PHP 8.3
- **Frontend**: Bootstrap 5.3.0, jQuery 3.7.0
- **DataTables**: Yajra DataTables, DataTables 1.13.7
- **Icons**: Bootstrap Icons 1.11.0
- **Authentication**: Laravel Breeze
- **Database**: MySQL with Eloquent ORM

## Troubleshooting

### Issue: 404 Error on Routes

**Solution**: Make sure mod_rewrite is enabled in Apache and .htaccess file exists in public folder

### Issue: DataTables Not Loading

**Solution**: Clear cache and check browser console for JavaScript errors:
```bash
php artisan optimize:clear
```

### Issue: CSS/JS Not Loading

**Solution**: Run asset compilation:
```bash
npm run dev
```

### Issue: Database Connection Error

**Solution**: Verify database credentials in `.env` file and ensure MySQL service is running

## Contributing

Feel free to submit issues and enhancement requests.

## License

This project is open-sourced software licensed under the MIT license.

## Contact

For any queries or support, please contact the development team.

---

**Developed with ❤️ using Laravel 11**

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
