-- ====================================================================
-- NEUROVAULT DATABASE ENHANCEMENT MIGRATION
-- Adds structured prescriptions, inpatient treatment plans,
-- and longitudinal admission details.
-- Safe to run on existing MySQL databases (port 3307).
-- ====================================================================

-- 1. Inpatient Ward Enhancements: Add clinical fields to admissions table
ALTER TABLE `admissions`
  ADD COLUMN IF NOT EXISTS `doctor_id` INT NULL AFTER `visit_id`,
  ADD COLUMN IF NOT EXISTS `admission_reason` TEXT NULL AFTER `room_number`,
  ADD COLUMN IF NOT EXISTS `treatment_plan` TEXT NULL AFTER `admission_reason`,
  ADD COLUMN IF NOT EXISTS `discharge_notes` TEXT NULL AFTER `discharge_date`;

-- 2. Structured Prescription and Medication Dosage Table
CREATE TABLE IF NOT EXISTS `consultation_prescriptions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `consultation_id` INT NULL,
  `visit_id` INT NOT NULL,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `medicine_name` VARCHAR(150) NOT NULL,
  `dosage_strength` VARCHAR(50) NULL,
  `dose_per_admin` VARCHAR(50) NULL,
  `route` VARCHAR(50) DEFAULT 'Oral',
  `frequency` VARCHAR(50) DEFAULT 'Twice Daily (BD)',
  `duration` VARCHAR(50) DEFAULT '7 Days',
  `instructions` VARCHAR(255) NULL,
  `quantity` INT DEFAULT 1,
  `change_type` ENUM('New', 'Continued', 'Increased', 'Reduced', 'Stopped', 'Replaced') DEFAULT 'New',
  `change_reason` VARCHAR(255) NULL,
  `previous_dose` VARCHAR(100) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (`visit_id`),
  INDEX (`patient_id`),
  INDEX (`consultation_id`),
  INDEX (`doctor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Inpatient Treatment Plans Table (for multi-entry therapy & clinical instructions)
CREATE TABLE IF NOT EXISTS `inpatient_treatment_plans` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `admission_id` INT NOT NULL,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `treatment_description` TEXT NOT NULL,
  `therapy_instructions` TEXT NULL,
  `medication_orders` TEXT NULL,
  `clinical_observations` TEXT NULL,
  `start_date` DATE NULL,
  `end_date` DATE NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX (`admission_id`),
  INDEX (`patient_id`),
  INDEX (`doctor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
