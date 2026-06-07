# ClinicDesk - Testing & Verification Guide

## Pre-Flight Checklist

Before final submission, verify the following:

### 1. Database Setup
```
[ ] MySQL database "clinicdesk" created
[ ] All 5 tables created with schema.sql
[ ] Foreign key relationships intact
[ ] Default specializations seeded
[ ] .htaccess files in place in upload folders
```

**Command to verify:**
```sql
SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='clinicdesk';
-- Should return: 5
```

### 2. Default Accounts
The system auto-seeds on first load:
```
[ ] Admin account: admin@clinic.local / admin123
[ ] Doctor account: dr.smith@clinic.local / doctor123  (with specialization)
[ ] Patient account: patient@clinic.local / patient123
```

### 3. Core Classes Testing

#### Auth Class
```
[ ] Login creates $_SESSION['user'] with: id, name, role, email
[ ] Auth::check() returns true after login
[ ] Auth::currentUser() returns full user array
[ ] Auth::role() returns correct role string
[ ] session_regenerate_id(true) was called during login
[ ] Logout destroys session completely
[ ] Accessing page without login redirects to login
[ ] Wrong role accessing admin page shows 403
```

#### Database & Prepared Statements
```
[ ] No MySQL errors about string interpolation
[ ] All user inputs in WHERE clauses use bind_param
[ ] Appointment conflict check prevents double-booking
[ ] Pagination uses LIMIT ? OFFSET ?
```

#### CSRF Protection
```
[ ] All POST forms have hidden csrf_token field
[ ] Submitting form without token gives error
[ ] Old token after logout doesn't work on new session
```

### 4. Authentication Flows

#### Admin Login
```
[ ] Can log in with admin@clinic.local / admin123
[ ] Dashboard shows admin statistics (users, appointments, etc.)
[ ] Sidebar shows admin menu items
[ ] Can access Users, Doctors, Specializations, Appointments, Reports
```

#### Doctor Login
```
[ ] Can log in with doctor@clinic.local / doctor123
[ ] Dashboard shows today's appointments
[ ] Can view own appointment schedule with filters
[ ] Can update appointment status (pending→confirmed→completed)
[ ] Can add prescription to completed appointment
[ ] Cannot see other doctors' appointments
[ ] Cannot access admin panel
```

#### Patient Login
```
[ ] Can log in with patient@clinic.local / patient123
[ ] Dashboard shows active and completed appointments
[ ] Can book new appointment (with doctor, date, time)
[ ] Cannot book same time slot twice (conflict check)
[ ] Cannot book date in past
[ ] Can only cancel pending appointments
[ ] Can view own prescriptions and download PDFs
[ ] Cannot see other patients' data
[ ] Cannot access admin or doctor features
```

### 5. User Management (Admin Only)

#### Create User
```
[ ] Admin can create new patient account
[ ] Admin can create new doctor account
[ ] Password is hashed (not plain text in DB)
[ ] Duplicate email rejected
[ ] Role defaults to 'patient' if invalid
```

#### Edit User
```
[ ] Admin can edit user name, email, phone, role
[ ] Admin cannot change password from here
[ ] Admin can toggle is_active status
[ ] Deactivated user cannot log in
[ ] Admin cannot deactivate own account
```

#### Delete User
```
[ ] Admin can delete users (except self)
[ ] Deleting doctor cascades to delete doctors record
[ ] Deleting user cascades to delete appointments
```

### 6. Doctor Management (Admin Only)

#### Doctor List
```
[ ] All doctors displayed with specialization and fee
[ ] Doctors paginated with ITEMS_PER_PAGE
[ ] Available days shown as comma-separated (Sun,Mon,Tue,...)
```

#### Edit Doctor
```
[ ] Can change specialization
[ ] Can change consultation fee
[ ] Can select available days (checkboxes for Sun-Sat)
[ ] Can add bio textarea
[ ] Can upload doctor photo (JPEG/PNG, max 1MB)
[ ] Photo replaced on next upload (old file deleted)
[ ] Days saved as comma-separated string in DB
```

#### Photo Upload Validation
```
[ ] JPG/PNG files accepted, other formats rejected
[ ] File larger than 1MB rejected
[ ] Invalid image file rejected
[ ] File stored in public/uploads/doctor_photos/
[ ] Old photo deleted when new one uploaded
```

