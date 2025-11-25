# Employee Check-in/Checkout & HR Management System
## Complete Implementation Guide

## System Overview

This is a full-featured Laravel-based HR Management System with:
- Multiple authentication methods (Email/Password, Employee ID/PIN, QR Code)
- Check-in/Checkout functionality
- Attendance tracking
- Leave management
- Department & Role management
- Payroll integration
- Comprehensive reporting and analytics

## Database Structure

### 1. Users Table (Extended)
```php
- id
- name
- email
- password
- employee_id (unique)
- pin_code (encrypted)
- qr_code (unique token)
- role_id
- department_id
- position
- joining_date
- salary
- status (active/inactive/suspended)
- phone
- address
- profile_photo
- remember_token
- timestamps
```

### 2. Roles Table
```php
- id
- name (admin/manager/employee/hr)
- permissions (JSON)
- timestamps
```

### 3. Departments Table
```php
- id
- name
- description
- manager_id
- timestamps
```

### 4. Attendances Table
```php
- id
- user_id
- check_in_time
- check_out_time
- check_in_method (email/pin/qr)
- check_in_location (lat/long)
- check_out_location (lat/long)
- work_hours (calculated)
- status (present/late/half-day/absent)
- notes
- timestamps
```

### 5. Leaves Table
```php
- id
- user_id
- leave_type_id
- start_date
- end_date
- days
- reason
- status (pending/approved/rejected)
- approved_by
- approved_at
- attachments
- timestamps
```

### 6. Leave Types Table
```php
- id
- name (sick/casual/annual/maternity)
- days_per_year
- carry_forward
- timestamps
```

### 7. Leave Balances Table
```php
- id
- user_id
- leave_type_id
- year
- total_days
- used_days
- remaining_days
- timestamps
```

### 8. Payrolls Table
```php
- id
- user_id
- month
- year
- basic_salary
- allowances (JSON)
- deductions (JSON)
- gross_salary
- net_salary
- payment_status (pending/paid)
- payment_date
- timestamps
```

### 9. Holidays Table
```php
- id
- name
- date
- type (national/company)
- timestamps
```

### 10. Shifts Table
```php
- id
- name
- start_time
- end_time
- grace_period (minutes)
- timestamps
```

### 11. User Shifts Table
```php
- id
- user_id
- shift_id
- effective_date
- timestamps
```

## Key Features Implementation

### 1. Authentication Methods

#### A. Email/Password Login
- Standard Laravel authentication
- Uses default user credentials

#### B. Employee ID/PIN Login
- Custom authentication guard
- PIN stored encrypted
- Quick check-in interface

#### C. QR Code Authentication
- Generate unique QR code for each employee
- Scan QR code for instant check-in
- QR code contains encrypted user token

### 2. Check-in/Checkout Flow

```
1. Employee authenticates (any method)
2. System checks:
   - If already checked in today
   - Current shift timing
   - Location (if enabled)
3. Record check-in with timestamp
4. On checkout:
   - Calculate work hours
   - Determine status (full-day/half-day)
   - Save checkout timestamp
```

### 3. Attendance Management

Features:
- Real-time attendance dashboard
- Late arrival tracking
- Early departure tracking
- Break time management
- Location-based attendance
- Attendance regularization requests
- Bulk attendance import/export

### 4. Leave Management

Features:
- Leave application submission
- Multi-level approval workflow
- Leave balance tracking
- Leave calendar view
- Leave policy configuration
- Auto-deduction from balance
- Leave carry-forward rules

### 5. Payroll System

Features:
- Salary structure configuration
- Allowances (HRA, TA, DA, etc.)
- Deductions (TDS, PF, ESI, etc.)
- Attendance-based salary calculation
- Payslip generation
- Bank transfer integration ready
- Tax calculation

### 6. Reports & Analytics

Reports Available:
1. Daily/Monthly Attendance Report
2. Leave Balance Report
3. Department-wise Attendance
4. Late Coming Report
5. Early Leaving Report
6. Absenteeism Report
7. Payroll Summary
8. Employee Performance Report
9. Work Hours Analysis
10. Custom Report Builder

### 7. Dashboard Features

#### Employee Dashboard:
- Today's attendance status
- Monthly attendance summary
- Leave balance
- Upcoming holidays
- Pending leave requests
- Latest announcements

