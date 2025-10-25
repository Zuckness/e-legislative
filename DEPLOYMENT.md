# Electronic Legislative System - Server Deployment Guide

## 🚀 MySQL Database Setup Complete!

Your Electronic Legislative System is now configured to use **MySQL** instead of SQLite and is ready for server deployment.

## 📊 Current Database Status:
- ✅ **Database**: `e_legislative` (MySQL)
- ✅ **Tables**: 16 tables created successfully
- ✅ **Data**: 8 categories pre-populated
- ✅ **Foreign Keys**: All constraints working properly

## 🔧 Server Deployment Steps:

### 1. **Database Setup on Server**
```sql
-- Run this on your server's MySQL:
CREATE DATABASE e_legislative CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create dedicated user (recommended for production):
CREATE USER 'legislative_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON e_legislative.* TO 'legislative_user'@'localhost';
FLUSH PRIVILEGES;
```

### 2. **Environment Configuration**
Copy `.env.production` to `.env` on your server and update:
```bash
# On your server
cp .env.production .env
nano .env  # Edit with your server details
```

Key variables to update:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_HOST=localhost  # or your MySQL server IP
DB_DATABASE=e_legislative
DB_USERNAME=legislative_user
DB_PASSWORD=your_secure_password
```

### 3. **File Upload Directory**
Ensure these directories exist and are writable:
```bash
mkdir -p storage/app/public/resolutions
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### 4. **Laravel Setup Commands**
```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Generate application key
php artisan key:generate

# Run migrations and seed data
php artisan migrate --seed

# Create storage symlink
php artisan storage:link

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 5. **Web Server Configuration (Apache/Nginx)**

#### Apache (.htaccess already included)
Point document root to: `/path/to/your/project/public`

#### Nginx
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/your/project/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### 6. **Security Checklist**
- [ ] Set `APP_DEBUG=false` in production
- [ ] Use HTTPS (SSL certificate)
- [ ] Set strong database password
- [ ] Configure firewall rules
- [ ] Set proper file permissions (755 for directories, 644 for files)
- [ ] Backup database regularly

## 📁 File Structure for Server:
```
your-server/
├── electronic-legislative/
│   ├── public/              # Web server document root
│   ├── storage/app/public/  # PDF file storage
│   ├── .env                 # Production environment file
│   └── ...                  # Laravel application files
```

## 🔄 Local Development vs Production:

| Feature | Local (Current) | Production (Server) |
|---------|----------------|-------------------|
| Database | MySQL (XAMPP) | MySQL Server |
| Environment | .env | .env (production settings) |
| Debug Mode | ON | OFF |
| File Storage | local disk | server disk |
| SSL | HTTP | HTTPS |

## 📋 Database Schema Created:
1. **resolutions** - Store all Sangguniang Bayan resolutions
2. **categories** - 8 pre-defined categories 
3. **users** - Admin user management
4. **permissions/roles** - Access control system
5. **cache, sessions, jobs** - Laravel system tables

## ✅ Ready for Production!
Your Electronic Legislative System is now **MySQL-ready** and can be deployed to any server with PHP 8.2+ and MySQL 5.7+.

## 🆘 Need Help?
- Database connection issues: Check credentials in `.env`
- File upload problems: Verify storage permissions
- Performance: Enable caching commands listed above