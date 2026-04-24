<?php // app/views/transactions/create.php ?>

<div class="breadcrumb">
    <a href="index.php?page=transactions">Transaksi</a>
    <span>/</span>
    <span>Buat Baru</span>
</div>

<div class="page-header">
    <div><h1>Buat Transaksi Baru</h1></div>
    <a href="index.php?page=transactions" class="btn btn-ghost">← Kembali</a>
</div>

<form method="POST" action="index.php?page=transactions&action=create" id="trxForm">
<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;">

    <!-- KIRI: INFO PELANGGAN + PILIH PRODUK -->
    <div style="display:flex;flex-direction:column;gap:20px;">

        <div class="card">
            <div class="card-header"><div class="card-title">Data Pelanggan</div></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Nama Pelanggan <span style="color:var(--red)">*</span></label>
                        <input type="text" name="customer_name" placeholder="Nama lengkap" required>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Email Pelanggan</label>
                        <input type="email" name="customer_email" placeholder="email@contoh.com">
                    </div>
                </div>
                <div class="form-group" style="margin-top:16px;margin-bottom:0;">
                    <label>Catatan</label>
                    <textarea name="notes" placeholder="Catatan transaksi (opsional)" style="min-height:70px;"></textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><div class="card-title">Pilih Produk</div></div>
            <div class="card-body">
                <div style="display:flex;gap:10px;margin-bottom:16px;">
                    <select id="productSelect" style="flex:1;">
                        <option value="">-- Pilih produk untuk ditambahkan --</option>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['id'] ?>"
                                    data-name="<?= htmlspecialchars($p['name']) ?>"
                                    data-price="<?= $p['price'] ?>"
                                    data-stock="<?= $p['stock'] ?>">
                                <?= htmlspecialchars($p['name']) ?> — Rp <?= number_format($p['price'],0,',','.') ?> (Stok: <?= $p['stock'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" class="btn btn-primary" onclick="addProduct()">+ Tambah</button>
                </div>

                <div id="cartTable" style="display:none;">
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga Satuan</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cartBody"></tbody>
                        </table>
                    </div>
                </div>

                <div id="emptyCart" style="text-align:center;padding:30px;color:var(--muted);font-size:14px;">
                    🛒 Belum ada produk ditambahkan
                </div>
            </div>
        </div>
    </div>

    <!-- KANAN: RINGKASAN ORDER -->
    <div class="card" style="position:sticky;top:80px;">
        <div class="card-header"><div class="card-title">Ringkasan Order</div></div>
        <div class="card-body">
            <div id="orderSummary" style="margin-bottom:20px;min-height:80px;">
                <p style="color:var(--muted);font-size:13.5px;">Belum ada produk dipilih.</p>
            </div>
            <div style="border-top:1px solid var(--border);padding-top:16px;margin-bottom:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:14px;color:var(--muted);">Total</span>
                    <span id="grandTotal" style="font-family:'Space Grotesk',sans-serif;font-size:22px;font-weight:700;color:#34d399;">Rp 0</span>
                </div>
            </div>
            <button type="submit" class="btn btn-success" style="width:100%;justify-content:center;" id="submitBtn" disabled>
                Proses Transaksi
            </button>
        </div>
    </div>

</div>
</form>

<script>
const cart = {};

function fmt(n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID');
}

function addProduct() {
    const sel = document.getElementById('productSelect');
    const opt = sel.options[sel.selectedIndex];
    if (!opt.value) return alert('Pilih produk terlebih dahulu.');

    const id    = opt.value;
    const name  = opt.dataset.name;
    const price = parseFloat(opt.dataset.price);
    const stock = parseInt(opt.dataset.stock);

    if (stock === 0) return alert('Stok produk ini habis!');

    if (cart[id]) {
        if (cart[id].qty >= stock) return alert('Stok tidak mencukupi!');
        cart[id].qty++;
    } else {
        cart[id] = { id, name, price, stock, qty: 1 };
    }
    renderCart();
    sel.value = '';
}

function removeItem(id) {
    delete cart[id];
    renderCart();
}

function changeQty(id, delta) {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) { delete cart[id]; }
    else if (cart[id].qty > cart[id].stock) { cart[id].qty = cart[id].stock; }
    renderCart();
}

function renderCart() {
    const body = document.getElementById('cartBody');
    const summary = document.getElementById('orderSummary');
    const cartTable = document.getElementById('cartTable');
    const emptyCart = document.getElementById('emptyCart');
    const submitBtn = document.getElementById('submitBtn');

    body.innerHTML = '';
    summary.innerHTML = '';

    // Remove hidden inputs
    document.querySelectorAll('.cart-input').forEach(e => e.remove());

    const ids = Object.keys(cart);
    let total = 0;

    if (ids.length === 0) {
        cartTable.style.display = 'none';
        emptyCart.style.display = 'block';
        submitBtn.disabled = true;
        document.getElementById('grandTotal').textContent = 'Rp 0';
        summary.innerHTML = '<p style="color:var(--muted);font-size:13.5px;">Belum ada produk dipilih.</p>';
        return;
    }

    cartTable.style.display = 'block';
    emptyCart.style.display = 'none';
    submitBtn.disabled = false;

    ids.forEach((id, idx) => {
        const item = cart[id];
        const sub  = item.qty * item.price;
        total += sub;

        // Table row
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td style="font-weight:500;font-size:13px;">${item.name}</td>
            <td style="font-size:13px;">${fmt(item.price)}</td>
            <td>
                <div style="display:flex;align-items:center;gap:6px;">
                    <button type="button" onclick="changeQty('${id}',-1)" style="background:var(--border);border:none;color:var(--text);width:26px;height:26px;border-radius:6px;cursor:pointer;font-size:15px;">−</button>
                    <span style="font-weight:700;min-width:24px;text-align:center;">${item.qty}</span>
                    <button type="button" onclick="changeQty('${id}',1)" style="background:var(--border);border:none;color:var(--text);width:26px;height:26px;border-radius:6px;cursor:pointer;font-size:15px;">+</button>
                </div>
            </td>
            <td style="font-weight:600;color:#60a5fa;">${fmt(sub)}</td>
            <td><button type="button" onclick="removeItem('${id}')" style="background:none;border:none;color:var(--red);cursor:pointer;font-size:16px;">×</button></td>
        `;
        body.appendChild(tr);

        // Summary line
        const div = document.createElement('div');
        div.style = 'display:flex;justify-content:space-between;font-size:13px;padding:5px 0;border-bottom:1px solid var(--border);';
        div.innerHTML = `<span style="color:var(--muted);">${item.name} × ${item.qty}</span><span>${fmt(sub)}</span>`;
        summary.appendChild(div);

        // Hidden inputs for POST
        const form = document.getElementById('trxForm');
        ['product_id','quantity','unit_price'].forEach(field => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.className = 'cart-input';
            inp.name = field + '[]';
            inp.value = field === 'product_id' ? item.id : (field === 'quantity' ? item.qty : item.price);
            form.appendChild(inp);
        });
    });

    document.getElementById('grandTotal').textContent = fmt(total);
}
</script>
