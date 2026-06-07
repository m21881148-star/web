# TODO_DB_ALIGNMENT.md

هدف هذا الملف: تنفيذ مواءمة قاعدة البيانات مع نص المواصفات أولاً.

## المطلوب حرفياً من المواصفة
### users
- id
- name
- email (UNIQUE)
- password
- role enum(admin,doctor,patient)
- phone
- avatar
- is_active (TINYINT default 1)
- created_at

### specializations
- id
- name (UNIQUE)

### doctors
- id
- user_id (UNIQUE)
- specialization_id
- bio
- consultation_fee
- available_days (default "Sun,Mon,Tue,Wed,Thu")

### appointments
- id
- patient_id
- doctor_id
- appt_date
- appt_time
- status enum(pending,confirmed,completed,cancelled)
- reason
- doctor_notes
- created_at
- UNIQUE(doctor_id, appt_date, appt_time)

### prescriptions
- id
- appointment_id (UNIQUE)
- diagnosis
- medications
- notes
- file_path
- created_at

## خطوات التنفيذ
1) تعديل `sql/schema.sql` ليطابق المواصفة **حرفياً**.
2) تعديل الـmodels لتستخدم أسماء الحقول الجديدة.
3) تعديل الـcontrollers وviews التي تعتمد على أسماء الحقول/العلاقات.
4) ضبط `config/config.php`:
   - MAX_PRESCRIPTION_SIZE يجب أن يكون 3MB
   - مسارات رفع ملفات الوصفات حسب `file_path`.
5) بعد مواءمة الـDB: إعادة تنفيذ فحص التوافق لباقي الميزات (Auth, Roles, CSRF, Reports CSV...).

## مخرجات مطلوبة بعد الخطوة 1
- `sql/schema.sql` يعكس جدول users/doctors/appointments/prescriptions تماماً كما في النص.
- وجود UNIQUE على (doctor_id, appt_date, appt_time).
- وجود UNIQUE على `prescriptions.appointment_id`.

## ملاحظة
بعد تنفيذ Step 1، سيتم تحديث الـTODO الخاص بالميزات الأخرى بالتحديد (CSRF/role/cancel pending/CSV/PDF size=3MB/is_active).



