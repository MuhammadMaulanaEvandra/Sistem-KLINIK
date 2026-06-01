<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Redirect if already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$selected_role = 'admin'; // default

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $role = isset($_POST['role']) ? $_POST['role'] : 'admin';

    if (!empty($email) && !empty($password)) {
        // Simple login bypass for demonstration
        $_SESSION['logged_in'] = true;
        $_SESSION['role'] = $role;
        $_SESSION['email'] = $email;
        
        // Audit log action
        require_once 'includes/db.php';
        $user_display = 'Admin Utama';
        if ($role === 'dokter') $user_display = 'Dr. Clinical Smith';
        if ($role === 'owner') $user_display = 'Dr. Clinical Smith';
        
        db_add_audit($user_display, strtoupper($role), 'LOGIN', 'Login Berhasil via Portal');
        
        header("Location: dashboard.php");
        exit;
    } else {
        $error = 'Email/Username dan Password wajib diisi!';
        $selected_role = $role;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Medicare Pro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">

    <div class="login-container">
        <!-- Left Panel: Navy Gradient Illustration -->
        <div class="login-left-pane">
            <div class="login-left-content">
                <h1 class="login-left-title">Sistem Pendataan Pasien</h1>
                <p class="login-left-desc">Solusi manajemen data medis terintegrasi untuk efisiensi layanan kesehatan Klinik Medika.</p>
                
                <div class="access-section-title">Akses Tersedia Untuk</div>
                
                <div class="role-badge-row">
                    <button type="button" class="role-badge-btn <?php echo $selected_role === 'admin' ? 'active' : ''; ?>" data-role="admin" onclick="selectRole('admin')">
                        <span class="badge-dot admin"></span> Admin
                    </button>
                    <button type="button" class="role-badge-btn <?php echo $selected_role === 'dokter' ? 'active' : ''; ?>" data-role="dokter" onclick="selectRole('dokter')">
                        <span class="badge-dot dokter"></span> Dokter
                    </button>
                    <button type="button" class="role-badge-btn <?php echo $selected_role === 'owner' ? 'active' : ''; ?>" data-role="owner" onclick="selectRole('owner')">
                        <span class="badge-dot owner"></span> Owner
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Panel: Login Form -->
        <div class="login-right-pane">
            <div class="login-form-container">
                <h2 class="login-form-title">Welcome Back</h2>
                <p class="login-form-desc">Silakan masuk untuk mengelola data pasien.</p>

                <?php if (!empty($error)): ?>
                    <div style="background-color: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 24px; text-align: left; font-weight: 500;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="index.php" method="POST" class="login-form">
                    <!-- Hidden input for role -->
                    <input type="hidden" name="role" id="selected-role" value="<?php echo htmlspecialchars($selected_role); ?>">

                    <div class="form-group">
                        <label class="form-label" for="email">Email atau Username</label>
                        <input type="text" name="email" id="email" class="form-control" placeholder="nama@klinik.com" value="<?php echo $selected_role === 'admin' ? 'admin@klinik.com' : ($selected_role === 'dokter' ? 'smith@klinik.com' : 'owner@klinik.com'); ?>" required>
                    </div>

                    <div class="form-group">
                        <div class="label-row">
                            <label class="form-label" for="password">Password</label>
                            <a href="#" class="forgot-link" onclick="alert('Silakan hubungi IT Administrator Anda untuk menyetel ulang kata sandi.')">Lupa Password?</a>
                        </div>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" value="password" required>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember"> Remember Me
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
            </div>

            <div class="login-footer">
                <p>&copy; 2024 Klinik Medika. All rights reserved.</p>
                <p>Versi 2.4.0 Build 20241012</p>
            </div>
        </div>
    </div>

    <script>
        function selectRole(role) {
            document.getElementById('selected-role').value = role;
            
            // Update active button/badge state
            const buttons = document.querySelectorAll('.role-badge-btn');
            buttons.forEach(btn => {
                if(btn.getAttribute('data-role') === role) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });

            // Auto-fill emails based on role selection for easier testing
            const emailInput = document.getElementById('email');
            if (role === 'admin') {
                emailInput.value = 'admin@klinik.com';
            } else if (role === 'dokter') {
                emailInput.value = 'smith@klinik.com';
            } else if (role === 'owner') {
                emailInput.value = 'owner@klinik.com';
            }
        }
    </script>
</body>
</html>
