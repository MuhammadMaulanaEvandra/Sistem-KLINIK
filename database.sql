-- Medicare Pro Clinic Management Database Schema
-- To be imported in XAMPP phpMyAdmin (MySQL)

CREATE DATABASE IF NOT EXISTS `clinicgg_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `clinicgg_db`;

-- 1. Patients Table
CREATE TABLE IF NOT EXISTS `patients` (
  `id` VARCHAR(50) PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `gender` VARCHAR(20) NOT NULL,
  `age` INT NOT NULL,
  `address` TEXT NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `reg_date` DATE NOT NULL
) ENGINE=InnoDB;

-- 2. Patient Vitals Table
CREATE TABLE IF NOT EXISTS `patient_vitals` (
  `patient_id` VARCHAR(50) PRIMARY KEY,
  `td` VARCHAR(20) NOT NULL,
  `hr` VARCHAR(20) NOT NULL,
  `temp` VARCHAR(20) NOT NULL,
  `weight` VARCHAR(20) NOT NULL,
  `gula` VARCHAR(20) DEFAULT NULL,
  `asam` VARCHAR(20) DEFAULT NULL,
  `keluhan` TEXT NOT NULL,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Patient Consultations Table
CREATE TABLE IF NOT EXISTS `consultations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` VARCHAR(50) NOT NULL,
  `consult_date` DATE NOT NULL,
  `type` VARCHAR(100) NOT NULL,
  `notes` TEXT NOT NULL,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Queue Management Table
CREATE TABLE IF NOT EXISTS `queues` (
  `no` VARCHAR(20) PRIMARY KEY,
  `patient_id` VARCHAR(50) NOT NULL,
  `time` VARCHAR(10) NOT NULL,
  `poly` VARCHAR(50) NOT NULL,
  `status` VARCHAR(20) NOT NULL,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Payments Table
CREATE TABLE IF NOT EXISTS `payments` (
  `id` VARCHAR(50) PRIMARY KEY,
  `patient_id` VARCHAR(50) NOT NULL,
  `date` DATETIME NOT NULL,
  `service` VARCHAR(100) NOT NULL,
  `method` VARCHAR(50) NOT NULL,
  `amount` INT NOT NULL,
  `status` VARCHAR(20) NOT NULL,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Referrals Table
CREATE TABLE IF NOT EXISTS `referrals` (
  `id` VARCHAR(50) PRIMARY KEY,
  `patient_name` VARCHAR(100) NOT NULL,
  `hospital` VARCHAR(100) NOT NULL,
  `date` DATE NOT NULL,
  `status` VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- 7. Medicines / Pharmacy Table
CREATE TABLE IF NOT EXISTS `medicines` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `price` INT NOT NULL,
  `stock` INT NOT NULL,
  `max_stock` INT NOT NULL,
  `status` VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- 8. Stock Movement Logs Table
CREATE TABLE IF NOT EXISTS `stock_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `time` VARCHAR(50) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `type` VARCHAR(20) NOT NULL,
  `description` TEXT NOT NULL,
  `amount` VARCHAR(20) NOT NULL,
  `user` VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 9. Database Backup Records
CREATE TABLE IF NOT EXISTS `backups` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `time` VARCHAR(50) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `size` VARCHAR(20) NOT NULL,
  `status` VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- 10. Security Audit Logs Table
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `time` VARCHAR(50) NOT NULL,
  `user` VARCHAR(100) NOT NULL,
  `role` VARCHAR(20) NOT NULL,
  `category` VARCHAR(20) NOT NULL,
  `action` TEXT NOT NULL,
  `ip` VARCHAR(50) NOT NULL
) ENGINE=InnoDB;


-- =========================================================
-- SEED DATA SEEDING
-- =========================================================

