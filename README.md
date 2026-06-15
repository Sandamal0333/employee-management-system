# Employee Management System

A role-based Employee Management System built with Laravel 12 and MySQL to manage employees, departments, attendance, leave requests, and user roles.

## Features

### Authentication

* User registration and login
* Secure authentication using Laravel Breeze

### Employee Management

* Add, edit, view, and delete employees
* Employee profile photos
* Employee search and pagination
* Employee details page

### Department Management

* Create, edit, and delete departments
* Employee-to-department relationships

### Attendance Management

* Record employee attendance
* Check-in and check-out times
* Automatic working hours calculation
* Work status tracking (Full Day, Half Day, Short Day)

### Leave Management

* Apply for leave requests
* Approve or reject leave requests
* Leave status tracking

### Role-Based Access Control

* Admin
* HR Manager
* Employee

### Dashboard

* Total employees count
* Total departments count
* Highest salary overview
* Latest employee information
* Employee count by department chart

### Reports

* Export employee reports as PDF

## Technologies Used

* Laravel 12
* PHP
* MySQL
* Bootstrap
* Blade Templates
* DomPDF
* Git & GitHub

## User Roles

### Admin

* Full system access
* Manage departments
* Manage users and roles
* Delete employees
* Export PDF reports

### HR Manager

* Manage employees
* Manage attendance
* Approve or reject leave requests

### Employee

* View employees
* View dashboard
* Apply for leave

## Installation

1. Clone the repository

```bash
git clone https://github.com/Sandamal0333/employee-management-system.git
```

2. Navigate to the project directory

```bash
cd employee-management-system
```

3. Install dependencies

```bash
composer install
```

4. Copy environment file

```bash
cp .env.example .env
```

5. Generate application key

```bash
php artisan key:generate
```

6. Configure database settings in `.env`

7. Run migrations

```bash
php artisan migrate
```

8. Create storage link

```bash
php artisan storage:link
```

9. Start the development server

```bash
php artisan serve
```

## Future Improvements

* Email notifications
* Employee performance tracking
* Payroll management
* Advanced reporting
* REST API support

## Author

Dimuthu Sandamal

GitHub: https://github.com/Sandamal0333
