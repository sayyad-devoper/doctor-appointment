# Doctor Appointment Management System

A Laravel-based web application for managing doctor appointments, patient reviews, and medical services. Features include role-based authentication, appointment scheduling with time slots, service management, patient reviews, and video consultations.

## Features

### Patient Features
- User registration and authentication
- Appointment booking with available time slot selection
- Service browsing
- Review submission and management
- Video content access with likes/dislikes
- Appointment history tracking

### Admin Features
- Patient management (create, update, delete)
- Appointment management with status tracking (new, scheduled, cancelled, completed, rescheduled)
- Service management (create, update, delete with images)
- Review moderation and status management
- Video content management with view tracking
- Dashboard analytics via Filament admin panel

### System Features
- Role-based access control (Admin, Patient)
- RESTful API with Laravel Sanctum authentication
- Firebase Cloud Messaging integration for push notifications
- Automatic appointment reminder notifications
- Time slot availability checking
- Soft deletes for data integrity
- Email verification and password hashing

## Technology Stack

- Laravel 11.x
- Filament 3.2 (Admin Panel)
- SQLite Database
- Laravel Sanctum (API Authentication)
- Firebase Cloud Messaging (Push Notifications)

## Installation

### Prerequisites

- PHP 8.2+
- Composer
- Node.js and npm

### Quick Setup

```bash
# Clone repository
git clone <repository-url>
cd doctor-appointment

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate
touch database/database.sqlite

# Database setup
php artisan migrate
php artisan db:seed

# Start application
php artisan serve
```

### Firebase Configuration

For push notifications, configure Firebase:

1. Create Firebase project
2. Download service account JSON
3. Place at `public/firebase_cloud_messaging_config/firebase.json`

### Admin Access

Create admin user for Filament panel:

```bash
php artisan make:filament-user
```

Access admin panel at `/admin`

## API Endpoints

### Authentication
- `POST /api/login` - User login
- `POST /api/register` - Patient registration 
- `POST /api/logout` - User logout

### Admin Routes (Protected)
- `GET /api/patients` - List all patients
- `GET /api/appointments/new` - Get new appointments
- `GET /api/appointments/scheduled` - Get scheduled appointments
- `PUT /api/appointments` - Update appointment status
- `GET /api/services` - Manage services
- `GET /api/reviews` - Manage reviews
- `GET /api/videos` - Manage videos

### Patient Routes (Protected)
- `GET /api/patient-appointments` - Get patient appointments
- `POST /api/patient-appointments` - Book new appointment
- `GET /api/patient-services` - Browse services
- `POST /api/patient-reviews` - Submit review
- `GET /api/patient-videos` - Access videos

## Database Models

### User
- Roles: Admin, Patient
- Fields: name, father_name, phone, address, email, fcm_token
- Relationships: appointments, reviews

### Appointment
- Status: new, scheduled, cancelled, completed, rescheduled
- Fields: user_id, service_id, date, time, status
- Time slots: 9:00 AM - 5:00 PM (30-minute intervals)

### Service
- Fields: name, description, image
- Soft deletes enabled

### Review
- Fields: message, rating, status, user_id
- Belongs to user

### Video
- Fields: name, url, thumbnail, description, views, likes, dislikes
- Soft deletes enabled