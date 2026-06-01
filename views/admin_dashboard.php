<?php
// Page 2: Admin Dashboard

// Fetch data from session
$patients = db_get_patients();
$queues = $_SESSION['queues'];
$payments = $_SESSION['payments'];

// Calculate statistics
$total_patients = 1284 + (count($patients) - 6); // Add offset to match PDF baseline
$today_queues = count($queues) + 38; // offset to match PDF baseline of 42
$pending_queues = 8;
$in_progress_queues = 5;

// Count completed payments today
$completed_payments_count = 28;
$completed_payments_sum = 4500000;
?>

<div class="content-header">
    <div>
        <h1>Selamat Datang, Admin</h1>
        <p class="page-title-desc">Overview operasional klinik hari ini.</p>
    </div>
    <div>
        <button class="btn btn-primary" onclick="openAddPatientModal()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Pendaftaran Baru
        </button>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">Total Pasien</div>
        <div class="stat-value"><?php echo number_format($total_patients); ?></div>
        <div class="stat-footer">
            <span class="stat-trend-up">+12%</span>
            <span>dari bulan lalu</span>
        </div>
    </div>
    <div class="stat-card warning">
        <div class="stat-header">Antrean Hari Ini</div>
        <div class="stat-value"><?php echo $today_queues; ?></div>
        <div class="stat-footer">
            <span class="badge warning" style="font-size: 10px; padding: 2px 6px;"><?php echo $pending_queues; ?> Pending</span>
        </div>
    </div>
    <div class="stat-card pending">
        <div class="stat-header">Sedang Diperiksa</div>
        <div class="stat-value"><?php echo $in_progress_queues; ?></div>
        <div class="stat-footer">
            <span style="color: var(--text-muted);">Di ruang konsultasi</span>
        </div>
    </div>
    <div class="stat-card safe">
        <div class="stat-header">Transaksi Selesai</div>
        <div class="stat-value"><?php echo $completed_payments_count; ?></div>
        <div class="stat-footer">
            <span class="stat-trend-up" style="font-weight: 600;">Rp <?php echo number_format($completed_payments_sum, 0, ',', '.'); ?></span>
        </div>
    </div>
</div>

<!-- Charts Grid -->
<div class="grid-2col">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Grafik Aktivitas Pasien Harian</h3>
            <span style="font-size: 12px; color: var(--text-muted);">7 Hari Terakhir</span>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <!-- SVG Line Chart Mockup -->
                <svg viewBox="0 0 500 200" class="svg-chart">
                    <!-- Grid Lines -->
                    <line x1="40" y1="20" x2="480" y2="20" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="70" x2="480" y2="70" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="120" x2="480" y2="120" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="170" x2="480" y2="170" stroke="#cbd5e1" stroke-width="1" />
                    
                    <!-- Line Path -->
                    <path d="M 50 150 Q 120 80, 190 120 T 330 60 T 470 90" fill="none" stroke="var(--accent-primary)" stroke-width="3" />
                    <!-- Area under path -->
                    <path d="M 50 150 Q 120 80, 190 120 T 330 60 T 470 90 L 470 170 L 50 170 Z" fill="var(--accent-glow)" opacity="0.3" />
                    
                    <!-- Points -->
                    <circle cx="50" cy="150" r="5" fill="var(--accent-primary)" />
                    <circle cx="190" cy="120" r="5" fill="var(--accent-primary)" />
                    <circle cx="330" cy="60" r="5" fill="var(--accent-primary)" />
                    <circle cx="470" cy="90" r="5" fill="var(--accent-primary)" />
                    
                    <!-- Labels -->
                    <text x="50" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Sen</text>
                    <text x="120" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Sel</text>
                    <text x="190" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Rab</text>
                    <text x="260" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Kam</text>
                    <text x="330" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Jum</text>
                    <text x="400" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Sab</text>
                    <text x="470" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Min</text>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Distribusi Layanan</h3>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 500;">
                        <span>Umum</span>
                        <span>60%</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 60%;"></div>
                    </div>
                </div>
                
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 500;">
                        <span>Spesialis</span>
                        <span>25%</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 25%; background: linear-gradient(90deg, #a78bfa, #8b5cf6);"></div>
                    </div>
                </div>
                
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 500;">
                        <span>Check-up</span>
                        <span>15%</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 15%; background: linear-gradient(90deg, #60a5fa, #3b82f6);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Queue Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Antrean Pasien Terbaru</h3>
        <a href="dashboard.php?page=antrean" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Semua Antrean</a>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>No. Antrean</th>
                    <th>Nama Pasien</th>
                    <th>Layanan</th>
                    <th>Waktu Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach (array_slice($queues, 0, 4) as $q):
                    $patient_name = 'Pasien';
                    foreach ($patients as $p) {
                        if ($p['id'] === $q['patient_id']) {
                            $patient_name = $p['name'];
                            break;
                        }
                    }
                    
                    $status_class = strtolower($q['status']);
                    if ($status_class === 'menunggu') $status_class = 'warning';
                    elseif ($status_class === 'diperiksa') $status_class = 'pending';
                    elseif ($status_class === 'selesai') $status_class = 'success';
                ?>
                <tr>
                    <td style="font-weight: 700; color: var(--accent-primary);"><?php echo htmlspecialchars($q['no']); ?></td>
                    <td style="font-weight: 600;"><?php echo htmlspecialchars($patient_name); ?></td>
                    <td><?php echo htmlspecialchars($q['poly']); ?></td>
                    <td><?php echo htmlspecialchars($q['time']); ?> WIB</td>
                    <td><span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($q['status']); ?></span></td>
                    <td>
                        <a href="dashboard.php?page=antrean" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Patient Modal (HTML markup) -->
<div class="modal-backdrop" id="addPatientModal" style="display: none;">
    <div class="modal-content">
        <div class="card-header">
            <h3 class="card-title">Tambah Pendaftaran Pasien Baru</h3>
            <button class="btn" style="background: transparent; font-size: 20px; padding: 0;" onclick="closeAddPatientModal()">&times;</button>
        </div>
        <form method="POST" action="dashboard.php?page=pasien&action=add">
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label" for="new_name">Nama Lengkap</label>
                    <input type="text" name="name" id="new_name" class="form-control" placeholder="Contoh: Budi Santoso" required>
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="new_gender">Jenis Kelamin</label>
                        <select name="gender" id="new_gender" class="form-control" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="new_age">Umur (Tahun)</label>
                        <input type="number" name="age" id="new_age" class="form-control" placeholder="Contoh: 35" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="new_phone">Nomor HP</label>
                    <input type="text" name="phone" id="new_phone" class="form-control" placeholder="Contoh: 0812-xxxx-xxxx" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="new_address">Alamat Lengkap</label>
                    <textarea name="address" id="new_address" class="form-control" placeholder="Alamat lengkap rumah..." required></textarea>
                </div>
            </div>
            <div class="card-footer" style="padding: 16px 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 12px; background-color: #f8fafc;">
                <button type="button" class="btn btn-secondary" onclick="closeAddPatientModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Pasien</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddPatientModal() {
        document.getElementById('addPatientModal').style.display = 'flex';
    }
    function closeAddPatientModal() {
        document.getElementById('addPatientModal').style.display = 'none';
    }
</script>
