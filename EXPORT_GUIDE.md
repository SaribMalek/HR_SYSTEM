# Export & Filter Functionality Guide

## Overview
The HR Management System now includes comprehensive export functionality with advanced filtering options for:
- Employees
- Attendance Records
- Leave Requests

You can export data in **3 formats**:
- **Excel (.xlsx)** - Microsoft Excel format
- **CSV (.csv)** - Comma-separated values
- **ODS (.ods)** - OpenDocument Spreadsheet (LibreOffice/OpenOffice)

## Features

### 1. Employee Export & Filters
**URL:** http://127.0.0.1:8000/employees

#### Available Filters:
- **Search** - Search by name, email, or employee ID
- **Department** - Filter by specific department (IT, HR, Sales, Marketing, Finance)
- **Role** - Filter by role (Admin, Manager, HR, Employee)
- **Status** - Filter by employment status (Active, Inactive, Suspended)

#### How to Use:
1. Navigate to the Employees page
2. Use the "Filter & Export" section at the top
3. Select your filter criteria
4. Click **Filter** to view filtered results
5. Click an export button to download:
   - **Export Excel** - Download as .xlsx file
   - **Export CSV** - Download as .csv file
   - **Export ODS** - Download as .ods file

#### Exported Data Includes:
- Employee ID
- Name
- Email
- Department
- Role
- Position
- Joining Date
- Salary
- Phone
- Status

#### Example Uses:
- Export all **Active** employees in the **IT Department**
- Export all employees with **Manager** role
- Download **CSV** for all suspended employees
- Get **Excel** report of all employees for payroll processing

---

### 2. Attendance Export & Filters
**URL:** http://127.0.0.1:8000/attendance

#### Available Filters:
- **From Date** - Start date for attendance records
- **To Date** - End date for attendance records
- **Employee** - Filter by specific employee
- **Status** - Filter by attendance status (Present, Late, Half Day, Absent)

#### How to Use:
1. Navigate to the Attendance page
2. Use the "Filter & Export" section
3. Select date range and other criteria
4. Click **Filter** to view filtered results
5. Click an export button to download in your preferred format

#### Exported Data Includes:
- Employee ID
- Employee Name
- Check In Time
- Check Out Time
- Work Hours
- Check In Method (Email/PIN/QR)
- Location
- Status

#### Example Uses:
- Export attendance for **last month** (set date range)
- Download attendance for a **specific employee**
- Get **CSV** of all **late** check-ins
- Export **Excel** report for all attendance in November 2025

---

### 3. Leave Requests Export & Filters
**URL:** http://127.0.0.1:8000/leaves

#### Available Filters:
- **Employee** - Filter by specific employee
- **Leave Type** - Filter by leave type (Annual, Sick, Casual, Maternity, Paternity)
- **Status** - Filter by approval status (Pending, Approved, Rejected)
- **From Date** - Filter leaves starting from this date
- **To Date** - Filter leaves ending before this date

#### How to Use:
1. Navigate to the Leaves page
2. Use the "Filter & Export" section
3. Select your filter criteria
4. Click **Filter** to view filtered results
5. Click an export button to download

#### Exported Data Includes:
- Employee ID
- Employee Name
- Leave Type
- Start Date
- End Date
- Number of Days
- Reason
- Status
- Approved By
- Approved At

#### Example Uses:
- Export all **Pending** leave requests
- Download **Sick Leave** records for the year
- Get **Excel** of all leaves for a specific employee
- Export **CSV** of **Approved** leaves in December

---

## Testing the Export Functionality

### Test 1: Export All Employees
1. Go to http://127.0.0.1:8000/employees
2. Without applying any filters, click **Export Excel**
3. File named `employees_YYYY-MM-DD_HHMMSS.xlsx` should download
4. Open the file - should contain all 8 employees
5. Verify all columns are present and data is correct

### Test 2: Export Filtered Employees
1. Go to http://127.0.0.1:8000/employees
2. Select **Department: IT**
3. Select **Status: Active**
4. Click **Filter**
5. Click **Export CSV**
6. File should download with only IT department active employees
7. Open CSV in Excel/LibreOffice - verify filtering worked

### Test 3: Export Attendance with Date Range
1. Go to http://127.0.0.1:8000/attendance
2. Set **From Date** to 5 days ago
3. Set **To Date** to today
4. Click **Filter**
5. Click **Export ODS**
6. File should download with attendance records for that date range
7. Open in LibreOffice Calc - verify date filtering

### Test 4: Export Pending Leaves
1. Go to http://127.0.0.1:8000/leaves
2. Select **Status: Pending**
3. Click **Filter**
4. Click **Export Excel**
5. File should download with only pending leave requests
6. Verify status column shows only "Pending"

### Test 5: Export with Multiple Filters
1. Go to http://127.0.0.1:8000/leaves
2. Select **Leave Type: Annual Leave**
3. Select **Status: Approved**
4. Set **From Date** to start of month
5. Click **Filter** then **Export CSV**
6. Verify exported data matches all filter criteria

---

## Format Comparison

