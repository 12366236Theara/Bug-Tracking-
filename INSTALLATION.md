# Installation and Setup Guide

Complete step-by-step guide to install and configure the Bug Tracking System.

## 📋 Prerequisites

Before starting, ensure you have:

### Software Requirements

- **PHP 7.3 or 8.0+** with following extensions:
    - `php-mbstring`
    - `php-xml`
    - `php-curl`
    - `php-json`
    - `php-tokenizer`
    - `php-bcmath`
    - `php-pdo`
    - `php-pdo_mysql`

- **Composer** (latest version) - [Download](https://getcomposer.org/download/)
- **MySQL/MariaDB 5.7+** - [Download](https://dev.mysql.com/downloads/)
- **Node.js v12+** - [Download](https://nodejs.org/)
- **npm v6+** (comes with Node.js)

### Hardware Requirements

- Minimum 1GB RAM
- 500MB free disk space
- Recommended 2GB+ RAM for better performance

## 🔧 Installation Steps

### Step 1: Download/Clone Project

#### Option A: Clone from Repository

```bash
git clone <repository-url> bug-tracking-system
cd bug-tracking-system
```

#### Option B: Existing Installation

```bash
cd e:\Laravel\BugTrackingSystem\bugtrackingsystem
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

**If you encounter memory issues:**

```bash
php -d memory_limit=-1 composer install
```

**Wait for completion** - This may take several minutes.

### Step 3: Create Environment File

```bash
# Copy example environment file
cp .env.example .env
```

**On Windows PowerShell:**

```powershell
Copy-Item .env.example -Destination .env
```

### Step 4: Configure Environment Variables

Edit `.env` file with your text editor and update:

```ini
APP_NAME="Bug Tracking System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bug_tracking_system
DB_USERNAME=root
DB_PASSWORD=your_password

# Mail Configuration (Optional)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Important Database Credentials:**

- `DB_HOST`: Usually `127.0.0.1` for local development
- `DB_USERNAME`: Default is usually `root`
- `DB_PASSWORD`: Your MySQL root password
- `DB_DATABASE`: Name of the database to create

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

You should see: `Application key [base64:...] set successfully`

### Step 6: Create Database

#### Option A: MySQL Command Line

```bash
mysql -u root -p
```

Then create database:

```sql
CREATE DATABASE bug_tracking_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

#### Option B: MySQL Workbench

1. Open MySQL Workbench
2. Click "Create a new schema"
3. Name: `bug_tracking_system`
4. Character Set: `utf8mb4`
5. Collation: `utf8mb4_unicode_ci`
6. Apply

#### Option C: Using phpMyAdmin

1. Open phpMyAdmin in browser
2. Click "New"
3. Database name: `bug_tracking_system`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Step 7: Run Database Migrations

```bash
php artisan migrate
```

This creates all necessary database tables.

**Expected Output:**

```
Migrating: 2014_10_12_000000_create_users_table
Migrated:  2014_10_12_000000_create_users_table (0.15 seconds)
...
```

### Step 8: Seed Database (Optional)

Populate database with sample data:

```bash
php artisan db:seed
```

Or seed specific tables:

```bash
php artisan db:seed --class=PrioritySeeder
php artisan db:seed --class=SeveritySeeder
php artisan db:seed --class=IssueStatusSeeder
php artisan db:seed --class=RoleSeeder
```

### Step 9: Install Frontend Dependencies

```bash
npm install
```

**Wait for completion** - This downloads all JavaScript dependencies.

### Step 10: Compile Frontend Assets

```bash
npm run dev
```

For production:

```bash
npm run prod
```

### Step 11: Create Storage Link

Make uploaded files accessible:

```bash
php artisan storage:link
```

### Step 12: Set Directory Permissions

**On Linux/Mac:**

```bash
chmod -R 775 storage bootstrap/cache
chmod -R 775 storage/logs
```

**On Windows:** Generally not needed, but if permission issues occur:

```bash
icacls "storage" /grant Users:F /T /C
icacls "bootstrap/cache" /grant Users:F /T /C
```

## 🚀 Running the Application

### Development Server

```bash
php artisan serve
```

Access the application at: **http://localhost:8000**

**Default credentials** (if seeded):

- Email: `admin@example.com`
- Password: `password`

### Alternative: Using XAMPP/WAMP

1. Place project in `htdocs` folder
2. Start Apache and MySQL
3. Access via: `http://localhost/bugtrackingsystem`

### Alternative: Using Docker

```bash
docker-compose up -d
```

## ✅ Verification Checklist

After installation, verify:

- [ ] Application loads without errors
- [ ] Can create a new user account
- [ ] Can log in with credentials
- [ ] Dashboard displays correctly
- [ ] Can create a project
- [ ] Can create an issue
- [ ] File uploads work correctly
- [ ] Notifications display properly

## 🐛 Troubleshooting

### Common Issues and Solutions

#### 1. "APP_KEY is not set"

```bash
php artisan key:generate
```

#### 2. "No supported encrypter found"

```bash
php artisan key:generate
# Then clear cache
php artisan config:cache
```

#### 3. Database Connection Error

Check `.env` file:

- Database name is correct
- Database credentials are correct
- MySQL server is running
- Database exists

```bash
# Test connection
php artisan tinker
DB::connection()->getPDO();
```

#### 4. "Class not found" errors

```bash
composer dump-autoload
```

#### 5. Permission denied errors (storage)

```bash
chmod -R 755 storage bootstrap/cache
```

#### 6. 404 errors on assets

```bash
npm run dev
php artisan storage:link
```

#### 7. Port 8000 already in use

```bash
# Use different port
php artisan serve --port=8001
```

#### 8. npm install fails

```bash
# Clear npm cache
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
```

### Log File Location

Check logs for detailed error information:

- **Laravel logs**: `storage/logs/laravel.log`
- **PHP errors**: Check your web server's error log

### Getting Help

1. Check the log files
2. Review error messages carefully
3. Search documentation
4. Check GitHub issues
5. Contact support team

## 📝 Post-Installation Configuration

### 1. Create Admin User

```bash
php artisan tinker
```

```php
$user = App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role_id' => 1 // Admin role
]);
```

### 2. Configure Email (Optional)

Update `.env` with your email provider details for notifications:

```ini
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
```

### 3. Enable HTTPS (Production)

Use SSL certificate for production deployments.

### 4. Configure Backup

```bash
php artisan backup:run
```

## 🔐 Security Configuration

### Before Production Deployment

1. **Set APP_DEBUG to false**

    ```ini
    APP_DEBUG=false
    ```

2. **Use strong database password**

3. **Generate new APP_KEY**

    ```bash
    php artisan key:generate
    ```

4. **Set file permissions**

    ```bash
    chmod 644 .env
    chmod 755 bootstrap/cache
    chmod 755 storage
    ```

5. **Enable HTTPS/SSL**

6. **Regular backups**
    ```bash
    php artisan backup:run
    ```

## 🚀 Deployment

### To Production Server

1. Clone repository to server
2. Install dependencies: `composer install --no-dev`
3. Configure `.env` with production values
4. Run migrations: `php artisan migrate --force`
5. Clear caches: `php artisan optimize`
6. Set proper permissions
7. Enable HTTPS/SSL
8. Configure web server (Nginx/Apache)

## 📞 Support

For installation issues:

1. Review this guide thoroughly
2. Check troubleshooting section
3. Review log files
4. Contact development team

---

**Last Updated**: June 2026
