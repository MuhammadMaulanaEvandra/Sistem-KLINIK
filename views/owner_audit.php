<?php
// Page 17: Audit Log

$audit_logs = $_SESSION['audit_logs'];

// Filter inputs
$cat_filter = isset($_GET['cat_filter']) ? $_GET['cat_filter'] : '';
$role_filter = isset($_GET['role_filter']) ? $_GET['role_filter'] : '';
$search_query = isset($_GET['search_audit']) ? trim($_GET['search_audit']) : '';

$filtered_audits = [];
foreach ($audit_logs as $log) {
    $match = true;
    
    // Category match
    if ($cat_filter !== '' && $log['category'] !== $cat_filter) {
        $match = false;
    }
    
    // Role match
    if ($role_filter !== '' && $log['role'] !== $role_filter) {
        $match = false;
    }
    
    // Text search match
    if ($search_query !== '' && $match) {
        $match = (stripos($log['user'], $search_query) !== false) || 
                 (stripos($log['action'], $search_query) !== false) ||
                 (stripos($log['ip'], $search_query) !== false);
    }
    
    if ($match) {
        $filtered_audits[] = $log;
    }
}

// Calculate audit stats dynamically
$total_activities = count($audit_logs);
$login_success = 0;
$data_changes = 0;
$critical_activities = 0;

foreach ($audit_logs as $log) {
    if ($log['category'] === 'LOGIN' && stripos($log['action'], 'Login Berhasil') !== false) {
        $login_success++;
    }
    if (in_array($log['category'], ['STOCK', 'PATIENT', 'UPDATE'])) {
        $data_changes++;
    }
    if (in_array($log['category'], ['SECURITY', 'BACKUP'])) {
        $critical_activities++;
    }
}
?>

<div class="content-header">
    <div>
        <h1>Audit Log</h1>
        <p class="page-title-desc">Pantau seluruh aktivitas pengguna dan perubahan data sistem secara real-time.</p>
    </div>
    <div>
        <button class="btn btn-secondary" onclick="alert('Mengekspor laporan audit log...')">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Ekspor Laporan
        </button>
    </div>
</div>

<!-- Audit Indicators -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-bottom: 24px;">
    <div class="stat-card">
        <div class="stat-header">Total Aktivitas</div>
        <div class="stat-value"><?php echo $total_activities; ?></div>
        <div class="stat-footer"><span>Aktivitas tercatat</span></div>
    </div>
    <div class="stat-card safe">
        <div class="stat-header">Login Berhasil</div>
        <div class="stat-value"><?php echo $login_success; ?></div>
        <div class="stat-footer"><span>Log masuk</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-header">Perubahan Data</div>
        <div class="stat-value"><?php echo $data_changes; ?></div>
        <div class="stat-footer"><span>Data mutasi & inventaris</span></div>
    </div>
    <div class="stat-card critical">
        <div class="stat-header">Aktivitas Kritis</div>
        <div class="stat-value"><?php echo $critical_activities; ?></div>
        <div class="stat-footer"><span class="badge danger" style="font-size: 10px; padding: 2px 6px;">Alert</span></div>
    </div>
</div>

