<?php // app/views/suppliers/edit.php ?>

<div class="breadcrumb">
    <a href="index.php?page=suppliers">Supplier</a>
    <span>/</span>
    <span>Edit</span>
</div>

<div class="page-header">
    <div><h1>Edit Supplier</h1></div>
    <a href="index.php?page=suppliers" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width:620px;">
    <div class="card-header"><div class="card-title">Ubah Data Supplier</div></div>
    <div class="card-body">
        <form method="POST" action="index.php?page=suppliers&action=edit&id=<?= $supplier['id'] ?>">
            <div class="form-group">
                <label>Nama Supplier <span style="color:var(--red)">*</span></label>
                <input type="text" name="name" value="<?= htmlspecialchars($supplier['name']) ?>" required>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($supplier['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Telepon</label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($supplier['phone'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="address"><?= htmlspecialchars($supplier['address'] ?? '') ?></textarea>
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php?page=suppliers" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