### 7. Specialization Management (Admin Only)

#### List & Create
```
[ ] All specializations displayed
[ ] New specialization can be added
[ ] Duplicate names rejected
```

#### Delete with Safety Check
```
[ ] Cannot delete specialization assigned to doctors
[ ] Error message: "Cannot delete specialization as it is assigned to doctors"
[ ] Can delete unassigned specialization
```

### 8. Appointment System

#### Patient: Book Appointment
```
[ ] Doctor dropdown shows specialization
[ ] Date picker available
[ ] Time slots shown (09:00 to 16:00 in 30-min intervals)
[ ] Can add reason for appointment
[ ] CSRF token required on form
[ ] Cannot book time slot already taken (conflict check)
[ ] Cannot book date in past
[ ] Cannot book on day not in doctor's available_days
[ ] Appointment created with status='pending'
```

#### Doctor: View & Update Appointments
```
[ ] Today's appointments shown at top
[ ] Full appointment list with filters
[ ] Can filter by status (pending/confirmed/completed/cancelled)
[ ] Can filter by date range
[ ] Can update appointment status
[ ] Can add doctor_notes
[ ] "Add Prescription" button appears on completed appointments
[ ] Cannot see other doctors' appointments
```

#### Patient: My Appointments
```
[ ] Shows all own appointments
[ ] Paginated list
[ ] Can filter by status and date range
[ ] Can cancel only pending appointments
[ ] Cancel button is POST form with CSRF
[ ] "View Prescription" link appears only for completed with prescription
[ ] Cannot see other patients' appointments
```

#### Admin: All Appointments
```
[ ] Can see all appointments from all users
[ ] Can filter by doctor, patient name, date range, status
[ ] Can update any appointment status
[ ] Can export to CSV with button
[ ] CSV includes: ID, Patient, Doctor, Date, Time, Status, Reason
```

### 9. Prescription System (Doctor)

#### Create Prescription
```
[ ] Only accessible after appointment marked 'completed'
[ ] Cannot create if prescription already exists
[ ] Requires diagnosis and medications (not notes/file)
[ ] PDF file upload is optional
[ ] PDF validation: must be application/pdf MIME type
[ ] File must be max 3MB
[ ] Filename format: prescription_{appointmentId}_{timestamp}.pdf
[ ] File stored in public/uploads/prescriptions/
```

#### Patient: View Prescriptions
```
[ ] "My Prescriptions" page shows only own prescriptions
[ ] Shows doctor name and appointment date
[ ] Download link available only if file_path is set
```

#### Secure File Download
```
[ ] Patient can download own prescription PDF
[ ] Patient cannot download other patient's PDF (403)
[ ] Doctor can download own prescription only (403 for others)
[ ] Admin can download any prescription
[ ] Direct URL to PDF file gives 403 (blocked by .htaccess)
[ ] Prescription must exist and file must be on disk
```

### 10. Admin Reports

#### Report Filters
```
[ ] Date range filter (required)
[ ] Doctor filter (optional dropdown)
[ ] Status filter (optional)
[ ] Generates filtered appointment list
```

#### CSV Export
```
[ ] "Export to CSV" button present
[ ] CSV headers: ID, Patient, Doctor, Date, Time, Status, Reason
[ ] All filtered appointments included in export
[ ] File downloaded as: appointments_report.csv
```

### 11. Dashboard Statistics

#### Admin Dashboard
```
[ ] Shows: Total Users by role (admin, doctor, patient)
[ ] Shows: Today's appointments count
[ ] Shows: This week's appointments by status
[ ] Shows: Recent 5 appointments table
[ ] Statistics update in real-time
[ ] Uses single efficient queries (no N+1)
```

#### Doctor Dashboard
```
[ ] Shows: Today's appointments prominently
[ ] Shows: Counts - total this month, pending, completed
[ ] Shows: Next 5 upcoming appointments
[ ] Only shows own appointments
```

#### Patient Dashboard
```
[ ] Shows: Active appointments (pending + confirmed)
[ ] Shows: Total completed appointments
[ ] Shows: Total available prescriptions
[ ] Shows: Next upcoming appointment card
[ ] Only shows own data
```

### 12. Security Verification

#### XSS Prevention
```
[ ] Login form: try injecting <script>alert('XSS')</script> in name field
[ ] Should appear escaped in HTML, not executed
[ ] Dynamic output in appointments: names properly escaped
[ ] Flash messages properly escaped
```

