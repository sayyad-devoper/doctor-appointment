# 🏥 Doctor Appointment Management System

A comprehensive web application built with Laravel 11 and Filament Admin Panel for managing doctor appointments, patient reviews, and medical services. This system features push notifications, appointment scheduling, and a complete administrative dashboard.

![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)
![Filament](https://img.shields.io/badge/Filament-3.2-orange.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

## ✨ Features

### Core Functionality
- **🔐 User Authentication & Authorization** - Secure user registration and login system
- **📅 Appointment Management** - Complete appointment booking and scheduling system
- **👨‍⚕️ Service Management** - Medical services catalog with detailed descriptions
- **⭐ Review System** - Patient reviews and ratings for appointments
- **📱 Push Notifications** - Real-time Firebase Cloud Messaging for appointment updates
- **🎥 Video Consultations** - Video call integration for remote appointments
- **📧 Email Notifications** - Automated email alerts for appointment confirmations

### Administrative Features
- **🎛️ Filament Admin Panel** - Modern, responsive admin dashboard
- **📊 Analytics Dashboard** - Comprehensive reporting and analytics
- **👥 User Management** - Complete user and role management system
- **⚙️ System Configuration** - Flexible system settings and configurations

### Technical Features
- **📱 Mobile-First Design** - Responsive design for all devices
- **🔔 Real-time Notifications** - FCM token management for push notifications
- **🔄 API Integration** - RESTful API endpoints for mobile applications
- **🛡️ Security** - Laravel Sanctum for API authentication
- **🗄️ Database** - SQLite database with comprehensive migrations

## 🛠️ Technology Stack

- **Backend Framework:** Laravel 11.x
- **Admin Panel:** Filament 3.2
- **Database:** SQLite (easily configurable to MySQL/PostgreSQL)
- **Authentication:** Laravel Sanctum
- **Push Notifications:** Firebase Cloud Messaging
- **Frontend Build Tool:** Vite
- **Email:** Laravel Mail system
- **Testing:** PHPUnit

## 📋 Prerequisites

Before installing this application, make sure you have the following installed:

- **PHP 8.2 or higher**
- **Composer** (PHP dependency manager)
- **Node.js 16+ and npm** (for asset compilation)
- **SQLite** (or your preferred database)
- **Firebase Project** (for push notifications)

## 🚀 Installation Guide

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/doctor-appointment.git
cd doctor-appointment
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database file (if using SQLite)
touch database/database.sqlite
```

### 4. Database Setup

```bash
# Run database migrations
php artisan migrate

# Seed the database with sample data (optional)
php artisan db:seed
```

### 5. Firebase Configuration

**⚠️ Important:** You need to set up Firebase Cloud Messaging for push notifications.

1. Create a Firebase project at [Firebase Console](https://console.firebase.google.com/)
2. Generate a service account key:
   - Go to Project Settings → Service Accounts
   - Click "Generate New Private Key"
   - Download the JSON file
3. Place the JSON file at: `public/firebase_cloud_messaging_config/firebase.json`

**Security Note:** The firebase.json file is already added to .gitignore to prevent accidental commits of sensitive data.

### 6. File Permissions

```bash
# Set proper permissions for storage and cache
chmod -R 775 storage bootstrap/cache
```

### 7. Build Assets

```bash
# Compile frontend assets
npm run build

# Or for development with hot reloading
npm run dev
```

### 8. Start the Application

```bash
# Start the development server
php artisan serve
```

The application will be available at `http://localhost:8000`

## 🔧 Configuration

### Admin Panel Access

To access the Filament admin panel, you'll need to create an admin user:

```bash
php artisan make:filament-user
```

Access the admin panel at: `http://localhost:8000/admin`

### Firebase Setup Details

1. **Service Account Configuration:**
   - Ensure your Firebase service account has the following permissions:
     - Firebase Cloud Messaging API
     - Firebase Admin SDK

2. **FCM Token Management:**
   - The application automatically handles FCM token registration
   - Tokens are stored in the `users` table (`fcm_token` column)

### Email Configuration

Update your `.env` file with your email provider settings:

```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@example.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@example.com
```

## 🗂️ Project Structure

```
doctor-appointment/
├── app/
│   ├── Models/          # Eloquent models (User, Appointment, etc.)
│   ├── Services/        # Business logic services
│   ├── Mail/           # Email templates
│   ├── Enums/          # Application enumerations
│   └── Providers/      # Service providers including Filament
├── database/
│   ├── migrations/     # Database migration files
│   └── seeders/       # Database seeders
├── public/
│   └── firebase_cloud_messaging_config/  # Firebase configuration
├── routes/
│   ├── web.php         # Web routes
│   └── api.php         # API routes
└── resources/
    └── views/          # Blade templates
```

## 🔌 API Endpoints

The application provides RESTful API endpoints for mobile applications:

- **Authentication:** `/api/auth/*`
- **Appointments:** `/api/appointments/*`
- **Services:** `/api/services/*`
- **Reviews:** `/api/reviews/*`
- **User Profile:** `/api/user/*`

API documentation can be generated using Laravel's built-in tools or third-party packages like L5-Swagger.

## 🧪 Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage
```

## 🚀 Deployment

### Production Environment

1. **Environment Configuration:**
   ```bash
   # Set production environment
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Optimize for Production:**
   ```bash
   # Cache configuration
   php artisan config:cache
   
   # Cache routes
   php artisan route:cache
   
   # Cache views
   php artisan view:cache
   
   # Optimize autoloader
   composer install --optimize-autoloader --no-dev
   ```

3. **Database Migration:**
   ```bash
   php artisan migrate --force
   ```

### Server Requirements

- **PHP 8.2+** with required extensions
- **Web Server** (Apache/Nginx)
- **Database** (MySQL 5.7+/PostgreSQL 9.6+/SQLite 3.8.8+)
- **SSL Certificate** (recommended for production)

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 🐛 Troubleshooting

### Common Issues

**1. Permission Errors:**
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

**2. Firebase Configuration Issues:**
- Verify the firebase.json file path and permissions
- Check Firebase project settings and service account permissions

**3. Database Connection Issues:**
- Verify database file exists (for SQLite)
- Check database credentials in .env file

**4. Push Notification Issues:**
- Ensure FCM tokens are properly registered
- Verify Firebase service account has messaging permissions

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📞 Support

For support and questions:

- 📧 Email: support@example.com
- 🐛 Issues: [GitHub Issues](https://github.com/your-username/doctor-appointment/issues)
- 📖 Documentation: [Wiki](https://github.com/your-username/doctor-appointment/wiki)

## 🙏 Acknowledgments

- Laravel Team for the excellent framework
- Filament Team for the amazing admin panel
- Firebase Team for push notification services
- All contributors who have helped improve this project

---

**Made with ❤️ for better healthcare management**