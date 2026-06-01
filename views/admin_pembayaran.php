<?php
// Page 6: Manajemen Pembayaran (Cashier / Billing)

// Process checkout action
$success_msg = '';
if (isset($_GET['action']) && $_GET['action'] === 'pay' && isset($_GET['id'])) {
    $trx_id = $_GET['id'];
    foreach ($_SESSION['payments'] as &$p) {
        if ($p['id'] === $trx_id) {
            $p['status'] = 'Success';
            db_add_audit('Andi Saputra', 'ADMIN', 'PAYMENT', "Penyelesaian Pembayaran Invoice #$trx_id");
            $success_msg = "Pembayaran Invoice <strong>$trx_id</strong> berhasil diselesaikan!";
            break;
        }
    }
    unset($p);
}

// Process Manual Bill Adding
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'add_bill') {
    $patient_id = isset($_POST['patient_id']) ? $_POST['patient_id'] : '';
    $service = isset($_POST['service']) ? $_POST['service'] : '';
    $amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;
    $method = isset($_POST['method']) ? $_POST['method'] : '';

    if (!empty($patient_id) && !empty($service) && $amount > 0) {
        $trx_id = db_generate_payment_id();
        $_SESSION['payments'][] = [
            'id' => $trx_id,
            'patient_id' => $patient_id,
            'date' => date('Y-m-d H:i'),
            'service' => $service,
            'method' => $method,
            'amount' => $amount,
            'status' => 'Pending'
        ];
        db_add_audit('Andi Saputra', 'ADMIN', 'PAYMENT', "Pembuatan Tagihan Manual #$trx_id untuk pasien $patient_id");
        $success_msg = "Invoice tagihan baru <strong>$trx_id</strong> berhasil dibuat dengan status Pending!";
    }
}

// Calculate Stats dynamically
$payments = $_SESSION['payments'];
$patients = db_get_patients();

$total_revenue = 12500000; // baseline
$pending_count = 15;
$success_count = 128;
$average_bill = 450000;

// Add session specific additions
foreach ($payments as $p) {
    if ($p['status'] === 'Success') {
        $total_revenue += $p['amount'];
        $success_count++;
    } else {
        $pending_count++;
    }
}
?>

<div class="content-header">
    <div>
        <h1>Manajemen Pembayaran</h1>
        <p class="page-title-desc">Ringkasan pendapatan dan transaksi klinik hari ini.</p>
    </div>
    <div style="display: flex; gap: 12px;">
        <button class="btn btn-secondary" onclick="alert('Mengekspor laporan keuangan...')">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Ekspor Laporan
        </button>
        <button class="btn btn-primary" onclick="openBillingModal()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Input Tagihan Manual
        </button>
    </div>
</div>

<?php if (!empty($success_msg)): ?>
    <div style="background-color: var(--status-safe-bg); border: 1px solid var(--status-safe); color: #065f46; padding: 16px; border-radius: 12px; font-size: 14px; margin-bottom: 24px;">
        <?php echo $success_msg; ?>
    </div>
