<?php
// Page 13: Laporan Keuangan (Financial Reports)

$patients = db_get_patients();
$payments = $_SESSION['payments'];

// Search filter
$search_query = isset($_GET['search_trx']) ? trim($_GET['search_trx']) : '';

$filtered_payments = [];
foreach ($payments as $p) {
    $patient_name = 'Pasien';
    foreach ($patients as $pt) {
        if ($pt['id'] === $p['patient_id']) {
            $patient_name = $pt['name'];
            break;
        }
    }
    
    $match = true;
    if ($search_query !== '') {
        $match = (stripos($p['id'], $search_query) !== false) || 
                 (stripos($patient_name, $search_query) !== false) || 
                 (stripos($p['service'], $search_query) !== false);
    }
    
    if ($match) {
        $p['patient_name'] = $patient_name;
        $filtered_payments[] = $p;
    }
}

// Calculate financial stats dynamically
$total_revenue = 0;
$total_transactions = count($payments);
$success_count = 0;
$outstanding_payments = 0;

foreach ($payments as $p) {
    if ($p['status'] === 'Success') {
        $total_revenue += $p['amount'];
        $success_count++;
    } elseif ($p['status'] === 'Pending') {
        $outstanding_payments += $p['amount'];
    }
}

$average_bill = ($success_count > 0) ? ($total_revenue / $success_count) : 0;
?>

<div class="content-header">
    <div>
        <h1>Laporan Keuangan</h1>
        <p class="page-title-desc">Overview performa finansial klinik dalam periode tertentu.</p>
    </div>
    <div style="display: flex; gap: 12px; align-items: center;">
        <span style="font-size: 13px; font-weight: 600; color: var(--text-muted); background-color: white; border: 1px solid var(--border-color); padding: 8px 16px; border-radius: 8px;">
            Jan 1, 2026 - Jan 31, 2026
        </span>
        <button class="btn btn-secondary" onclick="alert('Mengekspor laporan keuangan bulanan...')">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export
        </button>
    </div>
</div>

<!-- Financial Summary Stats -->
<div class="stats-grid">
    <div class="stat-card safe">
        <div class="stat-header">Total Pendapatan</div>
        <div class="stat-value" style="font-size: 24px;">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></div>
        <div class="stat-footer">
            <span>Dynamic DB value</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">Total Transaksi</div>
        <div class="stat-value"><?php echo $total_transactions; ?></div>
        <div class="stat-footer">
            <span>Transaksi terproses</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">Rata-rata Transaksi</div>
        <div class="stat-value">Rp <?php echo number_format($average_bill, 0, ',', '.'); ?></div>
        <div class="stat-footer">
            <span>Per kunjungan medis</span>
        </div>
    </div>
    <div class="stat-card warning">
        <div class="stat-header">Outstanding Payments</div>
        <div class="stat-value">Rp <?php echo number_format($outstanding_payments, 0, ',', '.'); ?></div>
        <div class="stat-footer">
            <span>Tagihan Pending</span>
        </div>
    </div>
</div>