-- Seed Patients
INSERT INTO `patients` (`id`, `name`, `gender`, `age`, `address`, `phone`, `reg_date`) VALUES
('PX-2023-0891', 'Rizky Setiawan', 'Laki-laki', 29, 'Jl. Sudirman No. 12, Jakarta', '0812-3456-7890', '2023-10-12'),
('PX-2023-0001', 'Budi Santoso', 'Laki-laki', 45, 'Jl. Merdeka No. 12, Jakarta Pusat', '0812-3456-7890', '2023-10-12'),
('PX-2023-0002', 'Ani Wijaya', 'Perempuan', 28, 'Komp. Melati Blok C-4, Bandung', '0821-9988-7766', '2023-10-15'),
('PX-2023-0003', 'Dedi Pratama', 'Laki-laki', 34, 'Jl. Sudirman No. 88, Surabaya', '0852-1122-3344', '2023-10-18'),
('PX-2023-0004', 'Siti Aminah', 'Perempuan', 31, 'Jl. Kebon Jeruk No. 5, Jakarta', '0813-2233-4455', '2023-10-20'),
('PX-2023-0005', 'Rudi Hermawan', 'Laki-laki', 40, 'Jl. Diponegoro No. 17, Semarang', '0817-6655-4433', '2023-10-22');

-- Seed Vitals
INSERT INTO `patient_vitals` (`patient_id`, `td`, `hr`, `temp`, `weight`, `gula`, `asam`, `keluhan`) VALUES
('PX-2023-0891', '120/80', '80', '36.5', '70', '100', '5.4', 'Pusing berkelanjutan dan mual selama 2 hari terakhir.'),
('PX-2023-0001', '120/80', '78', '36.5', '65', '110', '5.2', 'Nyeri sendi lutut.'),
('PX-2023-0002', '115/75', '82', '36.2', '52', '98', '4.5', 'Demam ringan.'),
('PX-2023-0004', '135/90', '85', '37.8', '58', '145', '6.8', 'Batuk pilek dan demam.');

-- Seed Consultations
INSERT INTO `consultations` (`patient_id`, `consult_date`, `type`, `notes`) VALUES
('PX-2023-0891', '2024-01-12', 'Checkup Rutin', 'ISPA Ringan, Istirahat Cukup.'),
('PX-2023-0891', '2023-12-05', 'Konsultasi', 'Keluhan nyeri punggung bagian bawah.');

-- Seed Queues
INSERT INTO `queues` (`no`, `patient_id`, `time`, `poly`, `status`) VALUES
('A-042', 'PX-2023-0001', '09:15', 'Poli Umum', 'MENUNGGU'),
('A-041', 'PX-2023-0004', '09:00', 'Poli Gigi', 'DIPERIKSA'),
('A-043', 'PX-2023-0002', '09:30', 'Cek Darah', 'MENUNGGU'),
('B-012', 'PX-2023-0005', '10:00', 'Spesialis THT', 'SELESAI');

-- Seed Payments
INSERT INTO `payments` (`id`, `patient_id`, `date`, `service`, `method`, `amount`, `status`) VALUES
('TRX-20240101-001', 'PX-2023-0001', '2026-05-25 09:15:00', 'Poli Umum', 'DEBIT CARD', 245000, 'Success'),
('TRX-20240101-002', 'PX-2023-0004', '2026-05-25 10:30:00', 'Laboratorium', 'ASURANSI', 1150000, 'Success'),
('TRX-20240101-003', 'PX-2023-0005', '2026-05-25 11:20:00', 'Apotek', 'CASH', 45500, 'Pending'),
('TRX-20240101-004', 'PX-2023-0002', '2026-05-25 13:45:00', 'Poli Gigi', 'ASURANSI', 750000, 'Success');

-- Seed Referrals
INSERT INTO `referrals` (`id`, `patient_name`, `hospital`, `date`, `status`) VALUES
('REF-2023-0801', 'Ahmad Subarjo', 'RS Dr. Cipto', '2026-05-12', 'DIKIRIM'),
('REF-2023-0795', 'Siti Aminah', 'RS Medistra', '2026-05-11', 'SELESAI'),
('REF-2023-0788', 'Liem Swie King', 'RS Siloam', '2026-05-10', 'DIBATALKAN'),
('REF-2023-0772', 'Joko Widodo', 'RS Pusat Angkatan Darat', '2026-05-08', 'SELESAI');

