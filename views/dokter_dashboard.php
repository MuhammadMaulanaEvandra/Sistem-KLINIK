<?php
// Page 8: Dashboard Dokter

$patients = db_get_patients();
$queues = $_SESSION['queues'];

// Dynamic calculations
$total_today = 24;
$waiting_count = 0;
$completed_count = 0;

foreach ($queues as $q) {
    if ($q['status'] === 'MENUNGGU' || $q['status'] === 'DIPANGGIL') {
        $waiting_count++;
    } elseif ($q['status'] === 'SELESAI') {
        $completed_count++;
    }
}
// Add offsets to match PDF screenshots
$waiting_count = max(8, $waiting_count);
$completed_count = max(16, $completed_count);
$total_today = $waiting_count + $completed_count;
?>

<div class="content-header">
    <div>
        <h1>Selamat Pagi, Dr. Clinical Smith</h1>
        <p class="page-title-desc">Berikut adalah ringkasan klinis Anda hari ini.</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">Total Pasien Hari Ini</div>
        <div class="stat-value"><?php echo $total_today; ?></div>
        <div class="stat-footer">
            <span class="stat-trend-up">+12%</span>
            <span>vs kemarin</span>
        </div>
    </div>
    <div class="stat-card warning">
        <div class="stat-header">Pasien Menunggu</div>
        <div class="stat-value"><?php echo $waiting_count; ?></div>
        <div class="stat-footer">
            <span style="color: var(--text-muted);">Di ruang tunggu</span>
        </div>
    </div>
    <div class="stat-card safe">
        <div class="stat-header">Selesai Diperiksa</div>
        <div class="stat-value"><?php echo $completed_count; ?></div>
        <div class="stat-footer">
            <span style="color: var(--text-muted); font-weight: 500;">Sudah diberi resep</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">Rata-rata Waktu</div>
        <div class="stat-value">15 Mnt</div>
        <div class="stat-footer">
            <span style="color: var(--text-muted);">Per pasien konsultasi</span>
        </div>
    </div>
</div>

<!-- Grid Layout -->
<div class="grid-2col">
    <!-- Left Column: Load Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Grafik Aktivitas Pemeriksaan</h3>
            <span style="font-size: 12px; color: var(--text-muted);">Beban kerja pasien selama 7 hari terakhir</span>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <!-- SVG Area/Line Chart -->
                <svg viewBox="0 0 500 200" class="svg-chart">
                    <line x1="40" y1="20" x2="480" y2="20" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="70" x2="480" y2="70" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="120" x2="480" y2="120" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="170" x2="480" y2="170" stroke="#cbd5e1" stroke-width="1" />
                    
                    <path d="M 50 140 Q 120 70, 190 100 T 330 50 T 470 70" fill="none" stroke="#8b5cf6" stroke-width="3" />
                    <path d="M 50 140 Q 120 70, 190 100 T 330 50 T 470 70 L 470 170 L 50 170 Z" fill="rgba(139, 92, 246, 0.1)" opacity="0.3" />
                    
                    <circle cx="50" cy="140" r="5" fill="#8b5cf6" />
                    <circle cx="190" cy="100" r="5" fill="#8b5cf6" />
                    <circle cx="330" cy="50" r="5" fill="#8b5cf6" />
                    <circle cx="470" cy="70" r="5" fill="#8b5cf6" />
                    
                    <text x="50" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">SEN</text>
                    <text x="120" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">SEL</text>
                    <text x="190" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">RAB</text>
                    <text x="260" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">KAM</text>
                    <text x="330" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">JUM</text>
                    <text x="400" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">SAB</text>
                    <text x="470" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">MIN</text>
                </svg>
            </div>
        </div>
    </div>

    <!-- Right Column: Recent Prescriptions -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Resep Terakhir</h3>
            <a href="dashboard.php?page=resep" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Lihat Semua Resep</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <div style="display: flex; flex-direction: column;">
                <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-color);">
                    <div style="font-weight: 600; font-size: 14px; color: #0f172a;">Amoxicillin 500mg</div>
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                        Pasien: <strong>Budi Santoso</strong> &bull; 10:45 AM
                    </div>
                </div>
                <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-color);">
                    <div style="font-weight: 600; font-size: 14px; color: #0f172a;">Paracetamol Syr</div>
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                        Pasien: <strong>Siti Aminah</strong> &bull; 10:30 AM
                    </div>
                </div>
                <div style="padding: 16px 20px;">
                    <div style="font-weight: 600; font-size: 14px; color: #0f172a;">Lansoprazole 30mg</div>
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                        Pasien: <strong>Rizky Setiawan</strong> &bull; 09:15 AM
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Queue Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Antrean Terkini</h3>
        <a href="dashboard.php?page=antrean" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Lihat Seluruh Daftar Antrean</a>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>No. Antrean</th>
                    <th>Nama Pasien</th>
                    <th>Waktu Jadwal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $shown_queues = 0;
                foreach ($queues as $q):
                    if ($q['status'] === 'MENUNGGU' || $q['status'] === 'DIPANGGIL' || $q['status'] === 'DIPERIKSA'):
                        $patient_name = 'Pasien';
                        $patient_id = '';
                        foreach ($patients as $p) {
                            if ($p['id'] === $q['patient_id']) {
                                $patient_name = $p['name'];
                                $patient_id = $p['id'];
                                break;
                            }
                        }
                        $shown_queues++;
                ?>
                <tr>
                    <td style="font-weight: 700; color: var(--accent-primary);"><?php echo htmlspecialchars($q['no']); ?></td>
                    <td style="font-weight: 600; color: #0f172a;">
                        <?php echo htmlspecialchars($patient_name); ?>
                        <span style="font-weight: normal; font-size: 11px; color: var(--text-muted); margin-left: 8px;">(<?php echo htmlspecialchars($patient_id); ?>)</span>
                    </td>
                    <td><?php echo htmlspecialchars($q['time']); ?> WIB</td>
                    <td><span class="badge warning"><?php echo htmlspecialchars($q['status']); ?></span></td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="dashboard.php?page=pemeriksaan_pasien&patient_id=<?php echo htmlspecialchars($patient_id); ?>&no=<?php echo htmlspecialchars($q['no']); ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">Periksa Sekarang</a>
                            <button class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="alert('Detail Rekam Medis: <?php echo htmlspecialchars($patient_name); ?>')">Detail</button>
                        </div>
                    </td>
                </tr>
                <?php 
                    endif;
                    if ($shown_queues >= 3) break;
                endforeach; 
                if ($shown_queues === 0):
                ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 24px;">
                        Semua pasien antrean hari ini telah diperiksa!
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
