<?php
// Page 14: Monitoring Obat (Medicine Inventory Management)

// Process Stock Additions
$success_msg = '';
if (isset($_GET['action']) && $_GET['action'] === 'restock' && isset($_GET['id'])) {
    $med_id = (int)$_GET['id'];
    foreach ($_SESSION['medicines'] as &$m) {
        if ($m['id'] === $med_id) {
            $prev_stock = $m['stock'];
            $restock_amount = $m['max_stock'] - $m['stock']; // Fill up to capacity
            $m['stock'] = $m['max_stock'];
            $m['status'] = 'Aman';
            
            // Add Stock Log
            array_unshift($_SESSION['stock_logs'], [
                'time' => date('Y-m-d H:i') . ' WIB',
                'name' => $m['name'],
                'type' => 'MASUK STOK',
                'desc' => "Restock Manual (Owner Refill)",
                'amount' => '+' . $restock_amount,
                'user' => 'Dr. Clinical Smith'
            ]);
            
            db_add_audit('Dr. Clinical Smith', 'OWNER', 'STOCK', "Pengisian Ulang Stok Obat " . $m['name'] . " sebesar +" . $restock_amount);
            $success_msg = "Obat <strong>" . htmlspecialchars($m['name']) . "</strong> berhasil di-restock ke kapasitas maksimal (+" . $restock_amount . " unit).";
            break;
        }
    }
    unset($m);
}

// Add new drug from modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'new_drug') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $category = isset($_POST['category']) ? $_POST['category'] : '';
    $price = isset($_POST['price']) ? (int)$_POST['price'] : 0;
    $stock = isset($_POST['stock']) ? (int)$_POST['stock'] : 0;
    $max_stock = isset($_POST['max_stock']) ? (int)$_POST['max_stock'] : 1000;

    if (!empty($name) && $price > 0 && $stock > 0) {
        $status = 'Aman';
        if ($stock <= $max_stock * 0.1) $status = 'Kritis';
        elseif ($stock <= $max_stock * 0.3) $status = 'Rendah';
        $max_id = 0;
        foreach ($_SESSION['medicines'] as $m) {
            if ($m['id'] > $max_id) {
                $max_id = $m['id'];
            }
        }
        $new_id = $max_id + 1;
        $_SESSION['medicines'][] = [
            'id' => $new_id,
            'name' => $name,
            'category' => $category,
            'price' => $price,
            'stock' => $stock,
            'max_stock' => $max_stock,
            'status' => $status
        ];
        
        // Log Initial Stock
        array_unshift($_SESSION['stock_logs'], [
            'time' => date('Y-m-d H:i') . ' WIB',
            'name' => $name,
            'type' => 'MASUK STOK',
            'desc' => "Registrasi Inventaris Awal",
            'amount' => '+' . $stock,
            'user' => 'Dr. Clinical Smith'
        ]);
        
        db_add_audit('Dr. Clinical Smith', 'OWNER', 'STOCK', "Tambah Inventaris Obat Baru #$new_id - $name");
        $success_msg = "Obat baru <strong>" . htmlspecialchars($name) . "</strong> berhasil didaftarkan ke inventaris!";
    }
}

// Search filter
$search_query = isset($_GET['search_med']) ? trim($_GET['search_med']) : '';

$filtered_meds = [];
foreach ($_SESSION['medicines'] as $m) {
    $match = true;
    if ($search_query !== '') {
        $match = (stripos($m['name'], $search_query) !== false) || 
                 (stripos($m['category'], $search_query) !== false);
    }
    
    if ($match) {
        $filtered_meds[] = $m;
    }
}

// Calculate stats dynamically
$total_items = count($_SESSION['medicines']);
$low_stock_alerts = 0;
$total_price = 0;
$total_usage = 0;

foreach ($_SESSION['medicines'] as $m) {
    if ($m['status'] === 'Kritis' || $m['status'] === 'Rendah') {
        $low_stock_alerts++;
    }
    $total_price += $m['price'];
    $total_usage += max(0, $m['max_stock'] - $m['stock']);
}

$average_price = ($total_items > 0) ? ($total_price / $total_items) : 0;
?>

