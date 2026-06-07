-- =============================================
-- ClinicDesk Database Schema
-- يجب تنفيذ هذا الملف كاملاً
-- =============================================

-- حذف قاعدة البيانات إذا كانت موجودة (لإعادة إنشاء نظيفة)
DROP DATABASE IF EXISTS clinicdesk;

-- إنشاء قاعدة البيانات
CREATE DATABASE clinicdesk 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE clinicdesk;

-- ====================== users ======================
CREATE TABLE users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120)  NOT NULL,
    email       VARCHAR(180)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,
    role        ENUM('admin','doctor','patient') NOT NULL DEFAULT 'patient',
    phone       VARCHAR(20)   DEFAULT NULL,
    avatar      VARCHAR(255)  DEFAULT NULL,
    is_active   TINYINT(1)    NOT NULL DEFAULT 1,
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ====================== specializations ======================
CREATE TABLE specializations (
    id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ====================== doctors ======================
CREATE TABLE doctors (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id            INT UNSIGNED NOT NULL UNIQUE,
    specialization_id  INT UNSIGNED NOT NULL,
    bio                TEXT         DEFAULT NULL,
    photo              VARCHAR(255) DEFAULT NULL,
    consultation_fee   DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    available_days     VARCHAR(50)  NOT NULL DEFAULT 'Sun,Mon,Tue,Wed,Thu',
    FOREIGN KEY (user_id)           REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (specialization_id) REFERENCES specializations(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ====================== appointments ======================
CREATE TABLE appointments (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id    INT UNSIGNED NOT NULL,
    doctor_id     INT UNSIGNED NOT NULL,
    appt_date     DATE         NOT NULL,
    appt_time     TIME         NOT NULL,
    status        ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
    reason        VARCHAR(255) DEFAULT NULL,
    doctor_notes  TEXT         DEFAULT NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY no_double_booking (doctor_id, appt_date, appt_time),
    FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id)  REFERENCES doctors(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ====================== prescriptions ======================
CREATE TABLE prescriptions (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    appointment_id  INT UNSIGNED NOT NULL UNIQUE,
    diagnosis       TEXT         NOT NULL,
    medications     TEXT         NOT NULL,
    notes           TEXT         DEFAULT NULL,
    file_path       VARCHAR(255) DEFAULT NULL,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- إدراج بيانات أولية (اختياري)
-- =============================================
INSERT INTO specializations (name) VALUES 
('General Practice'), ('Cardiology'), ('Dermatology'), 
('Pediatrics'), ('Orthopedics'), ('Neurology');

-- NOTE: الحسابات الافتراضية (admin, doctor, patient) سيتم إنشاؤها تلقائياً عبر index.php