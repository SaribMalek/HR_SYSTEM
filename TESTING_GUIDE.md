# HR Management System - Testing Guide

## System Overview
This is a fully functional HR Management System built with Laravel 11. The system includes:
- Employee Management
- Attendance Tracking
- Leave Management
- Department Management
- Role-based Access

## Access the Application

The application is now configured to show the dashboard instead of the Laravel welcome page.

**URL:** http://127.0.0.1:8000/

## Demo Credentials

The database has been seeded with demo data including 8 users with different roles:

### Admin User
- **Email:** admin@example.com
- **Password:** password
- **Role:** Admin
- **Employee ID:** EMP001

### Manager User
- **Email:** manager@example.com
- **Password:** password
- **Role:** Manager
- **Employee ID:** EMP002

### HR User
- **Email:** hr@example.com
- **Password:** password
- **Role:** HR Specialist
- **Employee ID:** EMP003

### Regular Employees
- **Email:** emily@example.com (Developer)
- **Email:** david@example.com (Sales)
- **Email:** lisa@example.com (Marketing)
- **Email:** robert@example.com (Finance)
- **Email:** anna@example.com (Junior Developer)
- **Password:** password (for all)

## Features to Test

### 1. Dashboard (Home Page)
**URL:** http://127.0.0.1:8000/

The dashboard displays:
- Total active employees count
- Present employees today
- Employees on leave today
- Pending leave requests
- Recent attendance records (last 10 check-ins)
- Department breakdown with employee counts

**What to look for:**
- Statistics should show actual numbers from seeded data
- Recent attendance table shows today's check-ins
- Department cards display employee counts

### 2. Employee Management
**URL:** http://127.0.0.1:8000/employees

**Features to test:**
- View list of all employees (8 employees seeded)
- Click "View" to see employee details
- Click "Edit" to modify employee information
- Click "Add Employee" to create a new employee
- Employee status badges (active/inactive/suspended)

**Test creating a new employee:**
1. Click "Add Employee"
2. Fill in the form with:
   - Name: Test User
   - Email: test@example.com
   - Password: password123
   - Employee ID: EMP009
   - Select a Role (Admin, Manager, HR, or Employee)
   - Select a Department (IT, HR, Sales, Marketing, Finance)
   - Position: Test Position
   - Joining Date: Today's date
   - Salary: 50000
   - Phone: +1234567899
   - Address: Test Address
3. Submit the form
4. Verify the new employee appears in the list

### 3. Attendance Management
**URL:** http://127.0.0.1:8000/attendance

**Features to test:**
- View attendance records for today
- Filter by date using the date picker
- See check-in and check-out times
- View work hours calculated automatically
- See check-in method (email/pin/qr)
- View attendance status

**Seeded Data:**
- All 8 employees have attendance records for the last 5 days
- Each day shows check-in time (around 9:00 AM with random minutes)
- Check-out times are 8+ hours after check-in
- Work hours are automatically calculated

**Test different dates:**
1. Use the date filter to view attendance from previous days
2. Check that records exist for the last 5 days

### 4. Leave Management
**URL:** http://127.0.0.1:8000/leaves

**Features to test:**
- View all leave requests
- See leave status (Pending/Approved/Rejected)
- Approve or reject pending leaves
- Click "Request Leave" to create a new leave request

**Seeded Leave Requests:**
- 4 leave requests with different statuses
- Some pending, some approved
- Various leave types (Annual, Sick, Casual)

**Test creating a new leave request:**
1. Click "Request Leave"
2. Select User (any employee)
3. Select Leave Type (Annual, Sick, Casual, Maternity, Paternity)
4. Enter Start Date (future date)
5. Enter End Date (same or later)
6. Enter Reason
7. Submit
8. Verify it appears in the list with "Pending" status

**Test approving/rejecting leaves:**
1. Find a pending leave request
2. Click "Approve" or "Reject"
3. Verify the status changes

## Database Structure

### Tables Created:
1. **users** - Employees with HR fields (employee_id, role, department, salary, etc.)
2. **roles** - User roles (Admin, Manager, HR, Employee)
3. **departments** - Organizational departments (IT, HR, Sales, Marketing, Finance)
4. **attendances** - Daily check-in/check-out records
5. **leave_types** - Types of leaves (Annual, Sick, Casual, Maternity, Paternity)
6. **leaves** - Leave requests
7. **leave_balances** - Leave balance tracking per employee
8. **holidays** - Company/National holidays
9. **shifts** - Work shifts (Morning, Evening, Night)
10. **user_shifts** - Employee shift assignments
11. **payrolls** - Payroll records

## Seeded Data Summary

### Departments (5):
- IT (3 employees)
- HR (1 employee)
- Sales (1 employee)
- Marketing (1 employee)
- Finance (1 employee)

### Leave Types (5):
- Annual Leave: 20 days/year, carry forward enabled
- Sick Leave: 10 days/year
- Casual Leave: 7 days/year
- Maternity Leave: 90 days/year
- Paternity Leave: 7 days/year

### Shifts (3):
- Morning Shift: 9 AM - 5 PM
- Evening Shift: 2 PM - 10 PM
- Night Shift: 10 PM - 6 AM

### Holidays (5):
- New Year - January 1
- Independence Day - July 4
- Labor Day - September 2
- Thanksgiving - November 28
- Christmas - December 25

## Navigation

The top navigation bar provides quick access to:
- **Dashboard** - Overview and statistics
- **Employees** - Employee management
- **Attendance** - Attendance tracking
- **Leaves** - Leave management

## Technical Details

### Technology Stack:
- Laravel 11
- SQLite Database
- Tailwind CSS (via CDN)
- PHP 8.x

### Key Models:
- User
- Role
- Department
- Attendance
- Leave
- LeaveType
- LeaveBalance
- Holiday
- Shift
- UserShift
- Payroll

### Authentication:
Note: The current implementation does not require login. All features are accessible directly. In a production environment, you would implement Laravel's authentication system.

## Common Issues and Solutions

### Issue: Page shows 404 error
**Solution:** Make sure you're running `php artisan serve` and accessing http://127.0.0.1:8000/

### Issue: No data appears
**Solution:** Run `php artisan migrate:fresh --seed` to reset and reseed the database

### Issue: Database locked error
**Solution:** Close any database viewers and restart the server

### Issue: Styles not loading
**Solution:** Tailwind CSS is loaded via CDN, ensure you have internet connection

## Testing Checklist

- [ ] Dashboard loads and shows statistics
- [ ] Can view list of employees
- [ ] Can view individual employee details
- [ ] Can create a new employee
- [ ] Can edit an employee
- [ ] Can view attendance records
- [ ] Can filter attendance by date
- [ ] Can view leave requests
- [ ] Can create a new leave request
- [ ] Can approve a leave request
- [ ] Can reject a leave request
- [ ] Navigation links work correctly
- [ ] Success/error messages display properly

## Next Steps for Production

1. **Authentication:** Implement Laravel Breeze or Jetstream
2. **Authorization:** Add middleware to restrict access based on roles
3. **Check-in/Check-out:** Add actual check-in and check-out forms
4. **Reports:** Generate attendance and leave reports
5. **Payroll:** Complete payroll processing functionality
6. **Notifications:** Email notifications for leave approvals
7. **File Uploads:** Profile photos and leave attachments
8. **API:** RESTful API for mobile apps
9. **Real-time Updates:** WebSocket for live attendance tracking
10. **Testing:** PHPUnit tests for all features

## Support

If you encounter any issues while testing:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Clear cache: `php artisan cache:clear`
3. Clear config: `php artisan config:clear`
4. Restart server