#### Admin/HR Dashboard:
- Total employees
- Present/Absent today
- Pending leave requests
- Late arrivals today
- Department-wise stats
- Attendance trends
- Quick actions

## API Endpoints

### Authentication
```
POST /api/login/email
POST /api/login/pin
POST /api/login/qr
POST /api/logout
POST /api/refresh
```

### Attendance
```
POST /api/attendance/checkin
POST /api/attendance/checkout
GET /api/attendance/my-attendance
GET /api/attendance/history
GET /api/attendance/report
```

### Leaves
```
GET /api/leaves
POST /api/leaves/apply
PUT /api/leaves/{id}
DELETE /api/leaves/{id}
GET /api/leaves/balance
POST /api/leaves/approve/{id}
POST /api/leaves/reject/{id}
```

### Employees
```
GET /api/employees
POST /api/employees
PUT /api/employees/{id}
DELETE /api/employees/{id}
GET /api/employees/{id}
GET /api/employees/{id}/attendance
GET /api/employees/{id}/leaves
```

### Payroll
```
GET /api/payroll
POST /api/payroll/generate
GET /api/payroll/{id}
GET /api/payroll/payslip/{id}
```

## Security Features

1. **Authentication**
   - JWT tokens for API
   - Session-based for web
   - Multi-factor authentication option
   - Password encryption
   - PIN encryption

2. **Authorization**
   - Role-based access control
   - Permission-based actions
   - Department-based data access
   - API rate limiting

3. **Data Protection**
   - SQL injection prevention
   - XSS protection
   - CSRF protection
   - Input validation
   - File upload validation

4. **Audit Trail**
   - Log all check-in/out
   - Log all leave approvals
   - Log payroll generation
   - Log user actions
   - IP address tracking

## Middleware

1. **Role Middleware** - Check user role
2. **Permission Middleware** - Check user permissions
3. **Attendance Middleware** - Ensure user is checked in
4. **API Auth Middleware** - Verify API tokens
5. **Admin Middleware** - Admin-only routes
6. **HR Middleware** - HR-only routes

## Frontend Components

### Technologies:
- Blade Templates
- Alpine.js for interactivity
- Tailwind CSS for styling
- Chart.js for analytics
- DataTables for reports
- QR Code Scanner library
- Geolocation API

### Key Pages:
1. Login (with method selection)
2. Dashboard
3. Attendance Management
4. Leave Management
5. Employee Directory
6. Department Management
7. Payroll Management
8. Reports
9. Settings
10. Profile

## Mobile Responsive

- Fully responsive design
- Touch-friendly interfaces
- QR code scanner support
- Location services integration
- Push notifications ready

## Notifications

Types:
1. Email notifications
2. In-app notifications
3. SMS notifications (optional)
4. Push notifications (optional)

Triggers:
- Check-in/out confirmation
- Leave request status
- Payroll generated
- Upcoming leave
- Birthday wishes
- Work anniversary

## Installation Steps

1. Run: `composer install`
2. Copy `.env.example` to `.env`
3. Set database credentials in `.env`
4. Run: `php artisan key:generate`
5. Run: `php artisan migrate`
6. Run: `php artisan db:seed`
7. Run: `php artisan storage:link`
8. Run: `php artisan serve`

## Default Credentials

Admin:
- Email: admin@hr.com
- Password: password

HR:
- Email: hr@hr.com
- Password: password

Employee:
- Email: employee@hr.com
- Password: password
- Employee ID: EMP001
- PIN: 1234

## Configuration

### .env Settings
```
APP_NAME="HR Management System"
APP_URL=http://localhost:8000

DB_DATABASE=hr_management
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587

QR_CODE_ENABLED=true
LOCATION_TRACKING=true
GRACE_PERIOD=15
WORKING_HOURS=8
```

## Future Enhancements

1. Biometric integration
2. Facial recognition
3. Document management
4. Training management
5. Performance reviews
6. Employee onboarding
7. Exit management
8. Asset management
9. Expense management
10. Project time tracking

## Support & Documentation

For detailed documentation of each module, refer to individual files:
- Models documentation in `/docs/models.md`
- API documentation in `/docs/api.md`
- Frontend documentation in `/docs/frontend.md`

## License

Proprietary - All rights reserved