-- Seed Medicines
INSERT INTO `medicines` (`id`, `name`, `category`, `price`, `stock`, `max_stock`, `status`) VALUES
(1, 'Amoxicillin 500mg', 'Antibiotik', 12500, 850, 1000, 'Aman'),
(2, 'Paracetamol Syrup', 'Analgesik', 24000, 175, 500, 'Rendah'),
(3, 'Atorvastatin 20mg', 'Kolesterol', 45800, 12, 100, 'Kritis'),
(4, 'Vitamin C 1000mg', 'Suplemen', 8000, 1900, 2000, 'Aman'),
(5, 'Cetirizine 10mg', 'Antihistamin', 15000, 320, 500, 'Aman'),
(6, 'Ibuprofen 400mg', 'Analgesik', 18000, 512, 1000, 'Aman');

-- Seed Stock Logs
INSERT INTO `stock_logs` (`time`, `name`, `type`, `description`, `amount`, `user`) VALUES
('2026-05-24 09:45 WIB', 'Paracetamol 500mg', 'MASUK STOK', 'Restock dari Supplier Utama', '+500', 'Andi Saputra'),
('2026-05-24 10:12 WIB', 'Amoxicillin 250mg', 'KELUAR STOK', 'Resep dr. Sarah (INV-0921)', '-15', 'Budi Raharjo'),
('2026-05-23 14:30 WIB', 'Cetirizine 10mg', 'KELUAR STOK', 'Kadaluwarsa (Pemusnahan)', '-10', 'Andi Saputra'),
('2026-05-23 08:00 WIB', 'Lansoprazole 30mg', 'MASUK STOK', 'Inventarisasi Awal Bulan', '+200', 'Dr. Adrian'),
('2026-05-22 16:20 WIB', 'Amlodipine 5mg', 'KELUAR STOK', 'Resep dr. Iwan (INV-0925)', '-30', 'Budi Raharjo');

-- Seed Backups
INSERT INTO `backups` (`time`, `name`, `size`, `status`) VALUES
('2026-05-24 03:00 WIB', 'MED_BACKUP_20260524_0300.sql', '1.2 GB', 'SUCCESS'),
('2026-05-23 03:00 WIB', 'MED_BACKUP_20260523_0300.sql', '1.18 GB', 'SUCCESS'),
('2026-05-22 03:00 WIB', 'MED_BACKUP_20260522_0300.sql', '0.0 GB', 'FAILED'),
('2026-05-21 03:00 WIB', 'MED_BACKUP_20260521_0300.sql', '1.15 GB', 'SUCCESS');

-- Seed Audit Logs
INSERT INTO `audit_logs` (`time`, `user`, `role`, `category`, `action`, `ip`) VALUES
('2026-05-24 10:15 WIB', 'Andi Saputra', 'ADMIN', 'STOCK', 'Update Stok Paracetamol (Box 50)', '192.168.1.50'),
('2026-05-24 10:08 WIB', 'Dr. Widya Kusuma', 'DOKTER', 'LOGIN', 'Login Berhasil', '192.168.1.102'),
('2026-05-24 09:45 WIB', 'Dr. Clinical Smith', 'OWNER', 'SECURITY', 'Update Pengaturan Klinik (Jam Operasional)', '192.168.1.50'),
('2026-05-24 09:12 WIB', 'Andi Saputra', 'ADMIN', 'UPDATE', 'Hapus Data Pasien #P-10928', '202.10.45.1'),
('2026-05-24 08:30 WIB', 'Siti Kasir', 'STAFF', 'TRANSACTION', 'Input Pembayaran Resep #INV-8872', '192.168.1.55');
