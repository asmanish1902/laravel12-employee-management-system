# Employee Management System

A production-oriented Employee Management System built with Laravel 12, PostgreSQL, Repository Pattern, and Service Layer Architecture.

This project demonstrates clean code practices, separation of concerns, authentication, authorization, exception handling, soft deletes, image uploads, dashboard analytics, and user-specific data management.

---

## Features

### Authentication System

* User Registration
* User Login
* User Logout
* Session Management
* Password Hashing
* Laravel Breeze Authentication

---

### Employee Management

* Create Employee
* View Employee List
* Update Employee Information
* Delete Employee
* Employee Search
* Employee Image Upload
* Employee Image Update
* Default Image Handling
* Employee Pagination

---

### Dashboard

* Total Employees Count
* Total Salary Calculation
* User-specific Statistics
* Dashboard Summary Cards

---

### User Data Isolation

Each logged-in user can only:

* View their own employees
* Edit their own employees
* Delete their own employees
* Restore their own deleted employees

No user can access another user's records.

---

### Authorization & Security

Implemented using Laravel Policies.

* Employee Policy
* Update Authorization
* Delete Authorization
* Route Protection
* Auth Middleware

---

### Soft Deletes

Instead of permanently deleting records:

* Employees are moved to Trash
* Deleted records can be restored
* Data recovery support

---

### File Upload Management

Employee profile image support:

* Image Upload
* Image Update
* Image Validation
* Default Placeholder Image
* Old Image Removal During Update
* Laravel Storage Integration

---

### Validation

Implemented using Form Requests.

#### StoreEmployeeRequest

* Name Validation
* Email Validation
* Phone Validation
* Designation Validation
* Salary Validation
* Image Validation

#### UpdateEmployeeRequest

* Update Validation Rules
* Error Message Handling

---

### Search Functionality

Search employees by:

* Name
* Email
* Designation

Supports PostgreSQL case-insensitive searching.

---

### Exception Handling

Production-style exception handling implemented.

#### Custom Exceptions

* EmployeeException

#### Features

* Service Layer Error Handling
* Custom Business Exceptions
* Error Logging
* User-friendly Error Messages
* Global Exception Rendering

---

### Logging

Application events and failures are logged using Laravel Log System.

Examples:

* Employee Creation Failure
* Employee Update Failure
* Employee Delete Failure
* Dashboard Statistics Failure

---

### Database Transactions

Critical operations are wrapped inside database transactions.

Used for:

* Create Employee
* Update Employee
* Delete Employee

Ensures database consistency.

---

## Architecture

This project follows a layered architecture:

```text
Request
   ↓
Controller
   ↓
Service Layer
   ↓
Repository Interface
   ↓
Repository
   ↓
Eloquent Model
   ↓
Database
```

### Benefits

* Clean Architecture
* Loose Coupling
* Testability
* Maintainability
* Scalability

---

## Project Structure

```text
app
├── Exceptions
│   └── EmployeeException.php
│
├── Http
│   ├── Controllers
│   │   ├── DashboardController.php
│   │   └── EmployeeController.php
│   │
│   └── Requests
│       ├── StoreEmployeeRequest.php
│       └── UpdateEmployeeRequest.php
│
├── Models
│   ├── User.php
│   └── Employee.php
│
├── Policies
│   └── EmployeePolicy.php
│
├── Repositories
│   ├── Interfaces
│   │   └── EmployeeRepositoryInterface.php
│   │
│   └── EmployeeRepository.php
│
├── Services
│   └── EmployeeServices.php
│
└── Providers
    └── RepositoryServiceProvider.php
```

---

## Technologies Used

### Backend

* PHP 8.2+
* Laravel 12

### Database

* PostgreSQL

### Frontend

* Blade Templates
* Tailwind CSS
* Vite

### Authentication

* Laravel Breeze

### Version Control

* Git
* GitHub

---

## Database Design

### Users Table

```text
id
name
email
password
created_at
updated_at
```

### Employees Table

```text
id
user_id
name
email
phone
designation
salary
image
deleted_at
created_at
updated_at
```

---

## Installation

### Clone Repository

```bash
git clone https://github.com/your-username/employee-management-system.git
```

```bash
cd employee-management-system
```

---

### Install Dependencies

```bash
composer install
```

```bash
npm install
```

---

### Environment Setup

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

---

### Configure PostgreSQL

Update `.env`

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=employee_management
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

---

### Run Migrations

```bash
php artisan migrate
```

---

### Storage Link

```bash
php artisan storage:link
```

---

### Build Frontend Assets

```bash
npm run build
```

or

```bash
npm run dev
```

---

### Start Application

```bash
php artisan serve
```

Visit:

```text
http://127.0.0.1:8000
```

---

## Learning Objectives

This project was built to practice and demonstrate:

* Laravel 12 Development
* Repository Pattern
* Service Layer Architecture
* PostgreSQL Integration
* Authentication & Authorization
* Policy-based Access Control
* Exception Handling
* Soft Deletes
* File Uploads
* Validation
* Dashboard Analytics
* Production-grade Coding Practices

---

## Future Enhancements

* Employee Export to Excel
* Employee Import from Excel
* Activity Logs
* Role & Permission Management
* REST API Module
* API Authentication (Sanctum)
* Unit Testing
* Feature Testing
* Docker Support
* CI/CD Pipeline

---

## Author

**Manish Kumar**

Laravel | PHP | PostgreSQL | Redis | REST API | Repository Pattern | Clean Architecture

---

Built with Laravel 12 and PostgreSQL.
