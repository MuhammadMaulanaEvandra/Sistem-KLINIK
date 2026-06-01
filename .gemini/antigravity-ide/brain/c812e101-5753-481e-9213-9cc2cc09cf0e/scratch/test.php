<?php
$_SESSION = [];
$_SESSION['patients'] = [
    ['id' => 'PX-2023-0891', 'name' => 'Patient 1'],
    ['id' => 'PX-2026-0001', 'name' => 'Patient 2'],
    ['id' => 'PX-2026-0003', 'name' => 'Patient 3'], // PX-2026-0003 already exists
];

$_SESSION['queues'] = [
    ['no' => 'A-041', 'patient_id' => 'PX-2023-0891'],
    ['no' => 'A-042', 'patient_id' => 'PX-2023-0891'],
];

$_SESSION['payments'] = [
    ['id' => 'TRX-20260601-001', 'patient_id' => 'PX-2023-0891'],
];

$_SESSION['referrals'] = [
    ['id' => 'REF-2026-0773', 'patient_name' => 'Patient 1'],
];

// Include database logic
require_once __DIR__ . '/../../../../../Downloads/download/htdocs/PBW/includes/db.php';

// Prevent db_seed_session_fallback from overriding our seeded session if DB is offline
if (isset($_SESSION['seeded'])) {
    $_SESSION['patients'] = [
        ['id' => 'PX-2023-0891', 'name' => 'Patient 1', 'gender' => 'Laki-laki', 'age' => 29, 'address' => 'Addr', 'phone' => '123', 'reg_date' => '2023-10-12', 'vitals' => null, 'consultations' => []],
        ['id' => 'PX-2026-0001', 'name' => 'Patient 2', 'gender' => 'Laki-laki', 'age' => 29, 'address' => 'Addr', 'phone' => '123', 'reg_date' => '2023-10-12', 'vitals' => null, 'consultations' => []],
        ['id' => 'PX-2026-0003', 'name' => 'Patient 3', 'gender' => 'Laki-laki', 'age' => 29, 'address' => 'Addr', 'phone' => '123', 'reg_date' => '2023-10-12', 'vitals' => null, 'consultations' => []],
    ];
    $_SESSION['queues'] = [
        ['no' => 'A-041', 'patient_id' => 'PX-2023-0891', 'time' => '09:00', 'poly' => 'Poli Umum', 'status' => 'MENUNGGU'],
        ['no' => 'A-042', 'patient_id' => 'PX-2023-0891', 'time' => '09:15', 'poly' => 'Poli Umum', 'status' => 'MENUNGGU'],
    ];
    $_SESSION['payments'] = [
        ['id' => 'TRX-20260601-001', 'patient_id' => 'PX-2023-0891', 'date' => '2026-05-25 09:15', 'service' => 'Poli Umum', 'method' => 'DEBIT CARD', 'amount' => 245000, 'status' => 'Success'],
    ];
    $_SESSION['referrals'] = [
        ['id' => 'REF-2026-0773', 'patient_name' => 'Patient 1', 'hospital' => 'RS Dr. Cipto', 'date' => '2026-05-12', 'status' => 'DIKIRIM'],
    ];
}

echo "=== Patient ID Generation Test ===\n";
// The code should skip PX-2026-0003 since it exists, and generate PX-2026-0004
$new_id = db_add_patient('John Doe', 'Laki-laki', 25, 'Street', '123456');
echo "Generated Patient ID: " . $new_id . " (Expected: PX-2026-0004)\n";
if ($new_id === 'PX-2026-0004') {
    echo "Patient ID test: PASS\n";
} else {
    echo "Patient ID test: FAIL\n";
}

echo "=== Queue Number Test ===\n";
// Max queue for A is A-042. Next should be A-043.
$new_q = db_generate_queue_no('Poli Umum');
echo "Generated Queue: " . $new_q . " (Expected: A-043)\n";
if ($new_q === 'A-043') {
    echo "Queue test: PASS\n";
} else {
    echo "Queue test: FAIL\n";
}

echo "=== Payment ID Test ===\n";
// Max payment TRX-20260601-001. Next should be TRX-20260601-002 (if yearmd matches).
$new_pay = db_generate_payment_id();
$expected_pay = 'TRX-' . date('Ymd') . '-002';
echo "Generated Payment ID: " . $new_pay . " (Expected: " . $expected_pay . ")\n";
if ($new_pay === $expected_pay) {
    echo "Payment test: PASS\n";
} else {
    echo "Payment test: FAIL\n";
}

echo "=== Referral ID Test ===\n";
// Max referral REF-2026-0773. Next should be REF-2026-0774.
$new_ref = db_generate_referral_id();
echo "Generated Referral ID: " . $new_ref . " (Expected: REF-2026-0774)\n";
if ($new_ref === 'REF-2026-0774') {
    echo "Referral test: PASS\n";
} else {
    echo "Referral test: FAIL\n";
}
