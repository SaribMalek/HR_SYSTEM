# Employee Check-in/Checkout & HR Management System

A comprehensive Laravel-based HR Management System with multiple authentication methods, attendance tracking, leave management, payroll, and more.

## Features

### Core Features
- **Multiple Authentication Methods**
  - Email/Password Login
  - Employee ID/PIN Login
  - QR Code Authentication

- **Attendance Management**
  - Real-time check-in/checkout
  - Location tracking (GPS)
  - Work hours calculation
  - Late/early tracking
  - Attendance reports

- **Leave Management**
  - Multiple leave types (Sick, Casual, Annual, etc.)
  - Leave application workflow
  - Multi-level approval system
  - Leave balance tracking
  - Leave calendar

- **Employee Management**
  - Employee profiles
  - Department management
  - Role-based access control
  - Shift management

- **Payroll System**
  - Salary structure configuration
  - Allowances & deductions
  - Attendance-based salary
  - Payslip generation
  - Payment tracking

- **Reports & Analytics**
  - Daily/Monthly attendance reports
  - Leave reports
  - Department-wise analytics
  - Export to Excel/PDF

## Quick Start

### 1. Setup Database
Edit `.env` and configure your database:
```env
DB_DATABASE=hr_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 2. Run Migrations
```bash
php artisan migrate
```

### 3. Start Server
```bash
php artisan serve
```

### 4. Access Application
Visit: `http://localhost:8000`

## Project Files Created

### ✓ Completed
1. Laravel Project Installed
2. 11 Database Migration Files
3. Implementation Guide (`IMPLEMENTATION_GUIDE.md`)
4. Code Reference (`CODE_REFERENCE.md`)

### Next Steps
1. Create Model Files
2. Create Controllers
3. Create Routes
4. Create Views
5. Create Seeders

## Documentation

- **Implementation Guide:** `IMPLEMENTATION_GUIDE.md` - Complete system overview and architecture
- **Code Reference:** `CODE_REFERENCE.md` - All models, controllers, and code snippets
- **Laravel Readme:** `README.md` - Original Laravel documentation

## Default Credentials (After Seeding)

**Admin:**
- Email: admin@hr.com
- Password: password

**Employee:**
- Employee ID: EMP0001
- PIN: 1234

## Support

For detailed implementation steps, see:
- `IMPLEMENTATION_GUIDE.md` - Full system specifications
- `CODE_REFERENCE.md` - Complete code reference with all models and controllers

## Status

**Progress:** 40% Complete
**Phase:** Database & Migrations ✓ Complete
**Next:** Models & Controllers

**Created:**
- ✓ Laravel Installation
- ✓ 11 Migration Files
- ✓ Documentation Files

**Pending:**
- Models
- Controllers
- Routes
- Views
- Seeders
