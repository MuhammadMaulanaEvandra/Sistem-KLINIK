<?php
// Page 16: Backup Database

$success_msg = '';

// Create new backup action
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'create') {
        $backup_file = 'MED_BACKUP_' . date('Ymd_Hi') . '.sql';
        
        array_unshift($_SESSION['backups'], [
            'time' => date('Y-m-d H:i') . ' WIB',
            'name' => $backup_file,
            'size' => '1.22 GB',
            'status' => 'SUCCESS'
        ]);
        
        db_add_audit('Dr. Clinical Smith', 'OWNER', 'BACKUP', "Pencadangan database manual berhasil: $backup_file");
        $success_msg = "Pencadangan data berhasil diselesaikan! File <strong>$backup_file</strong> (1.22 GB) disimpan di Cloud Storage.";
    } elseif ($_GET['action'] === 'retry' && isset($_GET['index'])) {
        $idx = (int)$_GET['index'];
        if (isset($_SESSION['backups'][$idx])) {
            $_SESSION['backups'][$idx]['status'] = 'SUCCESS';
            $_SESSION['backups'][$idx]['size'] = '1.17 GB';
            $_SESSION['backups'][$idx]['time'] = date('Y-m-d H:i') . ' WIB';
            $file_name = $_SESSION['backups'][$idx]['name'];
            
            db_add_audit('Dr. Clinical Smith', 'OWNER', 'BACKUP', "Retry pencadangan database berhasil: $file_name");
            $success_msg = "Percobaan ulang pencadangan data untuk file <strong>$file_name</strong> berhasil!";
        }
    }
}

$backups = $_SESSION['backups'];
?>

<div class="content-header">
    <div>
        <h1>Backup Database</h1>
        <p class="page-title-desc">Amankan data klinik Anda dengan pencadangan rutin. Pastikan integritas data pasien, rekam medis, dan transaksi keuangan tetap terjaga.</p>
    </div>
    <div>
        <a href="dashboard.php?page=backup&action=create" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Buat Backup Baru
        </a>
    </div>
</div>

<?php if (!empty($success_msg)): ?>
    <div style="background-color: var(--status-safe-bg); border: 1px solid var(--status-safe); color: #065f46; padding: 16px; border-radius: 12px; font-size: 14px; margin-bottom: 24px;">
        <?php echo $success_msg; ?>
    </div>
<?php endif; ?>

<!-- System Status Grid -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-bottom: 24px;">
    <div class="stat-card safe">
        <div class="stat-header">Status Sistem</div>
        <div class="stat-value">OPTIMAL</div>
        <div class="stat-footer"><span>Semua server normal</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-header">Backup Terakhir</div>
        <div class="stat-value" style="font-size: 14px; margin-top: 10px;"><?php echo htmlspecialchars($backups[0]['time']); ?></div>
        <div class="stat-footer"><span style="color: var(--text-muted);">Oleh: <?php echo htmlspecialchars($backups[0]['status'] === 'SUCCESS' ? 'Sistem' : 'Gagal'); ?></span></div>
    </div>
    <div class="stat-card">
        <div class="stat-header">Total Ukuran Data</div>
        <div class="stat-value">1.2 GB</div>
        <div class="stat-footer"><span class="stat-trend-up">+12MB dari kemarin</span></div>
    </div>
    <div class="stat-card warning">
        <div class="stat-header">Kapasitas Cloud</div>
        <div class="stat-value">75%</div>
        <div class="stat-footer"><span style="color: var(--text-muted);">15GB / 20GB Digunakan</span></div>
    </div>
</div>

<!-- Layout: History and Settings -->
<div class="grid-2col">
    <!-- Backup History Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Riwayat Backup Database</h3>
        </div>
        <div class="table-responsive">
            <table class="custom-table" style="font-size: 13px;">
                <thead>
                    <tr>
                        <th>Tanggal & Waktu</th>
                        <th>Nama File</th>
                        <th>Ukuran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($backups as $idx => $b): 
                        $status_class = strtolower($b['status']);
                        if ($status_class === 'success') $status_class = 'success';
                        elseif ($status_class === 'failed') $status_class = 'danger';
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b['time']); ?></td>
                        <td style="font-family: monospace; font-weight: 600; color: #334155;"><?php echo htmlspecialchars($b['name']); ?></td>
                        <td><?php echo htmlspecialchars($b['size']); ?></td>
                        <td><span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($b['status']); ?></span></td>
                        <td>
                            <?php if ($b['status'] === 'FAILED'): ?>
                                <a href="dashboard.php?page=backup&action=retry&index=<?php echo $idx; ?>" class="btn btn-primary" style="padding: 4px 8px; font-size: 11px;">Retry</a>
                            <?php else: ?>
                                <button class="btn btn-secondary" style="padding: 4px 8px; font-size: 11px;" onclick="alert('Mengunduh backup database <?php echo htmlspecialchars($b['name']); ?>...')">Download</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Automatic Settings panel -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Automasi Cloud Backup</h3>
        </div>
        <div class="card-body">
            <div style="background-color: var(--status-pending-bg); color: #1e3a8a; border: 1px solid rgba(59, 130, 246, 0.15); border-radius: 8px; padding: 16px; font-size: 13px; font-weight: 500; line-height: 1.6; margin-bottom: 24px;">
                Sistem Anda dikonfigurasi untuk melakukan pencadangan otomatis setiap hari pukul <strong>03:00 WIB</strong> ke server cloud terenkripsi. Anda tidak perlu melakukan backup manual kecuali saat ada perubahan data krusial.
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <button class="btn btn-primary" style="width: 100%;" onclick="alert('Membuka pengaturan jadwal pencadangan otomatis...')">Pengaturan Jadwal</button>
                <button class="btn btn-secondary" style="width: 100%;" onclick="alert('Membuka dokumentasi backup...')">Lihat Dokumentasi</button>
            </div>
        </div>
    </div>
</div>