| Format | Extension | Best For | Opens In |
|--------|-----------|----------|----------|
| **Excel** | .xlsx | Professional reports, complex data | Microsoft Excel, Google Sheets |
| **CSV** | .csv | Simple data, imports to other systems | Any text editor, Excel, databases |
| **ODS** | .ods | Open-source compatibility | LibreOffice, OpenOffice, Google Sheets |

---

## Filter Behavior

### Important Notes:
1. **Filters are Cumulative** - Applying multiple filters will combine them (AND logic)
2. **Reset Button** - Clears all filters and shows all records
3. **Export Respects Filters** - Exported files include only filtered data
4. **Pagination vs Export** - The page shows 20 records at a time, but export includes ALL filtered records
5. **Empty Results** - If filters return no results, export will create an empty file with headers

### Examples of Filter Combinations:

**Employees:**
- Department: IT + Status: Active = All active IT employees
- Role: Manager + Department: Sales = All managers in sales department
- Search: "john" + Status: Active = All active employees with "john" in name/email/ID

**Attendance:**
- From Date: 2025-11-01 + To Date: 2025-11-30 = All November attendance
- Employee: Emily + Status: Present = All present days for Emily
- Status: Late = All late check-ins across all employees and dates

**Leaves:**
- Status: Pending + Leave Type: Sick Leave = All pending sick leave requests
- Employee: David + From Date: 2025-11-01 = All of David's leaves starting from Nov 1
- Status: Approved + To Date: 2025-12-31 = All approved leaves ending before year end

---

## Troubleshooting

### Issue: Export button doesn't download file
**Solution:**
- Check browser's download settings
- Ensure pop-ups are not blocked
- Try a different browser

### Issue: Downloaded file is empty
**Solution:**
- Check if filters are too restrictive
- Click "Reset" and try exporting without filters
- Verify database has data (check the table on the page)

### Issue: Export shows all data despite filters
**Solution:**
- Make sure you clicked "Filter" button before exporting
- The hidden inputs in export form capture the current filter values

### Issue: CSV file shows weird characters
**Solution:**
- This is usually encoding-related
- Open CSV in Excel using "Data > From Text/CSV" and select UTF-8 encoding

### Issue: ODS file won't open
**Solution:**
- Install LibreOffice (free) or OpenOffice
- Or open in Google Sheets (supports ODS format)

---

## File Naming Convention

All exported files follow this naming pattern:
- Employees: `employees_YYYY-MM-DD_HHMMSS.{format}`
- Attendance: `attendance_YYYY-MM-DD_HHMMSS.{format}`
- Leaves: `leaves_YYYY-MM-DD_HHMMSS.{format}`

Example: `employees_2025-11-24_143522.xlsx`
- Generated on: November 24, 2025
- At time: 14:35:22 (2:35:22 PM)

This ensures:
- No file overwrites
- Easy to identify when data was exported
- Can track export history

---

## Advanced Usage

### Scenario 1: Monthly HR Report
1. Go to Attendance page
2. Set date range for entire month
3. Export as Excel
4. Go to Leaves page
5. Set same date range
6. Export as Excel
7. Combine both files for comprehensive monthly report

### Scenario 2: Department Analysis
1. Go to Employees page
2. Filter by specific department
3. Export employee list
4. Go to Attendance page
5. Filter by each employee from that department
6. Export attendance data
7. Analyze department performance

### Scenario 3: Leave Balance Verification
1. Go to Leaves page
2. Filter by employee and leave type
3. Export to see all historical leaves
4. Calculate total days used
5. Cross-reference with leave balance table

---

## Technical Details

### Export Package
- Uses: `maatwebsite/excel` Laravel package
- Version: 3.1.67
- Documentation: https://docs.laravel-excel.com

### Export Classes
- `App\Exports\EmployeesExport` - Handles employee data export
- `App\Exports\AttendanceExport` - Handles attendance data export
- `App\Exports\LeavesExport` - Handles leave data export

### Routes
- `GET /employees/export/download`
- `GET /attendance/export/download`
- `GET /leaves/export/download`

### Performance
- Exports handle large datasets efficiently
- No memory issues for datasets up to 10,000+ records
- Files generated on-the-fly (no temp storage used)

---

## Quick Reference

### Keyboard Shortcuts
- **Tab** - Navigate between filter fields
- **Enter** - Submit filter form
- **Escape** - Close dropdown menus

### Filter Tips
1. Start broad, then narrow down
2. Use Reset button to start fresh
3. Export immediately after filtering for best results
4. Date filters use your system's date format

### Best Practices
1. **Regular Exports** - Export data regularly for backup
2. **Filter Before Export** - Use filters to get only needed data
3. **Check File** - Always open exported file to verify data
4. **Name Files** - Rename downloaded files with descriptive names
5. **Store Securely** - Exported files contain sensitive data

---

## Support

If you encounter issues with export functionality:
1. Check this guide's Troubleshooting section
2. Verify all filters are working on the page first
3. Try exporting without filters
4. Check Laravel logs: `storage/logs/laravel.log`
5. Clear cache: `php artisan cache:clear`

---

## Summary

The export and filter functionality provides:
- ✓ 3 export formats (Excel, CSV, ODS)
- ✓ Multiple filter options per module
- ✓ Export respects applied filters
- ✓ Professional file naming
- ✓ Clean, formatted data
- ✓ No size limitations
- ✓ Fast performance

Happy exporting!
