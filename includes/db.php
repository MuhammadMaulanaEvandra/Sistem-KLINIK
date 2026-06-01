<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection Parameters (default for XAMPP)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'clinicgg_db');

$conn = null;
$db_error = false;

// Try to connect to MySQL
try {
    // Connect without database first to ensure it exists or can be created
    $conn = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    // Create database if not exists
    $conn->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->exec("USE `" . DB_NAME . "`");
    
    // Check and initialize tables if they don't exist
    db_initialize_tables($conn);
    
    // Load fresh data from MySQL to Session for page rendering
    db_load_from_mysql($conn);
    
    // Register shutdown function to write session modifications back to MySQL
    register_shutdown_function('db_sync_to_mysql_shutdown');
    
} catch (PDOException $e) {
    // If MySQL connection fails (e.g. XAMPP MySQL is not started), fall back to session-only storage
    $db_error = $e->getMessage();
    
    // Fallback: Seed session arrays if session is empty and DB is offline
    if (!isset($_SESSION['seeded'])) {
        db_seed_session_fallback();
    }
}

// Function to initialize tables and insert seed data
function db_initialize_tables($pdo) {
    // 1. Patients Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `patients` (
      `id` VARCHAR(50) PRIMARY KEY,
      `name` VARCHAR(100) NOT NULL,
      `gender` VARCHAR(20) NOT NULL,
      `age` INT NOT NULL,
      `address` TEXT NOT NULL,
      `phone` VARCHAR(20) NOT NULL,
      `reg_date` DATE NOT NULL
    ) ENGINE=InnoDB");

    // 2. Patient Vitals Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `patient_vitals` (
      `patient_id` VARCHAR(50) PRIMARY KEY,
      `td` VARCHAR(20) NOT NULL,
      `hr` VARCHAR(20) NOT NULL,
      `temp` VARCHAR(20) NOT NULL,
      `weight` VARCHAR(20) NOT NULL,
      `gula` VARCHAR(20) DEFAULT NULL,
      `asam` VARCHAR(20) DEFAULT NULL,
      `keluhan` TEXT NOT NULL,
      FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 3. Consultations Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `consultations` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `patient_id` VARCHAR(50) NOT NULL,
      `consult_date` DATE NOT NULL,
      `type` VARCHAR(100) NOT NULL,
      `notes` TEXT NOT NULL,
      FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 4. Queues Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `queues` (
      `no` VARCHAR(20) PRIMARY KEY,
      `patient_id` VARCHAR(50) NOT NULL,
      `time` VARCHAR(10) NOT NULL,
      `poly` VARCHAR(50) NOT NULL,
      `status` VARCHAR(20) NOT NULL,
      FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 5. Payments Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `payments` (
      `id` VARCHAR(50) PRIMARY KEY,
      `patient_id` VARCHAR(50) NOT NULL,
      `date` DATETIME NOT NULL,
      `service` VARCHAR(100) NOT NULL,
      `method` VARCHAR(50) NOT NULL,
      `amount` INT NOT NULL,
      `status` VARCHAR(20) NOT NULL,
      FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 6. Referrals Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `referrals` (
      `id` VARCHAR(50) PRIMARY KEY,
      `patient_name` VARCHAR(100) NOT NULL,
      `hospital` VARCHAR(100) NOT NULL,
      `date` DATE NOT NULL,
      `status` VARCHAR(20) NOT NULL
    ) ENGINE=InnoDB");

    // 7. Medicines Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `medicines` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `name` VARCHAR(100) NOT NULL,
      `category` VARCHAR(50) NOT NULL,
      `price` INT NOT NULL,
      `stock` INT NOT NULL,
      `max_stock` INT NOT NULL,
      `status` VARCHAR(20) NOT NULL
    ) ENGINE=InnoDB");

    // 8. Stock Logs Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `stock_logs` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `time` VARCHAR(50) NOT NULL,
      `name` VARCHAR(100) NOT NULL,
      `type` VARCHAR(20) NOT NULL,
      `description` TEXT NOT NULL,
      `amount` VARCHAR(20) NOT NULL,
      `user` VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB");

    // 9. Backups Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `backups` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `time` VARCHAR(50) NOT NULL,
      `name` VARCHAR(100) NOT NULL,
      `size` VARCHAR(20) NOT NULL,
      `status` VARCHAR(20) NOT NULL
    ) ENGINE=InnoDB");

    // 10. Audit Logs Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `audit_logs` (
      `id` INT AUTO_INCREMENT PRIMARY KEY,
      `time` VARCHAR(50) NOT NULL,
      `user` VARCHAR(100) NOT NULL,
      `role` VARCHAR(20) NOT NULL,
      `category` VARCHAR(20) NOT NULL,
      `action` TEXT NOT NULL,
      `ip` VARCHAR(50) NOT NULL
    ) ENGINE=InnoDB");

    // Check if patients table is empty, if so, seed everything
    $count = $pdo->query("SELECT COUNT(*) FROM `patients`")->fetchColumn();
    if ($count == 0) {
        // Seed Patients
        $pdo->exec("INSERT INTO `patients` (`id`, `name`, `gender`, `age`, `address`, `phone`, `reg_date`) VALUES
        ('PX-2023-0891', 'Rizky Setiawan', 'Laki-laki', 29, 'Jl. Sudirman No. 12, Jakarta', '0812-3456-7890', '2023-10-12'),
        ('PX-2023-0001', 'Budi Santoso', 'Laki-laki', 45, 'Jl. Merdeka No. 12, Jakarta Pusat', '0812-3456-7890', '2023-10-12'),
        ('PX-2023-0002', 'Ani Wijaya', 'Perempuan', 28, 'Komp. Melati Blok C-4, Bandung', '0821-9988-7766', '2023-10-15'),
        ('PX-2023-0003', 'Dedi Pratama', 'Laki-laki', 34, 'Jl. Sudirman No. 88, Surabaya', '0852-1122-3344', '2023-10-18'),
        ('PX-2023-0004', 'Siti Aminah', 'Perempuan', 31, 'Jl. Kebon Jeruk No. 5, Jakarta', '0813-2233-4455', '2023-10-20'),
        ('PX-2023-0005', 'Rudi Hermawan', 'Laki-laki', 40, 'Jl. Diponegoro No. 17, Semarang', '0817-6655-4433', '2023-10-22')");

        // Seed Vitals
        $pdo->exec("INSERT INTO `patient_vitals` (`patient_id`, `td`, `hr`, `temp`, `weight`, `gula`, `asam`, `keluhan`) VALUES
        ('PX-2023-0891', '120/80', '80', '36.5', '70', '100', '5.4', 'Pusing berkelanjutan dan mual selama 2 hari terakhir.'),
        ('PX-2023-0001', '120/80', '78', '36.5', '65', '110', '5.2', 'Nyeri sendi lutut.'),
        ('PX-2023-0002', '115/75', '82', '36.2', '52', '98', '4.5', 'Demam ringan.'),
        ('PX-2023-0004', '135/90', '85', '37.8', '58', '145', '6.8', 'Batuk pilek dan demam.')");

        // Seed Consultations
        $pdo->exec("INSERT INTO `consultations` (`patient_id`, `consult_date`, `type`, `notes`) VALUES
        ('PX-2023-0891', '2024-01-12', 'Checkup Rutin', 'ISPA Ringan, Istirahat Cukup.'),
        ('PX-2023-0891', '2023-12-05', 'Konsultasi', 'Keluhan nyeri punggung bagian bawah.')");

        // Seed Queues
        $pdo->exec("INSERT INTO `queues` (`no`, `patient_id`, `time`, `poly`, `status`) VALUES
        ('A-042', 'PX-2023-0001', '09:15', 'Poli Umum', 'MENUNGGU'),
        ('A-041', 'PX-2023-0004', '09:00', 'Poli Gigi', 'DIPERIKSA'),
        ('A-043', 'PX-2023-0002', '09:30', 'Cek Darah', 'MENUNGGU'),
        ('B-012', 'PX-2023-0005', '10:00', 'Spesialis THT', 'SELESAI')");

        // Seed Payments
        $pdo->exec("INSERT INTO `payments` (`id`, `patient_id`, `date`, `service`, `method`, `amount`, `status`) VALUES
        ('TRX-20240101-001', 'PX-2023-0001', '2026-05-25 09:15:00', 'Poli Umum', 'DEBIT CARD', 245000, 'Success'),
        ('TRX-20240101-002', 'PX-2023-0004', '2026-05-25 10:30:00', 'Laboratorium', 'ASURANSI', 1150000, 'Success'),
        ('TRX-20240101-003', 'PX-2023-0005', '2026-05-25 11:20:00', 'Apotek', 'CASH', 45500, 'Pending'),
        ('TRX-20240101-004', 'PX-2023-0002', '2026-05-25 13:45:00', 'Poli Gigi', 'ASURANSI', 750000, 'Success')");

        // Seed Referrals
        $pdo->exec("INSERT INTO `referrals` (`id`, `patient_name`, `hospital`, `date`, `status`) VALUES
        ('REF-2023-0801', 'Ahmad Subarjo', 'RS Dr. Cipto', '2026-05-12', 'DIKIRIM'),
        ('REF-2023-0795', 'Siti Aminah', 'RS Medistra', '2026-05-11', 'SELESAI'),
        ('REF-2023-0788', 'Liem Swie King', 'RS Siloam', '2026-05-10', 'DIBATALKAN'),
        ('REF-2023-0772', 'Joko Widodo', 'RS Pusat Angkatan Darat', '2026-05-08', 'SELESAI')");

        // Seed Medicines
        $pdo->exec("INSERT INTO `medicines` (`id`, `name`, `category`, `price`, `stock`, `max_stock`, `status`) VALUES
        (1, 'Amoxicillin 500mg', 'Antibiotik', 12500, 850, 1000, 'Aman'),
        (2, 'Paracetamol Syrup', 'Analgesik', 24000, 175, 500, 'Rendah'),
        (3, 'Atorvastatin 20mg', 'Kolesterol', 45800, 12, 100, 'Kritis'),
        (4, 'Vitamin C 1000mg', 'Suplemen', 8000, 1900, 2000, 'Aman'),
        (5, 'Cetirizine 10mg', 'Antihistamin', 15000, 320, 500, 'Aman'),
        (6, 'Ibuprofen 400mg', 'Analgesik', 18000, 512, 1000, 'Aman')");

        // Seed Stock Logs
        $pdo->exec("INSERT INTO `stock_logs` (`time`, `name`, `type`, `description`, `amount`, `user`) VALUES
        ('2026-05-24 09:45 WIB', 'Paracetamol 500mg', 'MASUK STOK', 'Restock dari Supplier Utama', '+500', 'Andi Saputra'),
        ('2026-05-24 10:12 WIB', 'Amoxicillin 250mg', 'KELUAR STOK', 'Resep dr. Sarah (INV-0921)', '-15', 'Budi Raharjo'),
        ('2026-05-23 14:30 WIB', 'Cetirizine 10mg', 'KELUAR STOK', 'Kadaluwarsa (Pemusnahan)', '-10', 'Andi Saputra'),
        ('2026-05-23 08:00 WIB', 'Lansoprazole 30mg', 'MASUK STOK', 'Inventarisasi Awal Bulan', '+200', 'Dr. Adrian'),
        ('2026-05-22 16:20 WIB', 'Amlodipine 5mg', 'KELUAR STOK', 'Resep dr. Iwan (INV-0925)', '-30', 'Budi Raharjo')");

        // Seed Backups
        $pdo->exec("INSERT INTO `backups` (`time`, `name`, `size`, `status`) VALUES
        ('2026-05-24 03:00 WIB', 'MED_BACKUP_20260524_0300.sql', '1.2 GB', 'SUCCESS'),
        ('2026-05-23 03:00 WIB', 'MED_BACKUP_20260523_0300.sql', '1.18 GB', 'SUCCESS'),
        ('2026-05-22 03:00 WIB', 'MED_BACKUP_20260522_0300.sql', '0.0 GB', 'FAILED'),
        ('2026-05-21 03:00 WIB', 'MED_BACKUP_20260521_0300.sql', '1.15 GB', 'SUCCESS')");

        // Seed Audit Logs
        $pdo->exec("INSERT INTO `audit_logs` (`time`, `user`, `role`, `category`, `action`, `ip`) VALUES
        ('2026-05-24 10:15 WIB', 'Andi Saputra', 'ADMIN', 'STOCK', 'Update Stok Paracetamol (Box 50)', '192.168.1.50'),
        ('2026-05-24 10:08 WIB', 'Dr. Widya Kusuma', 'DOKTER', 'LOGIN', 'Login Berhasil', '192.168.1.102'),
        ('2026-05-24 09:45 WIB', 'Dr. Clinical Smith', 'OWNER', 'SECURITY', 'Update Pengaturan Klinik (Jam Operasional)', '192.168.1.50'),
        ('2026-05-24 09:12 WIB', 'Andi Saputra', 'ADMIN', 'UPDATE', 'Hapus Data Pasien #P-10928', '202.10.45.1'),
        ('2026-05-24 08:30 WIB', 'Siti Kasir', 'STAFF', 'TRANSACTION', 'Input Pembayaran Resep #INV-8872', '192.168.1.55')");
    }
}

// Load database tables into PHP Session arrays
function db_load_from_mysql($pdo) {
    // 1. Patients
    $patients_raw = $pdo->query("SELECT * FROM `patients`")->fetchAll();
    $patients = [];
    foreach ($patients_raw as $p) {
        // Fetch vitals
        $stmt_vit = $pdo->prepare("SELECT * FROM `patient_vitals` WHERE `patient_id` = ?");
        $stmt_vit->execute([$p['id']]);
        $vit = $stmt_vit->fetch();
        
        $vitals_data = null;
        if ($vit) {
            $vitals_data = [
                'td' => $vit['td'],
                'hr' => $vit['hr'],
                'temp' => $vit['temp'],
                'weight' => $vit['weight'],
                'gula' => $vit['gula'],
                'asam' => $vit['asam'],
                'keluhan' => $vit['keluhan']
            ];
        }
        
        // Fetch consultations
        $stmt_cons = $pdo->prepare("SELECT `consult_date` as `date`, `type`, `notes` FROM `consultations` WHERE `patient_id` = ? ORDER BY `id` ASC");
        $stmt_cons->execute([$p['id']]);
        $consultations = $stmt_cons->fetchAll();
        
        $patients[] = [
            'id' => $p['id'],
            'name' => $p['name'],
            'gender' => $p['gender'],
            'age' => (int)$p['age'],
            'address' => $p['address'],
            'phone' => $p['phone'],
            'reg_date' => $p['reg_date'],
            'vitals' => $vitals_data,
            'consultations' => $consultations
        ];
    }
    $_SESSION['patients'] = $patients;
    
    // 2. Queues
    $_SESSION['queues'] = $pdo->query("SELECT * FROM `queues`")->fetchAll();
    
    // 3. Payments
    $_SESSION['payments'] = $pdo->query("SELECT * FROM `payments`")->fetchAll();
    
    // 4. Referrals
    $_SESSION['referrals'] = $pdo->query("SELECT * FROM `referrals`")->fetchAll();
    
    // 5. Medicines
    $meds = $pdo->query("SELECT * FROM `medicines`")->fetchAll();
    foreach ($meds as &$m) {
        $m['id'] = (int)$m['id'];
        $m['price'] = (int)$m['price'];
        $m['stock'] = (int)$m['stock'];
        $m['max_stock'] = (int)$m['max_stock'];
    }
    unset($m);
    $_SESSION['medicines'] = $meds;
    
    // 6. Stock Logs
    $logs = $pdo->query("SELECT * FROM `stock_logs` ORDER BY `id` DESC")->fetchAll();
    foreach ($logs as &$l) {
        $l['desc'] = $l['description'];
    }
    unset($l);
    $_SESSION['stock_logs'] = $logs;
    
    // 7. Backups
    $_SESSION['backups'] = $pdo->query("SELECT * FROM `backups` ORDER BY `id` DESC")->fetchAll();
    
    // 8. Audit Logs
    $_SESSION['audit_logs'] = $pdo->query("SELECT * FROM `audit_logs` ORDER BY `id` DESC")->fetchAll();
    
    $_SESSION['seeded'] = true;
}

// Shutdown function to write session data back to MySQL
function db_sync_to_mysql_shutdown() {
    // Reconnect to DB
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        
        // Disable foreign key constraints during synchronization truncate/inserts
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        
        // 1. Sync Patients & Vitals & Consultations
        $pdo->exec("TRUNCATE TABLE `patient_vitals`");
        $pdo->exec("TRUNCATE TABLE `consultations`");
        $pdo->exec("TRUNCATE TABLE `patients`");
        
        $ins_pat = $pdo->prepare("INSERT INTO `patients` (`id`, `name`, `gender`, `age`, `address`, `phone`, `reg_date`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins_vit = $pdo->prepare("INSERT INTO `patient_vitals` (`patient_id`, `td`, `hr`, `temp`, `weight`, `gula`, `asam`, `keluhan`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $ins_cons = $pdo->prepare("INSERT INTO `consultations` (`patient_id`, `consult_date`, `type`, `notes`) VALUES (?, ?, ?, ?)");
        
        if (isset($_SESSION['patients'])) {
            foreach ($_SESSION['patients'] as $p) {
                $ins_pat->execute([$p['id'], $p['name'], $p['gender'], $p['age'], $p['address'], $p['phone'], $p['reg_date']]);
                
                if ($p['vitals'] !== null) {
                    $v = $p['vitals'];
                    $ins_vit->execute([$p['id'], $v['td'], $v['hr'], $v['temp'], $v['weight'], $v['gula'], $v['asam'], $v['keluhan']]);
                }
                
                if (!empty($p['consultations'])) {
                    foreach ($p['consultations'] as $c) {
                        $ins_cons->execute([$p['id'], $c['date'], $c['type'], $c['notes']]);
                    }
                }
            }
        }
        
        // 2. Sync Queues
        $pdo->exec("TRUNCATE TABLE `queues`");
        $ins_q = $pdo->prepare("INSERT INTO `queues` (`no`, `patient_id`, `time`, `poly`, `status`) VALUES (?, ?, ?, ?, ?)");
        if (isset($_SESSION['queues'])) {
            foreach ($_SESSION['queues'] as $q) {
                $ins_q->execute([$q['no'], $q['patient_id'], $q['time'], $q['poly'], $q['status']]);
            }
        }
        
        // 3. Sync Payments
        $pdo->exec("TRUNCATE TABLE `payments`");
        $ins_pay = $pdo->prepare("INSERT INTO `payments` (`id`, `patient_id`, `date`, `service`, `method`, `amount`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (isset($_SESSION['payments'])) {
            foreach ($_SESSION['payments'] as $pay) {
                $ins_pay->execute([$pay['id'], $pay['patient_id'], $pay['date'], $pay['service'], $pay['method'], $pay['amount'], $pay['status']]);
            }
        }
        
        // 4. Sync Referrals
        $pdo->exec("TRUNCATE TABLE `referrals`");
        $ins_ref = $pdo->prepare("INSERT INTO `referrals` (`id`, `patient_name`, `hospital`, `date`, `status`) VALUES (?, ?, ?, ?, ?)");
        if (isset($_SESSION['referrals'])) {
            foreach ($_SESSION['referrals'] as $ref) {
                $ins_ref->execute([$ref['id'], $ref['patient_name'], $ref['hospital'], $ref['date'], $ref['status']]);
            }
        }
        
        // 5. Sync Medicines
        $pdo->exec("TRUNCATE TABLE `medicines`");
        $ins_med = $pdo->prepare("INSERT INTO `medicines` (`id`, `name`, `category`, `price`, `stock`, `max_stock`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (isset($_SESSION['medicines'])) {
            foreach ($_SESSION['medicines'] as $med) {
                $ins_med->execute([$med['id'], $med['name'], $med['category'], $med['price'], $med['stock'], $med['max_stock'], $med['status']]);
            }
        }
        
        // 6. Sync Stock Logs
        $pdo->exec("TRUNCATE TABLE `stock_logs`");
        $ins_log = $pdo->prepare("INSERT INTO `stock_logs` (`time`, `name`, `type`, `description`, `amount`, `user`) VALUES (?, ?, ?, ?, ?, ?)");
        if (isset($_SESSION['stock_logs'])) {
            foreach (array_reverse($_SESSION['stock_logs']) as $log) { // Keep chronological insert ordering
                $description = isset($log['desc']) ? $log['desc'] : (isset($log['description']) ? $log['description'] : '');
                $ins_log->execute([$log['time'], $log['name'], $log['type'], $description, $log['amount'], $log['user']]);
            }
        }
        
        // 7. Sync Backups
        $pdo->exec("TRUNCATE TABLE `backups`");
        $ins_bk = $pdo->prepare("INSERT INTO `backups` (`time`, `name`, `size`, `status`) VALUES (?, ?, ?, ?)");
        if (isset($_SESSION['backups'])) {
            foreach (array_reverse($_SESSION['backups']) as $b) {
                $ins_bk->execute([$b['time'], $b['name'], $b['size'], $b['status']]);
            }
        }
        
        // 8. Sync Audit Logs
        $pdo->exec("TRUNCATE TABLE `audit_logs`");
        $ins_aud = $pdo->prepare("INSERT INTO `audit_logs` (`time`, `user`, `role`, `category`, `action`, `ip`) VALUES (?, ?, ?, ?, ?, ?)");
        if (isset($_SESSION['audit_logs'])) {
            foreach (array_reverse($_SESSION['audit_logs']) as $aud) {
                $ins_aud->execute([$aud['time'], $aud['user'], $aud['role'], $aud['category'], $aud['action'], $aud['ip']]);
            }
        }
        
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
        
    } catch (Throwable $e) {
        file_put_contents("mysql_sync_error.log", date('Y-m-d H:i:s') . " - Shutdown Sync Error: " . $e->getMessage() . "\n", FILE_APPEND);
    }
}

// Fallback seed seeder (MySQL database offline fallback)
function db_seed_session_fallback() {
    $_SESSION['patients'] = [
        [
            'id' => 'PX-2023-0891',
            'name' => 'Rizky Setiawan',
            'gender' => 'Laki-laki',
            'age' => 29,
            'address' => 'Jl. Sudirman No. 12, Jakarta',
            'phone' => '0812-3456-7890',
            'reg_date' => '2023-10-12',
            'vitals' => [
                'td' => '120/80', 'hr' => '80', 'temp' => '36.5', 'weight' => '70',
                'gula' => '100', 'asam' => '5.4', 'keluhan' => 'Pusing berkelanjutan dan mual.'
            ],
            'consultations' => [
                ['date' => '2024-01-12', 'type' => 'Checkup Rutin', 'notes' => 'ISPA Ringan, Istirahat Cukup.'],
                ['date' => '2023-12-05', 'type' => 'Konsultasi', 'notes' => 'Keluhan nyeri punggung.']
            ]
        ],
        [
            'id' => 'PX-2023-0001',
            'name' => 'Budi Santoso',
            'gender' => 'Laki-laki',
            'age' => 45,
            'address' => 'Jl. Merdeka No. 12, Jakarta Pusat',
            'phone' => '0812-3456-7890',
            'reg_date' => '2023-10-12',
            'vitals' => [
                'td' => '120/80', 'hr' => '78', 'temp' => '36.5', 'weight' => '65',
                'gula' => '110', 'asam' => '5.2', 'keluhan' => 'Nyeri sendi lutut.'
            ],
            'consultations' => []
        ],
        [
            'id' => 'PX-2023-0002',
            'name' => 'Ani Wijaya',
            'gender' => 'Perempuan',
            'age' => 28,
            'address' => 'Komp. Melati Blok C-4, Bandung',
            'phone' => '0821-9988-7766',
            'reg_date' => '2023-10-15',
            'vitals' => [
                'td' => '115/75', 'hr' => '82', 'temp' => '36.2', 'weight' => '52',
                'gula' => '98', 'asam' => '4.5', 'keluhan' => 'Demam ringan.'
            ],
            'consultations' => []
        ],
        [
            'id' => 'PX-2023-0003',
            'name' => 'Dedi Pratama',
            'gender' => 'Laki-laki',
            'age' => 34,
            'address' => 'Jl. Sudirman No. 88, Surabaya',
            'phone' => '0852-1122-3344',
            'reg_date' => '2023-10-18',
            'vitals' => null,
            'consultations' => []
        ],
        [
            'id' => 'PX-2023-0004',
            'name' => 'Siti Aminah',
            'gender' => 'Perempuan',
            'age' => 31,
            'address' => 'Jl. Kebon Jeruk No. 5, Jakarta',
            'phone' => '0813-2233-4455',
            'reg_date' => '2023-10-20',
            'vitals' => [
                'td' => '135/90', 'hr' => '85', 'temp' => '37.8', 'weight' => '58',
                'gula' => '145', 'asam' => '6.8', 'keluhan' => 'Batuk pilek dan demam.'
            ],
            'consultations' => []
        ],
        [
            'id' => 'PX-2023-0005',
            'name' => 'Rudi Hermawan',
            'gender' => 'Laki-laki',
            'age' => 40,
            'address' => 'Jl. Diponegoro No. 17, Semarang',
            'phone' => '0817-6655-4433',
            'reg_date' => '2023-10-22',
            'vitals' => null,
            'consultations' => []
        ]
    ];

    $_SESSION['queues'] = [
        ['no' => 'A-042', 'patient_id' => 'PX-2023-0001', 'time' => '09:15', 'poly' => 'Poli Umum', 'status' => 'MENUNGGU'],
        ['no' => 'A-041', 'patient_id' => 'PX-2023-0004', 'time' => '09:00', 'poly' => 'Poli Gigi', 'status' => 'DIPERIKSA'],
        ['no' => 'A-043', 'patient_id' => 'PX-2023-0002', 'time' => '09:30', 'poly' => 'Cek Darah', 'status' => 'MENUNGGU'],
        ['no' => 'B-012', 'patient_id' => 'PX-2023-0005', 'time' => '10:00', 'poly' => 'Spesialis THT', 'status' => 'SELESAI']
    ];

    $_SESSION['payments'] = [
        ['id' => 'TRX-20240101-001', 'patient_id' => 'PX-2023-0001', 'date' => '2026-05-25 09:15', 'service' => 'Poli Umum', 'method' => 'DEBIT CARD', 'amount' => 245000, 'status' => 'Success'],
        ['id' => 'TRX-20240101-002', 'patient_id' => 'PX-2023-0004', 'date' => '2026-05-25 10:30', 'service' => 'Laboratorium', 'method' => 'ASURANSI', 'amount' => 1150000, 'status' => 'Success'],
        ['id' => 'TRX-20240101-003', 'patient_id' => 'PX-2023-0005', 'date' => '2026-05-25 11:20', 'service' => 'Apotek', 'method' => 'CASH', 'amount' => 45500, 'status' => 'Pending'],
        ['id' => 'TRX-20240101-004', 'patient_id' => 'PX-2023-0002', 'date' => '2026-05-25 13:45', 'service' => 'Poli Gigi', 'method' => 'ASURANSI', 'amount' => 750000, 'status' => 'Success']
    ];

    $_SESSION['referrals'] = [
        ['id' => 'REF-2023-0801', 'patient_name' => 'Ahmad Subarjo', 'hospital' => 'RS Dr. Cipto', 'date' => '2026-05-12', 'status' => 'DIKIRIM'],
        ['id' => 'REF-2023-0795', 'patient_name' => 'Siti Aminah', 'hospital' => 'RS Medistra', 'date' => '2026-05-11', 'status' => 'SELESAI'],
        ['id' => 'REF-2023-0788', 'patient_name' => 'Liem Swie King', 'hospital' => 'RS Siloam', 'date' => '2026-05-10', 'status' => 'DIBATALKAN'],
        ['id' => 'REF-2023-0772', 'patient_name' => 'Joko Widodo', 'hospital' => 'RS Pusat Angkatan Darat', 'date' => '2026-05-08', 'status' => 'SELESAI']
    ];

    $_SESSION['medicines'] = [
        ['id' => 1, 'name' => 'Amoxicillin 500mg', 'category' => 'Antibiotik', 'price' => 12500, 'stock' => 850, 'max_stock' => 1000, 'status' => 'Aman'],
        ['id' => 2, 'name' => 'Paracetamol Syrup', 'category' => 'Analgesik', 'price' => 24000, 'stock' => 175, 'max_stock' => 500, 'status' => 'Rendah'],
        ['id' => 3, 'name' => 'Atorvastatin 20mg', 'category' => 'Kolesterol', 'price' => 45800, 'stock' => 12, 'max_stock' => 100, 'status' => 'Kritis'],
        ['id' => 4, 'name' => 'Vitamin C 1000mg', 'category' => 'Suplemen', 'price' => 8000, 'stock' => 1900, 'max_stock' => 2000, 'status' => 'Aman'],
        ['id' => 5, 'name' => 'Cetirizine 10mg', 'category' => 'Antihistamin', 'price' => 15000, 'stock' => 320, 'max_stock' => 500, 'status' => 'Aman'],
        ['id' => 6, 'name' => 'Ibuprofen 400mg', 'category' => 'Analgesik', 'price' => 18000, 'stock' => 512, 'max_stock' => 1000, 'status' => 'Aman']
    ];

    $_SESSION['stock_logs'] = [
        ['time' => '2026-05-24 09:45 WIB', 'name' => 'Paracetamol 500mg', 'type' => 'MASUK STOK', 'desc' => 'Restock dari Supplier Utama', 'amount' => '+500', 'user' => 'Andi Saputra'],
        ['time' => '2026-05-24 10:12 WIB', 'name' => 'Amoxicillin 250mg', 'type' => 'KELUAR STOK', 'desc' => 'Resep dr. Sarah (INV-0921)', 'amount' => '-15', 'user' => 'Budi Raharjo'],
        ['time' => '2026-05-23 14:30 WIB', 'name' => 'Cetirizine 10mg', 'type' => 'KELUAR STOK', 'desc' => 'Kadaluwarsa (Pemusnahan)', 'amount' => '-10', 'user' => 'Andi Saputra'],
        ['time' => '2026-05-23 08:00 WIB', 'name' => 'Lansoprazole 30mg', 'type' => 'MASUK STOK', 'desc' => 'Inventarisasi Awal Bulan', 'amount' => '+200', 'user' => 'Dr. Adrian'],
        ['time' => '2026-05-22 16:20 WIB', 'name' => 'Amlodipine 5mg', 'type' => 'KELUAR STOK', 'desc' => 'Resep dr. Iwan (INV-0925)', 'amount' => '-30', 'user' => 'Budi Raharjo']
    ];

    $_SESSION['backups'] = [
        ['time' => '2026-05-24 03:00 WIB', 'name' => 'MED_BACKUP_20260524_0300.sql', 'size' => '1.2 GB', 'status' => 'SUCCESS'],
        ['time' => '2026-05-23 03:00 WIB', 'name' => 'MED_BACKUP_20260523_0300.sql', 'size' => '1.18 GB', 'status' => 'SUCCESS'],
        ['time' => '2026-05-22 03:00 WIB', 'name' => 'MED_BACKUP_20260522_0300.sql', 'size' => '0.0 GB', 'status' => 'FAILED'],
        ['time' => '2026-05-21 03:00 WIB', 'name' => 'MED_BACKUP_20260521_0300.sql', 'size' => '1.15 GB', 'status' => 'SUCCESS']
    ];

    $_SESSION['audit_logs'] = [
        ['time' => '2026-05-24 10:15 WIB', 'user' => 'Andi Saputra', 'role' => 'ADMIN', 'category' => 'STOCK', 'action' => 'Update Stok Paracetamol (Box 50)', 'ip' => '192.168.1.50'],
        ['time' => '2026-05-24 10:08 WIB', 'user' => 'Dr. Widya Kusuma', 'role' => 'DOKTER', 'category' => 'LOGIN', 'action' => 'Login Berhasil', 'ip' => '192.168.1.102'],
        ['time' => '2026-05-24 09:45 WIB', 'user' => 'Dr. Clinical Smith', 'role' => 'OWNER', 'category' => 'SECURITY', 'action' => 'Update Pengaturan Klinik (Jam Operasional)', 'ip' => '192.168.1.50'],
        ['time' => '2026-05-24 09:12 WIB', 'user' => 'Andi Saputra', 'role' => 'ADMIN', 'category' => 'UPDATE', 'action' => 'Hapus Data Pasien #P-10928', 'ip' => '202.10.45.1'],
        ['time' => '2026-05-24 08:30 WIB', 'user' => 'Siti Kasir', 'role' => 'STAFF', 'category' => 'TRANSACTION', 'action' => 'Input Pembayaran Resep #INV-8872', 'ip' => '192.168.1.55']
    ];

    $_SESSION['seeded'] = true;
}

// Helper: Get patients
function db_get_patients() {
    return $_SESSION['patients'] ?? [];
}

// Helper: Add patient
function db_add_patient($name, $gender, $age, $address, $phone) {
    $year = date('Y');
    $prefix = "PX-$year-";
    
    // Find all patients in the current session
    $patients = $_SESSION['patients'] ?? [];
    
    // Find the maximum number for the current year
    $max_num = 0;
    foreach ($patients as $p) {
        if (strpos($p['id'], $prefix) === 0) {
            $num_part = substr($p['id'], strlen($prefix));
            $num = (int)$num_part;
            if ($num > $max_num) {
                $max_num = $num;
            }
        }
    }
    
    $next_num = $max_num + 1;
    do {
        $id = $prefix . str_pad($next_num, 4, '0', STR_PAD_LEFT);
        $exists = false;
        foreach ($patients as $p) {
            if ($p['id'] === $id) {
                $exists = true;
                break;
            }
        }
        if ($exists) {
            $next_num++;
        }
    } while ($exists);

    $_SESSION['patients'][] = [
        'id' => $id,
        'name' => $name,
        'gender' => $gender,
        'age' => (int)$age,
        'address' => $address,
        'phone' => $phone,
        'reg_date' => date('Y-m-d'),
        'vitals' => null,
        'consultations' => []
    ];
    db_add_audit('Andi Saputra', 'ADMIN', 'PATIENT', "Tambah Pasien Baru #$id - $name");
    return $id;
}

// Helper: Generate unique queue number
function db_generate_queue_no($poly) {
    $queue_letter = ($poly === 'Spesialis THT') ? 'B' : 'A';
    $queues = $_SESSION['queues'] ?? [];
    
    $max_num = 0;
    foreach ($queues as $q) {
        if (strpos($q['no'], "$queue_letter-") === 0) {
            $num_part = substr($q['no'], 2);
            $num = (int)$num_part;
            if ($num > $max_num) {
                $max_num = $num;
            }
        }
    }
    
    if ($max_num === 0) {
        $queue_num = ($queue_letter === 'A') ? 41 : 12;
    } else {
        $queue_num = $max_num + 1;
    }
    
    do {
        $queue_no = "$queue_letter-" . str_pad($queue_num, 3, '0', STR_PAD_LEFT);
        $exists = false;
        foreach ($queues as $q) {
            if ($q['no'] === $queue_no) {
                $exists = true;
                break;
            }
        }
        if ($exists) {
            $queue_num++;
        }
    } while ($exists);
    
    return $queue_no;
}

// Helper: Generate unique payment ID
function db_generate_payment_id() {
    $date_prefix = 'TRX-' . date('Ymd') . '-';
    $payments = $_SESSION['payments'] ?? [];
    
    $max_num = 0;
    foreach ($payments as $p) {
        if (strpos($p['id'], $date_prefix) === 0) {
            $num_part = substr($p['id'], strlen($date_prefix));
            $num = (int)$num_part;
            if ($num > $max_num) {
                $max_num = $num;
            }
        }
    }
    
    $next_num = $max_num + 1;
    do {
        $trx_id = $date_prefix . str_pad($next_num, 3, '0', STR_PAD_LEFT);
        $exists = false;
        foreach ($payments as $p) {
            if ($p['id'] === $trx_id) {
                $exists = true;
                break;
            }
        }
        if ($exists) {
            $next_num++;
        }
    } while ($exists);
    
    return $trx_id;
}

// Helper: Generate unique referral ID
function db_generate_referral_id() {
    $year_prefix = 'REF-' . date('Y') . '-';
    $referrals = $_SESSION['referrals'] ?? [];
    
    $max_num = 0;
    foreach ($referrals as $r) {
        if (strpos($r['id'], $year_prefix) === 0) {
            $num_part = substr($r['id'], strlen($year_prefix));
            $num = (int)$num_part;
            if ($num > $max_num) {
                $max_num = $num;
            }
        }
    }
    
    if ($max_num === 0) {
        $next_num = 773; // start from baseline offset
    } else {
        $next_num = $max_num + 1;
    }
    
    do {
        $ref_id = $year_prefix . str_pad($next_num, 4, '0', STR_PAD_LEFT);
        $exists = false;
        foreach ($referrals as $r) {
            if ($r['id'] === $ref_id) {
                $exists = true;
                break;
            }
        }
        if ($exists) {
            $next_num++;
        }
    } while ($exists);
    
    return $ref_id;
}


// Helper: Add vital check
function db_add_vitals($patient_id, $td, $hr, $temp, $weight, $gula, $asam, $keluhan) {
    if (isset($_SESSION['patients'])) {
        foreach ($_SESSION['patients'] as &$p) {
            if ($p['id'] === $patient_id) {
                $p['vitals'] = [
                    'td' => $td,
                    'hr' => $hr,
                    'temp' => $temp,
                    'weight' => $weight,
                    'gula' => $gula,
                    'asam' => $asam,
                    'keluhan' => $keluhan
                ];
                db_add_audit('Andi Saputra', 'ADMIN', 'PATIENT', "Pemeriksaan Awal Pasien $patient_id");
                return true;
            }
        }
        unset($p);
    }
    return false;
}

// Helper: Add Audit Log
function db_add_audit($user, $role, $category, $action) {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? ($_SERVER['REMOTE_ADDR'] === '::1' ? '127.0.0.1' : $_SERVER['REMOTE_ADDR']) : '127.0.0.1';
    array_unshift($_SESSION['audit_logs'], [
        'time' => date('Y-m-d H:i') . ' WIB',
        'user' => $user,
        'role' => $role,
        'category' => $category,
        'action' => $action,
        'ip' => $ip
    ]);
}
?>