<!-- Filters Card -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-body" style="padding: 16px 24px;">
        <form method="GET" action="dashboard.php" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <input type="hidden" name="page" value="audit">
            
            <div class="search-bar" style="width: 240px; margin-bottom: 0;">
                <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search_audit" class="search-input" placeholder="Cari aktivitas..." value="<?php echo htmlspecialchars($search_query); ?>" style="background-color: #ffffff;">
            </div>
            
            <div style="width: 160px;">
                <select name="cat_filter" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <option value="LOGIN" <?php echo $cat_filter === 'LOGIN' ? 'selected' : ''; ?>>LOGIN</option>
                    <option value="STOCK" <?php echo $cat_filter === 'STOCK' ? 'selected' : ''; ?>>STOCK</option>
                    <option value="PATIENT" <?php echo $cat_filter === 'PATIENT' ? 'selected' : ''; ?>>PATIENT</option>
                    <option value="QUEUE" <?php echo $cat_filter === 'QUEUE' ? 'selected' : ''; ?>>QUEUE</option>
                    <option value="PAYMENT" <?php echo $cat_filter === 'PAYMENT' ? 'selected' : ''; ?>>PAYMENT</option>
                    <option value="REFERRAL" <?php echo $cat_filter === 'REFERRAL' ? 'selected' : ''; ?>>REFERRAL</option>
                    <option value="PRESCRIPTION" <?php echo $cat_filter === 'PRESCRIPTION' ? 'selected' : ''; ?>>PRESCRIPTION</option>
                    <option value="BACKUP" <?php echo $cat_filter === 'BACKUP' ? 'selected' : ''; ?>>BACKUP</option>
                    <option value="SYSTEM" <?php echo $cat_filter === 'SYSTEM' ? 'selected' : ''; ?>>SYSTEM</option>
                </select>
            </div>
            
            <div style="width: 160px;">
                <select name="role_filter" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua Role</option>
                    <option value="ADMIN" <?php echo $role_filter === 'ADMIN' ? 'selected' : ''; ?>>ADMIN</option>
                    <option value="DOKTER" <?php echo $role_filter === 'DOKTER' ? 'selected' : ''; ?>>DOKTER</option>
                    <option value="OWNER" <?php echo $role_filter === 'OWNER' ? 'selected' : ''; ?>>OWNER</option>
                    <option value="SYSTEM" <?php echo $role_filter === 'SYSTEM' ? 'selected' : ''; ?>>SYSTEM</option>
                </select>
            </div>

            <div style="width: 150px;">
                <input type="text" class="form-control" value="<?php echo date('d M Y'); ?>" disabled style="background-color: #f1f5f9; color: var(--text-muted); font-size: 13px; text-align: center;">
            </div>
            
            <button type="submit" class="btn btn-secondary" style="padding: 10px 14px;">Filter</button>
            <?php if ($cat_filter !== '' || $role_filter !== '' || $search_query !== ''): ?>
                <a href="dashboard.php?page=audit" class="btn btn-secondary" style="background-color: transparent; border: none; color: var(--text-muted); padding: 10px 14px;">Reset Filter</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Audit logs list table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Log Audit Keamanan Sistem</h3>
        <span style="font-size: 13px; color: var(--text-muted);">Menampilkan <?php echo count($filtered_audits); ?> dari <?php echo count($audit_logs); ?> aktivitas</span>
    </div>
    <div class="table-responsive">
        <table class="custom-table" style="font-size: 13px;">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Kategori</th>
                    <th>Aktivitas</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($filtered_audits) > 0): ?>
                    <?php foreach ($filtered_audits as $log): 
                        $cat_class = 'success';
                        if ($log['category'] === 'SECURITY' || $log['category'] === 'BACKUP') $cat_class = 'danger';
                        elseif ($log['category'] === 'LOGIN' || $log['category'] === 'SYSTEM') $cat_class = 'pending';
                        elseif ($log['category'] === 'STOCK' || $log['category'] === 'UPDATE') $cat_class = 'warning';
                        
                        $initials = implode('', array_map(function($n) { return $n[0] ?? ''; }, explode(' ', $log['user'])));
                        $initials = substr($initials, 0, 2);
                    ?>
                    <tr>
                        <td style="color: var(--text-muted);"><?php echo htmlspecialchars($log['time']); ?></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div class="avatar-circle" style="width: 24px; height: 24px; font-size: 9px; background-color: #cbd5e1; color: #475569;">
                                    <?php echo htmlspecialchars($initials); ?>
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: #0f172a;"><?php echo htmlspecialchars($log['user']); ?></div>
                                    <div style="font-size: 10px; color: var(--text-muted); text-transform: uppercase; font-weight: 700;"><?php echo htmlspecialchars($log['role']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge <?php echo $cat_class; ?>" style="font-size: 9px; padding: 2px 6px;"><?php echo htmlspecialchars($log['category']); ?></span></td>
                        <td style="font-weight: 500; color: #1e293b;"><?php echo htmlspecialchars($log['action']); ?></td>
                        <td style="font-family: monospace; color: var(--text-muted);"><?php echo htmlspecialchars($log['ip']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 24px;">
                            Tidak ditemukan log audit yang cocok.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