<!-- Revenue Trend and Methods -->
<div class="grid-2col">
    <!-- Trend Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tren Pendapatan</h3>
            <div style="display: flex; gap: 8px;">
                <button class="btn btn-secondary" style="padding: 4px 10px; font-size: 11px; background-color: var(--accent-primary); color: white;">Daily</button>
                <button class="btn btn-secondary" style="padding: 4px 10px; font-size: 11px;" onclick="alert('Memuat grafik mingguan...')">Weekly</button>
            </div>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <svg viewBox="0 0 500 200" class="svg-chart">
                    <!-- Chart lines -->
                    <line x1="40" y1="20" x2="480" y2="20" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="70" x2="480" y2="70" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="120" x2="480" y2="120" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="170" x2="480" y2="170" stroke="#cbd5e1" stroke-width="1" />
                    
                    <path d="M 50 150 L 150 90 L 250 110 L 350 40 L 470 60" fill="none" stroke="var(--status-safe)" stroke-width="3" />
                    <path d="M 50 150 L 150 90 L 250 110 L 350 40 L 470 60 L 470 170 L 50 170 Z" fill="rgba(16, 185, 129, 0.08)" opacity="0.3" />
                    
                    <circle cx="50" cy="150" r="4" fill="var(--status-safe)" />
                    <circle cx="150" cy="90" r="4" fill="var(--status-safe)" />
                    <circle cx="250" cy="110" r="4" fill="var(--status-safe)" />
                    <circle cx="350" cy="40" r="4" fill="var(--status-safe)" />
                    <circle cx="470" cy="60" r="4" fill="var(--status-safe)" />
                    
                    <text x="50" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">Week 1</text>
                    <text x="150" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">Week 2</text>
                    <text x="250" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">Week 3</text>
                    <text x="350" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">Week 4</text>
                </svg>
            </div>
        </div>
    </div>

    <!-- Payment Methods Pie -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Metode Pembayaran</h3>
            <span style="font-size: 12px; color: var(--text-muted);">Distribusi sumber transaksi</span>
        </div>
        <div class="card-body">
            <div style="display: flex; gap: 16px; align-items: center; justify-content: center; height: 100%;">
                <div style="width: 120px; height: 120px;">
                    <svg viewBox="0 0 36 36" style="width: 100%; height: 100%; transform: rotate(-90deg);">
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#e2e8f0" stroke-width="4"/>
                        <!-- BPJS 45%, Debit 30%, Cash 20%, Others 5% -->
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#3b82f6" stroke-width="4" stroke-dasharray="45 100" stroke-dashoffset="0"/>
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#10b981" stroke-width="4" stroke-dasharray="30 100" stroke-dashoffset="-45"/>
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#f59e0b" stroke-width="4" stroke-dasharray="20 100" stroke-dashoffset="-75"/>
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#ef4444" stroke-width="4" stroke-dasharray="5 100" stroke-dashoffset="-95"/>
                    </svg>
                </div>
                <div style="display: flex; flex-direction: column; gap: 6px; font-size: 12px;">
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #3b82f6;"></div>
                        <span>Asuransi/BPJS (45%)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #10b981;"></div>
                        <span>Debit Card (30%)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #f59e0b;"></div>
                        <span>Cash (20%)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #ef4444;"></div>
                        <span>Others (5%)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaction details table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Transaksi Finansial</h3>
        <div>
            <form method="GET" action="dashboard.php" style="display: flex; gap: 8px;">
                <input type="hidden" name="page" value="keuangan">
                <input type="text" name="search_trx" class="form-control" placeholder="Cari nama atau No. TRX..." value="<?php echo htmlspecialchars($search_query); ?>" style="padding: 6px 12px; font-size: 13px; width: 220px;">
                <button type="submit" class="btn btn-secondary" style="padding: 6px 12px; font-size: 13px;">Cari</button>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>No. Transaksi</th>
                    <th>Pasien</th>
                    <th>Layanan</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal & Waktu</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($filtered_payments) > 0): ?>
                    <?php foreach ($filtered_payments as $fp): 
                        $status_class = strtolower($fp['status']);
                        if ($status_class === 'success') $status_class = 'success';
                        elseif ($status_class === 'pending') $status_class = 'warning';
                        elseif ($status_class === 'gagal') $status_class = 'danger';
                    ?>
                    <tr>
                        <td style="font-weight: 700; color: #334155;"><?php echo htmlspecialchars($fp['id']); ?></td>
                        <td style="font-weight: 600; color: #0f172a;"><?php echo htmlspecialchars($fp['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($fp['service']); ?></td>
                        <td style="font-weight: 500;"><?php echo htmlspecialchars($fp['method']); ?></td>
                        <td style="font-weight: 700; color: #0f172a;">Rp <?php echo number_format($fp['amount'], 0, ',', '.'); ?></td>
                        <td><span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($fp['status']); ?></span></td>
                        <td><?php echo date('d M Y &bull; H:i', strtotime($fp['date'])); ?> WIB</td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 24px;">
                            Tidak ditemukan transaksi finansial.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