<div class="content-header">
    <div>
        <h1>Monitoring Obat</h1>
        <p class="page-title-desc">Pantau ketersediaan dan tren penggunaan inventaris medis secara real-time.</p>
    </div>
    <div style="display: flex; gap: 12px;">
        <button class="btn btn-secondary" onclick="alert('Mengekspor laporan stok...')">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export
        </button>
        <button class="btn btn-primary" onclick="openAddDrugModal()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Stok / Obat
        </button>
    </div>
</div>

<?php if (!empty($success_msg)): ?>
    <div style="background-color: var(--status-safe-bg); border: 1px solid var(--status-safe); color: #065f46; padding: 16px; border-radius: 12px; font-size: 14px; margin-bottom: 24px;">
        <?php echo $success_msg; ?>
    </div>
<?php endif; ?>

<!-- Live Stats Row -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">Total Item Stok</div>
        <div class="stat-value"><?php echo $total_items; ?> SKU</div>
        <div class="stat-footer">
            <span>Bulan ini</span>
        </div>
    </div>
    <div class="stat-card critical">
        <div class="stat-header">Alert Stok Rendah</div>
        <div class="stat-value"><?php echo $low_stock_alerts; ?> Item</div>
        <div class="stat-footer">
            <span style="color: var(--status-critical); font-weight: 600;">Segera lakukan re-order vendor</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">Rata-rata Harga Obat</div>
        <div class="stat-value">Rp <?php echo number_format($average_price, 0, ',', '.'); ?></div>
        <div class="stat-footer">
            <span>Berdasarkan inventaris</span>
        </div>
    </div>
    <div class="stat-card pending">
        <div class="stat-header">Total Penggunaan</div>
        <div class="stat-value"><?php echo number_format($total_usage, 0, ',', '.'); ?> Unit</div>
        <div class="stat-footer">
            <span>Akumulasi dari sisa stok</span>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid-2col">
    <!-- Usage Trend Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tren Penggunaan Obat</h3>
            <span style="font-size: 12px; color: var(--text-muted);">Statistik penggunaan bulanan tahun 2026 (6 Bulan Terakhir)</span>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <svg viewBox="0 0 500 200" class="svg-chart">
                    <line x1="40" y1="20" x2="480" y2="20" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="70" x2="480" y2="70" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="120" x2="480" y2="120" stroke="#f1f5f9" stroke-width="1" />
                    <line x1="40" y1="170" x2="480" y2="170" stroke="#cbd5e1" stroke-width="1" />
                    
                    <path d="M 50 140 Q 120 70, 190 110 T 330 60 T 470 50" fill="none" stroke="var(--accent-primary)" stroke-width="3" />
                    <path d="M 50 140 Q 120 70, 190 110 T 330 60 T 470 50 L 470 170 L 50 170 Z" fill="var(--accent-glow)" opacity="0.3" />
                    
                    <circle cx="50" cy="140" r="4" fill="var(--accent-primary)" />
                    <circle cx="190" cy="110" r="4" fill="var(--accent-primary)" />
                    <circle cx="330" cy="60" r="4" fill="var(--accent-primary)" />
                    <circle cx="470" cy="50" r="4" fill="var(--accent-primary)" />
                    
                    <text x="50" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">JAN</text>
                    <text x="134" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">FEB</text>
                    <text x="218" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">MAR</text>
                    <text x="302" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">APR</text>
                    <text x="386" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">MEI</text>
                    <text x="470" y="190" font-size="9" fill="#94a3b8" text-anchor="middle">JUN</text>
                </svg>
            </div>
        </div>
    </div>

    <!-- Bestseller Categories -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Kategori Terlaris</h3>
            <span style="font-size: 12px; color: var(--text-muted);">Distribusi penjualan obat (85% Terjual)</span>
        </div>
        <div class="card-body">
            <div style="display: flex; gap: 16px; align-items: center; justify-content: center; height: 100%;">
                <div style="width: 120px; height: 120px;">
                    <svg viewBox="0 0 36 36" style="width: 100%; height: 100%; transform: rotate(-90deg);">
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#e2e8f0" stroke-width="4"/>
                        <!-- Antibio 45%, Analgesic 25%, Vitamin 15%, other 15% -->
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="var(--accent-primary)" stroke-width="4" stroke-dasharray="45 100" stroke-dashoffset="0"/>
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#a78bfa" stroke-width="4" stroke-dasharray="25 100" stroke-dashoffset="-45"/>
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#f59e0b" stroke-width="4" stroke-dasharray="15 100" stroke-dashoffset="-70"/>
                        <circle cx="18" cy="18" r="15.91" fill="none" stroke="#60a5fa" stroke-width="4" stroke-dasharray="15 100" stroke-dashoffset="-85"/>
                    </svg>
                </div>
                <div style="display: flex; flex-direction: column; gap: 6px; font-size: 12px;">
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: var(--accent-primary);"></div>
                        <span>Antibiotik (45%)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #a78bfa;"></div>
                        <span>Analgesik (25%)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #f59e0b;"></div>
                        <span>Vitamin (15%)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #60a5fa;"></div>
                        <span>Lainnya (15%)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Card Inventory Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Inventaris Obat</h3>
        <div>
            <form method="GET" action="dashboard.php" style="display: flex; gap: 8px;">
                <input type="hidden" name="page" value="obat">
                <input type="text" name="search_med" class="form-control" placeholder="Cari obat, kategori..." value="<?php echo htmlspecialchars($search_query); ?>" style="padding: 6px 12px; font-size: 13px; width: 220px;">
                <button type="submit" class="btn btn-secondary" style="padding: 6px 12px; font-size: 13px;">Cari</button>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Harga Satuan</th>
                    <th>Sisa Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($filtered_meds) > 0): ?>
                    <?php foreach ($filtered_meds as $m): 
                        $status_class = 'success';
                        if ($m['status'] === 'Kritis') $status_class = 'danger';
                        elseif ($m['status'] === 'Rendah') $status_class = 'warning';
                    ?>
                    <tr>
                        <td style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($m['name']); ?></td>
                        <td><?php echo htmlspecialchars($m['category']); ?></td>
                        <td style="font-weight: 600;">Rp <?php echo number_format($m['price'], 0, ',', '.'); ?></td>
                        <td style="font-weight: 600;"><?php echo $m['stock']; ?> <span style="font-weight: normal; color: var(--text-muted); font-size: 12px;">/ <?php echo $m['max_stock']; ?></span></td>
                        <td><span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($m['status']); ?></span></td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="dashboard.php?page=obat&action=restock&id=<?php echo $m['id']; ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">Restock</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 24px;">
                            Obat tidak ditemukan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Drug Modal -->
