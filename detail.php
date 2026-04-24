<?php // app/views/transactions/detail.php

$statusMap = [
    'pending'   => ['label' => 'Pending',    'class' => 'badge-yellow'],
    'paid'      => ['label' => 'Dibayar',    'class' => 'badge-blue'],
    'shipped'   => ['label' => 'Dikirim',    'class' => 'badge-purple'],
    'completed' => ['label' => 'Selesai',    'class' => 'badge-green'],
    'cancelled' => ['label' => 'Dibatalkan', 'class' => 'badge-red'],
];
$s = $statusMap[$transaction['status']] ?? ['label' => $transaction['status'], 'class' => 'badge-gray'];
?>

<div class="breadcrumb">
    <a href="index.php?page=transactions">Transaksi</a>
    <span>/</span>
    <span><?= htmlspecialchars($transaction['transaction_code']) ?></span>
</div>

<div class="page-header">
    <div>
        <h1><?= htmlspecialchars($transaction['transaction_code']) ?></h1>
        <p>Detail transaksi pelanggan</p>
    </div>
    <a href="index.php?page=transactions" class="btn btn-ghost">← Kembali</a>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start;">

    <!-- KIRI: DETAIL PRODUK -->
    <div style="display:flex;flex-direction:column;gap:20px;">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Item Transaksi</div>
                <span class="badge badge-gray"><?= count($transaction['details']) ?> item</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th>Harga Satuan</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaction['details'] as $i => $item): ?>
                        <tr>
                            <td style="color:var(--muted);"><?= $i + 1 ?></td>
                            <td style="font-weight:500;"><?= htmlspecialchars($item['product_name']) ?></td>
                            <td>Rp <?= number_format($item['unit_price'], 0, ',', '.') ?></td>
                            <td><span class="badge badge-gray"><?= $item['quantity'] ?></span></td>
                            <td style="font-weight:700;color:#60a5fa;">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align:right;font-weight:700;padding:14px 16px;">Total</td>
                            <td style="font-weight:700;font-size:16px;color:#34d399;padding:14px 16px;">
                                Rp <?= number_format($transaction['total_amount'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php if ($transaction['notes']): ?>
        <div class="card">
            <div class="card-header"><div class="card-title">Catatan</div></div>
            <div class="card-body">
                <p style="font-size:14px;color:var(--muted);"><?= nl2br(htmlspecialchars($transaction['notes'])) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- KANAN: INFO TRANSAKSI -->
    <div style="display:flex;flex-direction:column;gap:16px;">

        <div class="card">
            <div class="card-header"><div class="card-title">Info Pelanggan</div></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:12px;">
                <div>
                    <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.8px;margin-bottom:4px;">Nama</div>
                    <div style="font-weight:600;"><?= htmlspecialchars($transaction['customer_name']) ?></div>
                </div>
                <?php if ($transaction['customer_email']): ?>
                <div>
                    <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.8px;margin-bottom:4px;">Email</div>
                    <div style="font-size:13.5px;"><?= htmlspecialchars($transaction['customer_email']) ?></div>
                </div>
                <?php endif; ?>
                <div>
                    <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.8px;margin-bottom:4px;">Tanggal</div>
                    <div style="font-size:13.5px;"><?= date('d F Y, H:i', strtotime($transaction['created_at'])) ?></div>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.8px;margin-bottom:4px;">Status</div>
                    <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><div class="card-title">Ubah Status</div></div>
            <div class="card-body">
                <form method="POST" action="index.php?page=transactions&action=updateStatus&id=<?= $transaction['id'] ?>">
                    <div class="form-group">
                        <label>Status Transaksi</label>
                        <select name="status">
                            <?php foreach ($statusMap as $key => $map): ?>
                                <option value="<?= $key ?>" <?= $transaction['status'] === $key ? 'selected' : '' ?>>
                                    <?= $map['label'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                        Perbarui Status
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