#### CSRF Protection
```
[ ] Try submitting form without csrf_token
[ ] Should get 403 error
[ ] csrf_token value changes per session
```

#### SQL Injection
```
[ ] Try email like: admin' OR '1'='1
[ ] Should just search for that literal email, not bypass
[ ] No SQL errors in response
```

#### File Upload Security
```
[ ] Try uploading non-image file as doctor photo
[ ] Should be rejected
[ ] Try uploading image > 1MB
[ ] Should be rejected
[ ] Try uploading non-PDF as prescription
[ ] Should be rejected
[ ] Try accessing /public/uploads/prescriptions/file.pdf directly
[ ] Should get 403 Forbidden
```

#### Authorization
```
[ ] Patient cannot access /index.php?page=admin&action=users
[ ] Patient cannot access /index.php?page=doctor&action=appointments
[ ] Doctor cannot access /index.php?page=admin&action=reports
[ ] Logged-out user redirected to login on any page
```

### 13. Code Quality

#### Naming & Structure
```
[ ] Controllers use PascalCase: DoctorController
[ ] Methods use camelCase: savePrescription()
[ ] Database columns use snake_case: consultation_fee
[ ] No dead code or commented-out blocks
[ ] Clear method names that describe action
```

#### Comments & Documentation
```
[ ] Complex methods have comments explaining purpose
[ ] Model methods have brief description of what they do
[ ] Security-critical code has explanatory comments
[ ] No overly verbose or unnecessary comments
```

#### Prepared Statements
```
[ ] SELECT queries use prepared statements
[ ] INSERT queries use prepared statements
[ ] UPDATE queries use prepared statements
[ ] DELETE queries use prepared statements
[ ] No $sql = "... $var ..." patterns anywhere
```

---

## 🧪 Quick Test Scenarios

### Scenario 1: Complete Patient Flow
1. Login as patient@clinic.local
2. Book appointment with doctor
3. Wait for doctor to confirm
4. Doctor completes appointment and adds prescription
5. Patient downloads prescription
6. Verify prescription file is secure

### Scenario 2: Admin Onboarding
1. Login as admin
2. Create new doctor account
3. Set specialization, fee, available days
4. Upload doctor photo
5. Create new patient account
6. Create appointment for patient with new doctor
7. View all appointments report
8. Export report to CSV

### Scenario 3: Security Boundaries
1. Login as patient
2. Try to access /index.php?page=admin&action=users → should get 403
3. Try to access other patient's prescription → should get 403
4. Logout
5. Try to access any page → should redirect to login
6. Modify csrf_token in form → should fail on submit

---

## 📋 Final Checklist

Before final submission:

- [ ] Database schema matches specification exactly
- [ ] All 5 tables created with correct columns and relationships
- [ ] Default accounts seeded on first run
- [ ] All controllers have proper Auth::requireRole() checks
- [ ] All models use prepared statements exclusively
- [ ] All views use htmlspecialchars() or sanitize() for output
- [ ] All POST forms include CSRF tokens
- [ ] File uploads validate with appropriate methods
- [ ] Pagination works on all list pages
- [ ] Search/filter functionality uses dynamic WHERE clauses
- [ ] Reports generate correctly and export to CSV
- [ ] Prescriptions cannot be accessed directly via URL
- [ ] Only authenticated users can access the system
- [ ] Role-based access enforced at controller level (not just UI)
- [ ] XSS, CSRF, SQL Injection vulnerabilities addressed
- [ ] No passwords or sensitive data in version control
- [ ] No dead code or TODO comments left behind

---

## 🚀 Deployment Checklist

```
[ ] config/database.php has correct credentials
[ ] DEV_MODE set to false in config.php
[ ] public/uploads/ directory exists and is writable
[ ] .htaccess files in place for all upload folders
[ ] All views imported via require/include (no globals)
[ ] Database character set is utf8mb4
[ ] Session settings secure in config.php
[ ] AdminLTE assets are local (no CDN links)
```

---

## 📞 Support

If any tests fail:

1. Check `php error_log` for detailed errors
2. Verify database connection in config/database.php
3. Check that rewrite rules in .htaccess are enabled (mod_rewrite)
4. Verify all permissions on upload directories
5. Confirm default accounts were created by checking users table

