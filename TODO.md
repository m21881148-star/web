# TODO - ClinicDesk Spec Compliance

## Step 1: Database + model field alignment
- [x] Verified `sql/schema.sql` matches prompt (users/specializations/doctors/appointments/prescriptions)
- [x] Align `AppointmentModel::getById()` output to include `doctor_record_id`
- [x] Update `views/doctor/appointments.php` to use `appt_date/appt_time/reason`
- [x] Fix `PrescriptionController::download()` authorization fields + `file_path`
- [x] Fix `views/dashboard/patient.php` download link to use `file_path`

## Step 2: Prescription creation/download security
- [x] Doctor prescription upload enforces PDF-only (accept type + mime check)
- [x] Max upload size constant is 3MB in config
- [ ] Ensure `DoctorController::savePrescription()` maps form fields to `prescriptions.diagnosis/medications/notes/file_path`

## Step 3: Appointment compliance by role
- [x] Patient booking uses conflict check via `AppointmentModel::create()` + UNIQUE in DB
- [ ] Patient can cancel only when appointment status is `pending`
  - [ ] Add `PatientController::cancelAppointment()` (POST + CSRF)
  - [ ] Add UI in patient dashboard to show cancel pending + form
- [ ] Doctor can update only their own appointments (confirm/complete/cancel)
  - [ ] Restrict `DoctorController::updateStatus()` allowed status values
  - [ ] Ensure appointment belongs to doctor before status update

## Step 4: Admin panel compliance
- [ ] Admin activate/deactivate accounts (`users.is_active`)
- [ ] Prevent delete specialization if used
- [ ] Admin reports: date filter + CSV export

## Step 5: Security checklist
- [x] CSRF::check on all POST via controllers + index.php
- [x] Prepared statements in Database::query
- [ ] Verify XSS escaping across all dynamic outputs

## Step 6: Final checks
- [ ] Smoke test flows for admin/doctor/patient
- [ ] Verify no role can access other users’ appointment/prescription data
- [ ] Produce final report/commit-ready state

