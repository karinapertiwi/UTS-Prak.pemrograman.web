<?php // app/views/dashboard.php ?>

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Ringkasan data e-commerce Anda</p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,.15);">
            <svg width="20" height="20" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h8M4 18h12"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Kategori</div>
            <div class="stat-value"><?= $totalCategories ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(99,102,241,.15);">
            <svg width="20" height="20" fill="none" stroke="#818cf8" stroke-width="2" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Produk</div>
            <div class="stat-value"><?= $totalProducts ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,.15);">
            <svg width="20" height="20" fill="none" stroke="#f59e0b" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Supplier</div>
            <div class="stat-value"><?= $totalSuppliers ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,.15);">
            <svg width="20" height="20" fill="none" stroke="#10b981" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8v0m0 8v2m0-10V6"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Transaksi</div>
            <div class="stat-value"><?= $totalTransactions ?></div>
        </div>
    </div>
    <div class="stat-card" style="grid-column: span 2;">
        <div class="stat-icon" style="background:rgba(16,185,129,.15);">
            <svg width="20" height="20" fill="none" stroke="#10b981" stroke-width="2" viewBox="0 0 24 24"><path d="M9 14l6-6M9 9h.01M15 15h.01"/><circle cx="12" cy="12" r="10"/></svg>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Pendapatan (Paid + Completed)</div>
            <div class="stat-value">Rp <?= number_format($revenue, 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<?php if (!empty($lowStock)): ?>
<div class="card" style="margin-top:8px;">
    <div class="card-header">
        <div class="card-title">⚠ Stok Hampir Habis</div>
        <a href="index.php?page=products" class="btn btn-ghost btn-sm">Kelola Produk</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lowStock as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><span class="badge badge-blue"><?= htmlspecialchars($p['category_name'] ?? '-') ?></span></td>
                    <td><span class="badge badge-red"><?= $p['stock'] ?> unit</span></td>
                    <td><a href="index.php?page=products&action=edit&id=<?= $p['id'] ?>" class="btn btn-ghost btn-sm">Edit</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:24px;">
    <div class="card">
        <div class="card-header"><div class="card-title">Menu Cepat</div></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:10px;">
            <a href="index.php?page=categories" class="btn btn-ghost">📋 Kelola Kategori</a>
            <a href="index.php?page=products&action=create" class="btn btn-primary">+ Tambah Produk</a>
            <a href="index.php?page=suppliers" class="btn btn-ghost">🏢 Kelola Supplier</a>
            <a href="index.php?page=transactions&action=create" class="btn btn-success">🛒 Buat Transaksi</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><div class="card-title">Status Transaksi</div></div>
        <div class="card-body">
            <?php
            $statusMap = [
                'pending'   => ['label'=>'Pending',   'class'=>'badge-yellow'],
                'paid'      => ['label'=>'Dibayar',   'class'=>'badge-blue'],
                'shipped'   => ['label'=>'Dikirim',   'class'=>'badge-purple'],
                'completed' => ['label'=>'Selesai',   'class'=>'badge-green'],
                'cancelled' => ['label'=>'Dibatalkan','class'=>'badge-red'],
            ];
            if (empty($summary)): ?>
                <p style="color:var(--muted);font-size:14px;">Belum ada transaksi.</p>
            <?php else:
                foreach ($statusMap as $key => $map):
                    if (!isset($summary[$key])) continue;
                    $s = $summary[$key];
            ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border);">
                <span class="badge <?= $map['class'] ?>"><?= $map['label'] ?></span>
                <span style="font-size:13px;color:var(--muted);"><?= $s['count'] ?> transaksi &mdash; Rp <?= number_format($s['total'],0,',','.') ?></span>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>
