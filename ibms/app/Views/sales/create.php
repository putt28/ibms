<?php
/**
 * @var array $customers
 * @var array $products
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi Penjualan | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background:#f4f6fa; font-family:Arial,sans-serif; }
        .main-content { padding:30px; }
        .form-card {
            background:white;
            max-width:1100px;
            margin:auto;
            padding:28px;
            border-radius:14px;
            box-shadow:0 3px 15px rgba(0,0,0,.04);
        }
        .form-label { font-weight:600; font-size:14px; }
        .form-control,.form-select { padding:10px; }
        .total-box {
            background:#eff6ff;
            border-radius:12px;
            padding:20px;
        }
        .grand-total {
            color:#1d4ed8;
            font-size:29px;
            font-weight:bold;
        }
    </style>
</head>

<body>
<div class="main-content">

<div class="form-card">

    <div class="d-flex justify-content-between mb-4">
        <div>
            <h3 class="fw-bold">Transaksi Penjualan</h3>
            <p class="text-secondary">
                Masukkan informasi pelanggan dan produk.
            </p>
        </div>

        <a href="<?= site_url('sales') ?>"
           class="btn btn-outline-secondary align-self-start">
            Kembali
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <div><?= esc($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($customers) || empty($products)): ?>

        <div class="alert alert-warning">
            Pastikan sudah tersedia pelanggan aktif dan produk dengan stok.
        </div>

    <?php else: ?>

    <form action="<?= site_url('sales/store') ?>"
          method="POST" id="salesForm">

        <?= csrf_field() ?>

        <div class="mb-4">
            <label class="form-label">Pilih Pelanggan *</label>

            <select name="customer_id" class="form-select" required>
                <option value="">Pilih pelanggan</option>

                <?php foreach ($customers as $customer): ?>
                    <option value="<?= $customer['id'] ?>"
                        <?= old('customer_id') == $customer['id'] ? 'selected' : '' ?>>
                        <?= esc($customer['customer_code']) ?>
                        - <?= esc($customer['customer_name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold">Produk Penjualan</h5>

            <button type="button" class="btn btn-outline-primary btn-sm"
                    id="addProduct">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">

                <thead class="table-light">
                    <tr>
                        <th style="min-width:280px">Produk</th>
                        <th>Stok</th>
                        <th>Harga Jual</th>
                        <th style="width:120px">Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="productRows"></tbody>

            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-5">

                <div class="total-box">

                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal</span>
                        <strong id="subtotalDisplay">Rp0</strong>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Diskon (Rp)</label>

                        <input type="number"
                               name="discount"
                               id="discount"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="<?= esc(old('discount') ?? 0) ?>">
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total Penjualan</strong>
                        <span class="grand-total" id="grandTotal">
                            Rp0
                        </span>
                    </div>

                </div>

            </div>
        </div>

        <div class="mt-4">
            <label class="form-label">Catatan</label>

            <textarea name="notes"
                      class="form-control"
                      rows="3"><?= esc(old('notes') ?? '') ?></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">

            <a href="<?= site_url('sales') ?>"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i>
                Simpan Transaksi
            </button>

        </div>

    </form>

    <?php endif; ?>

</div>
</div>

<script>
const products = <?= json_encode(array_map(static function($p) {
    return [
        'id' => (int)$p['id'],
        'code' => $p['product_code'],
        'name' => $p['product_name'],
        'stock' => (float)$p['current_stock'],
        'price' => (float)$p['selling_price']
    ];
}, $products), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

const rows = document.getElementById('productRows');
const addButton = document.getElementById('addProduct');

function rupiah(value) {
    return 'Rp' + new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 2
    }).format(value);
}

function addRow() {
    const tr = document.createElement('tr');

    const options = products.map(p => `
        <option value="${p.id}"
            data-stock="${p.stock}"
            data-price="${p.price}">
            ${p.code} - ${p.name}
        </option>
    `).join('');

    tr.innerHTML = `
        <td>
            <select name="product_id[]" class="form-select product-select" required>
                <option value="">Pilih produk</option>
                ${options}
            </select>
        </td>

        <td class="stock-display">-</td>

        <td class="price-display">-</td>

        <td>
            <input type="number"
                name="quantity[]"
                class="form-control quantity-input"
                min="0.001"
                step="0.001"
                value="1"
                required>
        </td>

        <td class="line-total">Rp0</td>

        <td>
            <button type="button" class="btn btn-sm btn-danger remove-row">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;

    rows.appendChild(tr);
    calculate();
}

function calculate() {
    let subtotal = 0;

    rows.querySelectorAll('tr').forEach(row => {
        const select = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.quantity-input');
        const option = select.selectedOptions[0];

        const stockDisplay = row.querySelector('.stock-display');
        const priceDisplay = row.querySelector('.price-display');

        if (!select.value) {
            stockDisplay.textContent = '-';
            priceDisplay.textContent = '-';
            row.querySelector('.line-total').textContent = 'Rp0';
            return;
        }

        const stock = Number(option.dataset.stock);
        const price = Number(option.dataset.price);
        const quantity = Number(quantityInput.value) || 0;

        stockDisplay.textContent = new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 3
        }).format(stock);

        priceDisplay.textContent = rupiah(price);

        const lineTotal = quantity * price;
        subtotal += lineTotal;

        row.querySelector('.line-total').textContent = rupiah(lineTotal);
    });

    const discount = Number(document.getElementById('discount').value) || 0;

    document.getElementById('subtotalDisplay').textContent = rupiah(subtotal);

    document.getElementById('grandTotal').textContent =
        rupiah(Math.max(0, subtotal - discount));
}

addButton?.addEventListener('click', addRow);

rows?.addEventListener('change', calculate);
rows?.addEventListener('input', calculate);

rows?.addEventListener('click', function(e) {
    const button = e.target.closest('.remove-row');

    if (button) {
        button.closest('tr').remove();
        calculate();
    }
});

document.getElementById('discount')?.addEventListener('input', calculate);

document.getElementById('salesForm')?.addEventListener('submit', function(e) {
    const selected = [...rows.querySelectorAll('.product-select')];

    if (selected.length === 0 || selected.some(s => !s.value)) {
        e.preventDefault();
        alert('Pilih minimal satu produk.');
        return;
    }

    const quantities = [...rows.querySelectorAll('.quantity-input')];

    for (const input of quantities) {
        const row = input.closest('tr');
        const select = row.querySelector('.product-select');
        const stock = Number(select.selectedOptions[0].dataset.stock);

        if (Number(input.value) <= 0 || Number(input.value) > stock) {
            e.preventDefault();
            alert('Jumlah barang tidak valid atau melebihi stok.');
            return;
        }
    }
});

addRow();
</script>

</body>
</html>
