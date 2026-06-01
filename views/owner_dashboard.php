<?php
// Page 12: Dashboard Analytics (Owner Overview)

$medicines = $_SESSION['medicines'];

// Calculate low stock dynamically
$low_stock_count = 0;
foreach ($medicines as $m) {
    if ($m['status'] === 'Kritis' || $m['status'] === 'Rendah') {
        $low_stock_count++;
    }
}

// Calculate revenue and transactions dynamically
$payments = $_SESSION['payments'] ?? [];
$total_revenue = 0;
$success_trx = 0;
foreach ($payments as $p) {
    if ($p['status'] === 'Success') {
        $total_revenue += $p['amount'];
        $success_trx++;
    }
}

$patients = db_get_patients();
$total_patients = count($patients);
?>

<div class="content-header">
    <div>
        <h1>Dashboard Analytics</h1>
        <p class="page-title-desc">Welcome back, Dr. Clinical Smith. Here's your clinic's performance overview.</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">Total Revenue</div>
        <div class="stat-value" style="font-size: 24px;">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></div>
        <div class="stat-footer">
            <span>Dynamic DB value</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">Total Transactions</div>
        <div class="stat-value"><?php echo $success_trx; ?></div>
        <div class="stat-footer">
            <span>Successful payments</span>
        </div>
    </div>
    <div class="stat-card critical">
        <div class="stat-header">Low Stock Medicines</div>
        <div class="stat-value"><?php echo $low_stock_count; ?> Items</div>
        <div class="stat-footer">
            <span class="badge danger" style="font-size: 10px; padding: 2px 6px;">Action Required</span>
        </div>
    </div>
    <div class="stat-card pending">
        <div class="stat-header">Total Patients</div>
        <div class="stat-value"><?php echo $total_patients; ?></div>
        <div class="stat-footer">
            <span>Registered in DB</span>
        </div>
    </div>
</div>

<!-- Main Analytics Row -->
<div class="grid-2col">
    <!-- Revenue Monthly Bar Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Pendapatan Bulanan (Year 2024)</h3>
            <span style="font-size: 12px; color: var(--text-muted);">Financial growth overview for current fiscal year</span>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <svg viewBox="0 0 500 200" class="svg-chart">
                    <line x1="40" y1="20" x2="480" y2="20" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="70" x2="480" y2="70" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="120" x2="480" y2="120" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="170" x2="480" y2="170" stroke="#cbd5e1" stroke-width="1" />
                    
                    <!-- Month Bars -->
                    <rect x="50" y="80" width="20" height="90" rx="2" fill="var(--accent-primary)" />
                    <rect x="110" y="60" width="20" height="110" rx="2" fill="var(--accent-primary)" />
                    <rect x="170" y="90" width="20" height="80" rx="2" fill="var(--accent-primary)" />
                    <rect x="230" y="50" width="20" height="120" rx="2" fill="var(--accent-primary)" />
                    <rect x="290" y="70" width="20" height="100" rx="2" fill="var(--accent-primary)" />
                    <rect x="350" y="40" width="20" height="130" rx="2" fill="var(--accent-primary)" />
                    <rect x="410" y="30" width="20" height="140" rx="2" fill="var(--accent-primary)" />
                    
                    <text x="60" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">JAN</text>
                    <text x="120" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">MAR</text>
                    <text x="180" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">MAY</text>
                    <text x="240" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">JUL</text>
                    <text x="300" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">SEP</text>
                    <text x="360" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">NOV</text>
                    <text x="420" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">DEC</text>
                </svg>
            </div>
        </div>
    </div>

    <!-- Medicine Use Pie Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Statistik Penggunaan Obat</h3>
            <span style="font-size: 12px; color: var(--text-muted);">Top categories by volume (2.4k UNITS)</span>
        </div>
        <div class="card-body">
            <div style="display: flex; gap: 16px; align-items: center; justify-content: center; height: 100%;">
                <div style="width: 120px; height: 120px;">
                    <!-- SVG Pie Chart -->
                    <svg viewBox="0 0 36 36" style="width: 100%; height: 100%; transform: rotate(-90deg);">
                        <!-- Donut chart sectors -->
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#e2e8f0" stroke-width="4"/>
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="var(--accent-primary)" stroke-width="4" stroke-dasharray="45 100" stroke-dashoffset="0"/>
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#a78bfa" stroke-width="4" stroke-dasharray="30 100" stroke-dashoffset="-45"/>
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#60a5fa" stroke-width="4" stroke-dasharray="25 100" stroke-dashoffset="-75"/>
                    </svg>
                </div>
                <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13px;">
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: var(--accent-primary);"></div>
                        <span>Antibiotik (45%)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #a78bfa;"></div>
                        <span>Analgesik (30%)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #60a5fa;"></div>
                        <span>Lainnya (25%)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Capacity and Low Stock Grid -->
<div class="grid-2col">
    <!-- Clinic Capacity -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Performa Klinik</h3>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-direction: column; gap: 18px;">
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600;">
                        <span>POLI UMUM</span>
                        <span>88% CAPACITY</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 88%;"></div>
                    </div>
                </div>
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600;">
                        <span>POLI GIGI</span>
                        <span>64% CAPACITY</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 64%; background: #a78bfa;"></div>
                    </div>
                </div>
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600;">
                        <span>LABORATORIUM</span>
                        <span>92% CAPACITY</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 92%; background: #10b981;"></div>
                    </div>
                </div>
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 600;">
                        <span>APOTEK</span>
                        <span>76% CAPACITY</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 76%; background: #f59e0b;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Medicine Low Stock table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Stok Obat Menipis</h3>
            <a href="dashboard.php?page=log_stok" class="btn btn-secondary" style="font-size: 11px; padding: 4px 8px;">VIEW LOGS</a>
        </div>
        <div class="table-responsive">
            <table class="custom-table" style="font-size: 13px;">
                <thead>
                    <tr>
                        <th>Medicine Name</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $low_stock_medicines = [];
                    foreach ($medicines as $m) {
                        if ($m['status'] === 'Kritis' || $m['status'] === 'Rendah') {
                            $low_stock_medicines[] = $m;
                        }
                    }
                    if (!empty($low_stock_medicines)):
                        foreach ($low_stock_medicines as $m):
                            $badge_class = ($m['status'] === 'Kritis') ? 'danger' : 'warning';
                            $status_text = ($m['status'] === 'Kritis') ? 'CRITICAL' : 'REORDER';
                    ?>
                        <tr>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($m['name']); ?></td>
                            <td style="font-weight: 700; color: var(--status-critical);"><?php echo htmlspecialchars($m['stock']); ?> Unit</td>
                            <td><span class="badge <?php echo $badge_class; ?>" style="font-size: 9px; padding: 2px 6px;"><?php echo $status_text; ?></span></td>
                        </tr>
                    <?php 
                        endforeach;
                    else:
                    ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 24px;">Semua stok obat dalam kondisi aman.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
