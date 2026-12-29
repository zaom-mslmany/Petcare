PetCare - Veterinary Clinic Management System

A web-based veterinary clinic website built with Laravel, designed to help pet owners explore veterinary services and book appointments online, while allowing clinic administrators to manage services and appointments through a dedicated dashboard.

## Project Overview

PetCare provides a simple and professional experience for pet owners to access veterinary services and schedule appointments. It also includes an admin dashboard for managing clinic operations.

## Features

### Public Website

- Professional homepage with clinic information.
- Browse available veterinary services and view their pricing.
- Online appointment booking without requiring an account.
- Form validation and error handling.

### Admin Dashboard

- Secure admin authentication.
- Dashboard with real-time statistics.
- View and manage appointments.
- View appointment details.
- Confirm or cancel appointments.
- Add, edit, and delete veterinary services.
- Upload and manage service images.
- Activate or deactivate services.

### Appointment Management

- Store pet owner information.
- Store pet information.
- Select available veterinary services.
- Choose appointment date and time.
- Track appointment status (Pending, Confirmed, Cancelled).

## Technologies Used

- PHP
- Laravel 13
- MySQL
- HTML5
- CSS3
- Bootstrap 5.3
- Bootstrap Icons
- JavaScript
- Blade Templates

## Screenshots

### Homepage
![PetCare Homepage](screenshots/home.jpeg)

### Services Page
![Services Page](screenshots/services.jpeg)

### Booking Page
![Booking Page](screenshots/booking.jpeg)

### Admin Dashboard
![Admin Dashboard](screenshots/dashboard.jpeg)

### Appointment Management
![Appointment Management](screenshots/appointments.jpeg)

### Services Management
![Services Management](screenshots/admin-services.jpeg)

## Installation

1. Clone the repository:

```bash
git clone YOUR_REPOSITORY_URL
```

2. Navigate to the project directory:

```bash
cd petcare
```

3. Install dependencies:

```bash
composer install
```

4. Create your environment file:

```bash
cp .env.example .env
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Configure your database credentials in the `.env` file.

7. Run database migrations:

```bash
php artisan migrate
```

8. Create the storage symbolic link:

```bash
php artisan storage:link
```

9. Start the development server:

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000` to access the application.

## Admin Account Setup

After running the migrations, create an administrator account using Laravel Tinker:

php artisan tinker

Then execute:

```php
App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => 'ChangeThisPassword123!',
    'is_admin' => true,
]);
```

Use the credentials you created to access:

/admin/login

Important: Change the example password before using the application.

## Project Purpose

This project was developed as a practical Laravel portfolio project to demonstrate backend development skills, database relationships, authentication, authorization, CRUD operations, form validation, file uploads, and MVC architecture.

## Developer

Moaz Elmslmany

GitHub: [zaom-mslmany](https://github.com/zaom-mslmany)