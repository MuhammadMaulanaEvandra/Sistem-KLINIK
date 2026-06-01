<?php
require_once 'includes/db.php';

// Check if logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // For local development convenience, auto login as admin if session is empty but let's redirect to index.php
    header("Location: index.php");
    exit;
}



$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'admin';
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// View mapping based on role
$view_file = '';
if ($role === 'admin') {
    switch ($page) {
        case 'dashboard':
            $view_file = 'views/admin_dashboard.php';
            break;
        case 'pasien':
            $view_file = 'views/admin_pasien.php';
            break;
        case 'pemeriksaan':
            $view_file = 'views/admin_pemeriksaan.php';
            break;
        case 'antrean':
            $view_file = 'views/admin_antrean.php';
            break;
        case 'pembayaran':
            $view_file = 'views/admin_pembayaran.php';
            break;
        case 'rujukan':
            $view_file = 'views/admin_rujukan.php';
            break;
        default:
            $view_file = 'views/admin_dashboard.php';
            break;
    }
} elseif ($role === 'dokter') {
    switch ($page) {
        case 'dashboard':
            $view_file = 'views/dokter_dashboard.php';
            break;
        case 'antrean':
            $view_file = 'views/dokter_antrean.php';
            break;
        case 'pemeriksaan_pasien':
            $view_file = 'views/dokter_pemeriksaan.php';
            break;
        case 'resep':
            $view_file = 'views/dokter_resep.php';
            break;
        default:
            $view_file = 'views/dokter_dashboard.php';
            break;
    }
} elseif ($role === 'owner') {
    switch ($page) {
        case 'dashboard':
            $view_file = 'views/owner_dashboard.php';
            break;
        case 'keuangan':
            $view_file = 'views/owner_keuangan.php';
            break;
        case 'obat':
            $view_file = 'views/owner_obat.php';
            break;
        case 'log_stok':
            $view_file = 'views/owner_log_stok.php';
            break;
        case 'backup':
            $view_file = 'views/owner_backup.php';
            break;
        case 'audit':
            $view_file = 'views/owner_audit.php';
            break;
        default:
            $view_file = 'views/owner_dashboard.php';
            break;
    }
}

// Assemble the page
include 'includes/header.php';
?>

<div class="app-container">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-area">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="content-body">
            <?php
            if (file_exists($view_file)) {
                include $view_file;
            } else {
                echo "<div class='card'><div class='card-body'><h2>View $view_file tidak ditemukan.</h2></div></div>";
            }
            ?>
        <?php include 'includes/footer.php'; ?>
<?php
// End output buffering or direct rendering
?>
