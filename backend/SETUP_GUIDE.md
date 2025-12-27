# Privé by Fennacs API - Complete Setup Guide

This guide will walk you through setting up the Laravel 10 REST API backend for the Privé mobile application.

## Prerequisites

Before starting, ensure you have the following installed:

- **PHP 8.1 or higher** with extensions:
  - OpenSSL
  - PDO
  - Mbstring
  - Tokenizer
  - XML
  - Ctype
  - JSON
  - BCMath
  - PostgreSQL or MySQL extension

- **Composer** (PHP dependency manager)
- **PostgreSQL 12+** or **MySQL 8+**
- **Firebase Project** with Admin SDK access

### Check PHP Version

```bash
php -v
```

### Check PHP Extensions

```bash
php -m
```

## Step 1: Firebase Setup

### 1.1 Create Firebase Project

1. Go to [Firebase Console](https://console.firebase.google.com/)
2. Click "Add Project"
3. Name your project: "prive-by-fennacs"
4. Follow the setup wizard

### 1.2 Enable Firebase Authentication

1. In Firebase Console, go to **Authentication**
2. Click **Get Started**
3. Enable **Email/Password** sign-in method
4. Enable **Google** sign-in method
5. Configure OAuth consent screen

### 1.3 Generate Service Account Key

1. Go to **Project Settings** (gear icon)
2. Navigate to **Service Accounts** tab
3. Click **Generate New Private Key**
4. Download the JSON file
5. **Important:** Keep this file secure, never commit to git

## Step 2: Database Setup

### PostgreSQL Setup

```bash
# Install PostgreSQL (Ubuntu/Debian)
sudo apt update
sudo apt install postgresql postgresql-contrib

# Start PostgreSQL service
sudo systemctl start postgresql
sudo systemctl enable postgresql

# Access PostgreSQL
sudo -u postgres psql

# Create database and user
CREATE DATABASE prive_fennacs;
CREATE USER prive_user WITH ENCRYPTED PASSWORD 'your_secure_password';
GRANT ALL PRIVILEGES ON DATABASE prive_fennacs TO prive_user;
\q
```

### MySQL Setup

```bash
# Install MySQL (Ubuntu/Debian)
sudo apt update
sudo apt install mysql-server

# Secure installation
sudo mysql_secure_installation

# Access MySQL
sudo mysql

# Create database and user
CREATE DATABASE prive_fennacs;
CREATE USER 'prive_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON prive_fennacs.* TO 'prive_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## Step 3: Laravel Installation

### 3.1 Install Composer Dependencies

```bash
cd backend
composer install
```

If you encounter memory issues:

```bash
php -d memory_limit=-1 /usr/local/bin/composer install
```

### 3.2 Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3.3 Configure Environment Variables

Edit `.env` file:

```env
# Application
APP_NAME="Privé by Fennacs API"
APP_ENV=local
APP_KEY=base64:YOUR_GENERATED_KEY
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database - PostgreSQL
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=prive_fennacs
DB_USERNAME=prive_user
DB_PASSWORD=your_secure_password

# OR Database - MySQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=prive_fennacs
# DB_USERNAME=prive_user
# DB_PASSWORD=your_secure_password

# Firebase
FIREBASE_PROJECT_ID=prive-by-fennacs
FIREBASE_CREDENTIALS=/full/path/to/backend/storage/app/firebase-credentials.json
```

### 3.4 Place Firebase Credentials

```bash
# Create storage directory if it doesn't exist
mkdir -p storage/app

# Copy your Firebase credentials JSON file
cp /path/to/downloaded/firebase-credentials.json storage/app/firebase-credentials.json

# Set proper permissions
chmod 600 storage/app/firebase-credentials.json
```

## Step 4: Database Migration

### 4.1 Run Migrations

```bash
# Run all migrations
php artisan migrate
```

Expected output:
```
Migration table created successfully.
Migrating: 2024_01_01_000001_create_users_table
Migrated:  2024_01_01_000001_create_users_table
Migrating: 2024_01_01_000002_create_brands_table
Migrated:  2024_01_01_000002_create_brands_table
...
```

### 4.2 Verify Tables

**PostgreSQL:**
```bash
psql -U prive_user -d prive_fennacs -c "\dt"
```

**MySQL:**
```bash
mysql -u prive_user -p prive_fennacs -e "SHOW TABLES;"
```

You should see:
- users
- brands
- categories
- campaigns
- products
- product_variants
- orders
- order_items
- cart_items
- migrations

## Step 5: Create Admin User

### 5.1 Access Database

**PostgreSQL:**
```bash
psql -U prive_user -d prive_fennacs
```

**MySQL:**
```bash
mysql -u prive_user -p prive_fennacs
```

### 5.2 Insert Admin User

```sql
INSERT INTO users (firebase_uid, email, name, role, is_active, created_at, updated_at)
VALUES (
    'ADMIN_FIREBASE_UID',
    'admin@fennacs.com',
    'Admin User',
    'ADMIN',
    true,
    NOW(),
    NOW()
);
```

**Note:** Replace `ADMIN_FIREBASE_UID` with the actual Firebase UID of your admin user. Get this from Firebase Console > Authentication > Users.

## Step 6: Test the API

### 6.1 Start Development Server

```bash
php artisan serve
```

Server will start at `http://localhost:8000`

### 6.2 Test with cURL

**Test Health Check:**
```bash
curl http://localhost:8000/api/v1/campaigns
```

Expected response (will be 401 without token):
```json
{
  "success": false,
  "message": "Authorization token not provided"
}
```

**Test with Firebase Token:**

First, get a Firebase ID token from your Flutter app or Firebase SDK, then:

```bash
curl -H "Authorization: Bearer YOUR_FIREBASE_TOKEN" \
     http://localhost:8000/api/v1/auth/login
```

Expected response:
```json
{
  "success": true,
  "message": "Authentication successful",
  "data": {
    "user": {
      "id": 1,
      "email": "user@example.com",
      ...
    }
  }
}
```

## Step 7: Seed Sample Data (Optional)

### 7.1 Create Seeder

Create `database/seeders/DatabaseSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Campaign;
use App\Models\Product;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Brands
        $brands = [
            ['name' => 'Nike', 'slug' => 'nike'],
            ['name' => 'Adidas', 'slug' => 'adidas'],
            ['name' => 'Puma', 'slug' => 'puma'],
        ];

        foreach ($brands as $brandData) {
            Brand::create($brandData);
        }

        // Create Categories
        $categories = [
            ['name' => 'Clothing', 'slug' => 'clothing'],
            ['name' => 'Shoes', 'slug' => 'shoes'],
            ['name' => 'Accessories', 'slug' => 'accessories'],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create Campaign
        $campaign = Campaign::create([
            'title' => 'Summer Sale 2024',
            'slug' => 'summer-sale-2024',
            'description' => 'Exclusive summer collection',
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays(30),
            'is_special' => true,
            'status' => 'ACTIVE',
            'discount_percentage' => 50,
        ]);

        // Create Sample Product
        Product::create([
            'campaign_id' => $campaign->id,
            'brand_id' => 1,
            'category_id' => 1,
            'name' => 'Premium T-Shirt',
            'slug' => 'premium-t-shirt',
            'sku' => 'TS-001',
            'description' => 'High quality cotton t-shirt',
            'price_original' => 49.99,
            'price_discount' => 24.99,
            'discount_percentage' => 50,
            'is_featured' => true,
            'is_active' => true,
        ]);
    }
}
```

### 7.2 Run Seeder

```bash
php artisan db:seed
```

## Step 8: Production Deployment

### 8.1 Environment Configuration

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.yourdomain.com
```

### 8.2 Optimize Laravel

```bash
# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Cache configuration and routes
php artisan config:cache
php artisan route:cache
```

### 8.3 Set Permissions

```bash
# Set proper permissions for storage and cache
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 8.4 Web Server Configuration

**Nginx Configuration:**

```nginx
server {
    listen 80;
    server_name api.yourdomain.com;
    root /path/to/backend/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

**Apache Configuration:**

```apache
<VirtualHost *:80>
    ServerName api.yourdomain.com
    DocumentRoot /path/to/backend/public

    <Directory /path/to/backend/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 8.5 SSL Configuration

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Get SSL certificate
sudo certbot --nginx -d api.yourdomain.com
```

## Step 9: Monitoring and Maintenance

### 9.1 Set Up Logging

Laravel logs are in `storage/logs/laravel.log`

Monitor logs:
```bash
tail -f storage/logs/laravel.log
```

### 9.2 Database Backups

**PostgreSQL Backup:**
```bash
pg_dump -U prive_user prive_fennacs > backup_$(date +%Y%m%d).sql
```

**MySQL Backup:**
```bash
mysqldump -u prive_user -p prive_fennacs > backup_$(date +%Y%m%d).sql
```

### 9.3 Set Up Cron Jobs

Add to crontab:
```bash
* * * * * cd /path/to/backend && php artisan schedule:run >> /dev/null 2>&1
```

## Troubleshooting

### Issue: "Class not found"

**Solution:**
```bash
composer dump-autoload
```

### Issue: "Access denied for user"

**Solution:** Check database credentials in `.env` and verify user permissions.

### Issue: "Firebase authentication failed"

**Solution:**
- Verify Firebase credentials JSON path in `.env`
- Check file permissions: `chmod 600 storage/app/firebase-credentials.json`
- Ensure Firebase project ID matches

### Issue: "CORS errors"

**Solution:** Check `config/cors.php` and ensure proper headers are configured.

### Issue: "500 Internal Server Error"

**Solution:**
- Check `storage/logs/laravel.log` for details
- Verify file permissions on storage and cache directories
- Run `php artisan config:clear` and `php artisan cache:clear`

## Security Checklist

- [ ] Change default database password
- [ ] Set `APP_DEBUG=false` in production
- [ ] Keep Firebase credentials secure (never commit to git)
- [ ] Enable SSL/HTTPS
- [ ] Set up firewall rules
- [ ] Regular database backups
- [ ] Monitor application logs
- [ ] Keep Laravel and dependencies updated
- [ ] Use environment variables for sensitive data
- [ ] Set proper file permissions

## Support

For technical support:
- Email: support@fennacs.com
- Documentation: See README.md and API_DOCUMENTATION.md

## Next Steps

1. Test all API endpoints using Postman or similar tool
2. Integrate with Flutter mobile app
3. Set up CI/CD pipeline
4. Configure monitoring and alerting
5. Plan backup and disaster recovery procedures
