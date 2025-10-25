# Electronic Legislative System 🏛️

A comprehensive web-based system for managing Sangguniang Bayan resolutions and PDF documents. Built with Laravel 12 and MySQL.

![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange.svg)
![Private](https://img.shields.io/badge/Repository-Private-red.svg)
![Government](https://img.shields.io/badge/Use%20Case-Government-blue.svg)

## 📋 Features

- **Resolution Management**: Create, edit, view, and delete resolutions
- **PDF Document Handling**: Upload and manage PDF documents for each resolution
- **Category System**: Organize resolutions by type (Ordinances, Budget, Personnel, etc.)
- **Status Tracking**: Track resolution status from Draft → Filed → Approved/Rejected → Archived
- **Search & Filter**: Advanced search by title, number, author, status, and category
- **Responsive Design**: Modern Bootstrap 5 UI that works on all devices
- **File Management**: Secure file storage with validation and size limits
- **User Management**: Built-in authentication and role-based permissions

## 🚀 Quick Start

### Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/electronic-legislative-system.git
   cd electronic-legislative-system
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database in `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=e_legislative
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Create database and run migrations**
   ```bash
   # Create database
   mysql -u root -p -e "CREATE DATABASE e_legislative CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   
   # Run migrations and seed data
   php artisan migrate --seed
   ```

6. **Setup storage and start server**
   ```bash
   php artisan storage:link
   php artisan serve
   ```

7. **Access the application**
   Open http://127.0.0.1:8000 in your browser

## 🗄️ Database Schema

### Main Tables

- **resolutions** - Stores resolution data, status, and file information
- **categories** - Resolution categories (pre-populated with 8 types)
- **users** - System users and administrators
- **permissions/roles** - Access control (using Spatie Permission package)

### Pre-populated Categories

- Ordinances, Resolutions, Budget Appropriations
- Personnel Matters, Infrastructure Projects
- Health and Sanitation, Education, Agriculture

## 🛡️ Security Features

- CSRF protection on all forms
- File type validation (PDF only)
- File size limits (10MB max)
- SQL injection protection via Eloquent ORM
- XSS protection via Blade templating
- Secure file storage outside web root

## 🚀 Production Deployment

See [DEPLOYMENT.md](DEPLOYMENT.md) for detailed server setup instructions.

## 🤝 Contributing

**Note:** This is a private repository for government use.

### For Team Members:
1. Clone the repository (`git clone https://github.com/username/electronic-legislative-system.git`)
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request for code review

### Access Control:
- Repository access is restricted to authorized team members only
- Contact the repository owner for access requests
- Follow your organization's security protocols

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

**Built with ❤️ for local government efficiency**