<div class="modal-backdrop" id="addDrugModal" style="display: none;">
    <div class="modal-content">
        <div class="card-header">
            <h3 class="card-title">Registrasi Obat Baru</h3>
            <button class="btn" style="background: transparent; font-size: 20px; padding: 0;" onclick="closeAddDrugModal()">&times;</button>
        </div>
        <form method="POST" action="dashboard.php?page=obat&action=new_drug">
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label" for="med_new_name">Nama Obat & Sediaan</label>
                    <input type="text" name="name" id="med_new_name" class="form-control" placeholder="Contoh: Metformin 500mg" required>
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="med_new_cat">Kategori Obat</label>
                        <select name="category" id="med_new_cat" class="form-control">
                            <option value="Antibiotik">Antibiotik</option>
                            <option value="Analgesik">Analgesik</option>
                            <option value="Suplemen">Suplemen</option>
                            <option value="Kolesterol">Kolesterol</option>
                            <option value="Antihistamin">Antihistamin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="med_new_price">Harga Jual Satuan (Rp)</label>
                        <input type="number" name="price" id="med_new_price" class="form-control" placeholder="Contoh: 15000" required>
                    </div>
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="med_new_stock">Stok Awal</label>
                        <input type="number" name="stock" id="med_new_stock" class="form-control" placeholder="Contoh: 100" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="med_new_max">Kapasitas Maksimal</label>
                        <input type="number" name="max_stock" id="med_new_max" class="form-control" placeholder="Contoh: 1000" value="1000">
                    </div>
                </div>
            </div>
            
            <div class="card-footer" style="padding: 16px 24px; border-top: 1px solid var(--border-color); display: flex; justify-content: flex-end; gap: 12px; background-color: #f8fafc;">
                <button type="button" class="btn btn-secondary" onclick="closeAddDrugModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Obat</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddDrugModal() {
        document.getElementById('addDrugModal').style.display = 'flex';
    }
    function closeAddDrugModal() {
        document.getElementById('addDrugModal').style.display = 'none';
    }
</script>