<?php endif; ?>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card safe">
        <div class="stat-header">Total Pendapatan</div>
        <div class="stat-value">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></div>
        <div class="stat-footer">
            <span class="stat-trend-up">+8%</span>
            <span>hari ini</span>
        </div>
    </div>
    <div class="stat-card warning">
        <div class="stat-header">Transaksi Pending</div>
        <div class="stat-value"><?php echo $pending_count; ?></div>
        <div class="stat-footer">
            <span style="color: var(--text-muted);">Menunggu pembayaran pasien</span>
        </div>
    </div>
    <div class="stat-card pending">
        <div class="stat-header">Transaksi Selesai</div>
        <div class="stat-value"><?php echo $success_count; ?></div>
        <div class="stat-footer">
            <span style="color: var(--text-muted); font-weight: 500;">Sudah terverifikasi kasir</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">Rata-rata Tagihan</div>
        <div class="stat-value">Rp <?php echo number_format($average_bill, 0, ',', '.'); ?></div>
        <div class="stat-footer">
            <span style="color: var(--text-muted);">Per transaksi medis</span>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid-2col">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tren Pendapatan 7 Hari Terakhir</h3>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <!-- SVG Bar Chart -->
                <svg viewBox="0 0 500 200" class="svg-chart">
                    <!-- Horizontal Grid lines -->
                    <line x1="40" y1="20" x2="480" y2="20" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="70" x2="480" y2="70" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="120" x2="480" y2="120" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="170" x2="480" y2="170" stroke="#cbd5e1" stroke-width="1" />
                    
                    <!-- Bars -->
                    <rect x="60" y="80" width="30" height="90" rx="4" fill="var(--accent-primary)" />
                    <rect x="120" y="110" width="30" height="60" rx="4" fill="var(--accent-primary)" />
                    <rect x="180" y="90" width="30" height="80" rx="4" fill="var(--accent-primary)" />
                    <rect x="240" y="50" width="30" height="120" rx="4" fill="var(--accent-primary)" />
                    <rect x="300" y="100" width="30" height="70" rx="4" fill="var(--accent-primary)" />
                    <rect x="360" y="60" width="30" height="110" rx="4" fill="var(--accent-primary)" />
                    <rect x="420" y="40" width="30" height="130" rx="4" fill="var(--accent-primary)" />
                    
                    <!-- Labels -->
                    <text x="75" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Sen</text>
                    <text x="135" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Sel</text>
                    <text x="195" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Rab</text>
                    <text x="255" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Kam</text>
                    <text x="315" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Jum</text>
                    <text x="375" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Sab</text>
                    <text x="435" y="190" font-size="10" fill="#94a3b8" text-anchor="middle">Min</text>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Metode Populer</h3>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 500;">
                        <span>QRIS / Digital Pay</span>
                        <span>52%</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 52%;"></div>
                    </div>
                </div>
                
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 500;">
                        <span>Transfer Bank</span>
                        <span>28%</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 28%; background: linear-gradient(90deg, #a78bfa, #8b5cf6);"></div>
                    </div>
                </div>
                
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 500;">
                        <span>Tunai</span>
                        <span>20%</span>
                    </div>
                    <div class="poly-progress-bar">
                        <div class="poly-progress-fill" style="width: 20%; background: linear-gradient(90deg, #60a5fa, #3b82f6);"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Transaction Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat Transaksi Terkini</h3>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Pasien</th>
                    <th>Layanan</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): 
                    $patient_name = 'Pasien';
                    $patient_id = '';
                    foreach ($patients as $pt) {
                        if ($pt['id'] === $p['patient_id']) {
                            $patient_name = $pt['name'];
                            $patient_id = $pt['id'];
                            break;
                        }
                    }
                    
                    $status_class = strtolower($p['status']);
                    if ($status_class === 'pending') $status_class = 'warning';
                    elseif ($status_class === 'success') $status_class = 'success';
                    elseif ($status_class === 'gagal') $status_class = 'danger';
                ?>
                <tr>
                    <td style="font-weight: 700; color: #334155;"><?php echo htmlspecialchars($p['id']); ?></td>
                    <td>
                        <div style="font-weight: 600; color: #0f172a;"><?php echo htmlspecialchars($patient_name); ?></div>
                        <div style="font-size: 11px; color: var(--text-muted);"><?php echo htmlspecialchars($patient_id); ?></div>
                    </td>
                    <td><?php echo htmlspecialchars($p['service']); ?></td>
                    <td><?php echo date('d M Y, H:i', strtotime($p['date'])); ?> WIB</td>
                    <td style="font-weight: 500; font-size: 12px; color: #475569;"><?php echo htmlspecialchars($p['method']); ?></td>
                    <td style="font-weight: 700; color: #0f172a;">Rp <?php echo number_format($p['amount'], 0, ',', '.'); ?></td>
                    <td><span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($p['status']); ?></span></td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <?php if ($p['status'] === 'Pending'): ?>
                                <a href="dashboard.php?page=pembayaran&action=pay&id=<?php echo $p['id']; ?>" class="btn btn-success" style="padding: 6px 12px; font-size: 12px;">Bayar</a>
                            <?php endif; ?>
                            <button class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;" onclick="alert('Mencetak kuitansi pembayaran untuk <?php echo htmlspecialchars($p['id']); ?>...')">Detail</button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Manual Bill Dialog -->
<div class="modal-backdrop" id="addBillModal" style="display: none;">
    <div class="modal-content">
        <div class="card-header">
            <h3 class="card-title">Input Tagihan Manual</h3>
            <button class="btn" style="background: transparent; font-size: 20px; padding: 0;" onclick="closeBillingModal()">&times;</button>
        </div>
        <form method="POST" action="dashboard.php?page=pembayaran&action=add_bill">
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label" for="bill_patient">Pilih Pasien</label>
                    <select name="patient_id" id="bill_patient" class="form-control" required>
                        <option value="">-- Pilih Pasien --</option>
                        <?php foreach ($patients as $pt): ?>
                            <option value="<?php echo $pt['id']; ?>">
                                <?php echo htmlspecialchars($pt['name']); ?> (<?php echo htmlspecialchars($pt['id']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="bill_service">Layanan Medis</label>
                    <input type="text" name="service" id="bill_service" class="form-control" placeholder="Contoh: Apotek / Konsultasi Dokter" required>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="bill_amount">Nominal Tagihan (Rp)</label>
                        <input type="number" name="amount" id="bill_amount" class="form-control" placeholder="Contoh: 150000" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="bill_method">Metode Pembayaran</label>
                        <select name="method" id="bill_method" class="form-control">
                            <option value="CASH">Cash / Tunai</option>
                            <option value="DEBIT CARD">Kartu Debit</option>
                            <option value="QRIS">QRIS / LinkAja</option>
                            <option value="ASURANSI">Asuransi / BPJS</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="card-footer" style="padding: 16px 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 12px; background-color: #f8fafc;">
                <button type="button" class="btn btn-secondary" onclick="closeBillingModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Tagihan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openBillingModal() {
        document.getElementById('addBillModal').style.display = 'flex';
    }
    function closeBillingModal() {
        document.getElementById('addBillModal').style.display = 'none';
    }
</script>
