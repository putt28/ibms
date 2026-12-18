<?php
/**
 * @var array $suppliers
 * @var array $products
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Purchase Order | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
        }

        .main-card {
            border: none;
            border-radius: 12px;
        }

        .product-name {
            min-width: 220px;
        }

        .table td {
            vertical-align: middle;
        }
    </style>
</head>

<body>

<div class="container-fluid px-4 py-5">

    <div class="card main-card shadow-sm p-4">

        <h2 class="fw-bold">Buat Purchase Order</h2>

        <p class="text-secondary">
            Masukkan informasi pemesanan barang dari supplier.
        </p>

        <!-- PESAN ERROR -->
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


        <form action="<?= site_url('purchasing/store') ?>" method="POST">

            <?= csrf_field() ?>

            <!-- INFORMASI SUPPLIER -->

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Supplier *
                    </label>

                    <select name="supplier_id"
                            class="form-select"
                            required>

                        <option value="">Pilih Supplier</option>

                        <?php foreach ($suppliers as $supplier): ?>

                            <option value="<?= $supplier['id'] ?>"
                                <?= old('supplier_id') == $supplier['id'] ? 'selected' : '' ?>>

                                <?= esc($supplier['supplier_code']) ?>
                                -
                                <?= esc($supplier['supplier_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="col-md-3">

                    <label class="form-label fw-semibold">
                        Tanggal Pesanan *
                    </label>

                    <input type="date"
                           name="order_date"
                           class="form-control"
                           value="<?= esc(old('order_date') ?? date('Y-m-d')) ?>"
                           required>

                </div>


                <div class="col-md-3">

                    <label class="form-label fw-semibold">
                        Estimasi Kedatangan
                    </label>

                    <input type="date"
                           name="expected_date"
                           class="form-control"
                           value="<?= esc(old('expected_date') ?? '') ?>">

                </div>

            </div>

            <hr class="my-4">


            <!-- DAFTAR PRODUK INVENTORY -->

            <div class="row g-3 mb-4">

                <div class="col-md-5">

                    <div class="border rounded p-3 bg-light">

                        <h5 class="fw-bold">
                            Daftar Produk Inventory
                        </h5>

                        <p class="text-secondary small">
                            Gunakan kode atau nama produk berikut untuk input pembelian.
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            
                        <?php foreach ($products as $product): ?>

                            <button type="button"
                                class="btn btn-light border btn-sm"
                                onclick="selectProduct(this)"
                                data-id="<?= $product['id'] ?>"
                                data-code="<?= esc($product['product_code']) ?>"
                                data-name="<?= esc($product['product_name']) ?>">

                                <?= esc($product['product_code']) ?>
                                - <?= esc($product['product_name']) ?>

                             </button>

                        <?php endforeach; ?>

                            <?php if (empty($products)): ?>

                                <span class="text-danger">
                                    Belum ada produk Inventory.
                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>


            <!-- DETAIL BARANG -->

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0">
                    Detail Barang
                </h5>

                <button type="button"
                        class="btn btn-outline-primary"
                        onclick="addRow()">

                    + Tambah Barang

                </button>

            </div>


            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-light">

                        <tr>
                            <th style="min-width:250px">Produk</th>
                            <th style="min-width:130px">Jumlah</th>
                            <th style="min-width:170px">Harga Beli</th>
                            <th style="min-width:170px">Subtotal</th>
                            <th style="min-width:100px">Aksi</th>
                        </tr>

                    </thead>


                    <tbody id="productRows">

                        <tr class="product-row">

                            <td>

                                <input type="text"
                                       class="form-control product-name"
                                       placeholder="Ketik kode atau nama produk"
                                       autocomplete="off"
                                       required
                                       oninput="matchProduct(this)">

                                <input type="hidden"
                                       name="product_id[]"
                                       class="product-id">

                                <small class="product-feedback text-secondary">
                                    Ketik kode atau nama produk.
                                </small>

                            </td>


                            <td>

                                <input type="number"
                                       name="quantity[]"
                                       class="form-control quantity"
                                       value="1"
                                       min="0.001"
                                       step="0.001"
                                       required
                                       oninput="calculateTotal()">

                            </td>


                            <td>

                                <input type="number"
                                       name="unit_price[]"
                                       class="form-control price"
                                       value="0"
                                       min="0"
                                       step="0.01"
                                       required
                                       oninput="calculateTotal()">

                            </td>


                            <td>

                                <input type="text"
                                       class="form-control subtotal"
                                       value="Rp 0,00"
                                       readonly>

                            </td>


                            <td>

                                <button type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="removeRow(this)">

                                    Hapus

                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>


            <!-- TOTAL PEMBELIAN -->

            <div class="row justify-content-end">

                <div class="col-md-4">

                    <label class="form-label fw-bold">
                        Total Pembelian
                    </label>

                    <input type="text"
                           id="grandTotal"
                           class="form-control fw-bold"
                           value="Rp 0,00"
                           readonly>

                </div>

            </div>


            <!-- CATATAN -->

            <div class="mt-4">

                <label class="form-label fw-semibold">
                    Catatan
                </label>

                <textarea name="notes"
                          class="form-control"
                          rows="3"><?= esc(old('notes') ?? '') ?></textarea>

            </div>


            <hr class="my-4">


            <!-- TOMBOL -->

            <div class="d-flex justify-content-end gap-2">

                <a href="<?= site_url('purchasing') ?>"
                   class="btn btn-light border">

                    Batal

                </a>

                <button type="submit"
                        class="btn btn-primary">

                    Simpan Purchase Order

                </button>

            </div>

        </form>

    </div>

</div>


<!-- JAVASCRIPT -->

<script>

// DATA PRODUK DARI DATABASE

const products = <?= json_encode(
    array_map(static fn($p) => [
        'id' => (int) $p['id'],
        'code' => (string) $p['product_code'],
        'name' => (string) $p['product_name']
    ], $products),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;


// MENCARI PRODUK

function matchProduct(input) {

    const row = input.closest('.product-row');

    const hiddenId = row.querySelector('.product-id');

    const feedback = row.querySelector('.product-feedback');

    const keyword = input.value.trim().toLowerCase();

    hiddenId.value = '';

    if (!keyword) {

        feedback.textContent = 'Ketik kode atau nama produk.';

        feedback.className = 'product-feedback text-secondary small';

        return;
    }

    const found = products.find(product =>

        product.code.toLowerCase() === keyword ||
        product.name.toLowerCase() === keyword

    );

    if (found) {

        hiddenId.value = found.id;

        feedback.textContent = '✓ Produk ditemukan: ' + found.name;

        feedback.className = 'product-feedback text-success small';

    } else {

        feedback.textContent = 'Produk tidak ditemukan. Periksa nama atau kode.';

        feedback.className = 'product-feedback text-danger small';

    }

}


function selectProduct(button) {

    const id = button.getAttribute('data-id');
    const code = button.getAttribute('data-code');
    const name = button.getAttribute('data-name');

    const tbody = document.getElementById('productRows');

    let rows = tbody.querySelectorAll('.product-row');

    let target = null;

    // Cari baris yang belum memiliki produk
    for (const row of rows) {
        const hidden = row.querySelector('.product-id');

        if (!hidden.value) {
            target = row;
            break;
        }
    }

    // Jika semua baris sudah terisi, buat baris baru
    if (!target) {
        addRow();

        rows = tbody.querySelectorAll('.product-row');
        target = rows[rows.length - 1];
    }

    // Masukkan ID produk secara langsung
    target.querySelector('.product-id').value = id;

    target.querySelector('.product-name').value =
        code + ' - ' + name;

    const feedback = target.querySelector('.product-feedback');

    feedback.textContent = '✓ Produk berhasil dipilih: ' + name;
    feedback.className = 'product-feedback text-success small';

    calculateTotal();

    console.log('Produk dipilih:', id, code, name);
}

// MENGHITUNG TOTAL

function calculateTotal() {

    let grandTotal = 0;

    document.querySelectorAll('.product-row').forEach(row => {

        const quantity = parseFloat(
            row.querySelector('.quantity').value
        ) || 0;

        const price = parseFloat(
            row.querySelector('.price').value
        ) || 0;

        const subtotal = quantity * price;

        row.querySelector('.subtotal').value =

            'Rp ' + subtotal.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

        grandTotal += subtotal;

    });


    document.getElementById('grandTotal').value =

        'Rp ' + grandTotal.toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

}


// TAMBAH BARANG

function addRow() {

    const tbody = document.getElementById('productRows');

    const firstRow = tbody.querySelector('.product-row');

    const newRow = firstRow.cloneNode(true);

    newRow.querySelector('.product-name').value = '';

    newRow.querySelector('.product-id').value = '';

    newRow.querySelector('.product-feedback').textContent =
        'Ketik kode atau nama produk.';

    newRow.querySelector('.product-feedback').className =
        'product-feedback text-secondary small';

    newRow.querySelector('.quantity').value = 1;

    newRow.querySelector('.price').value = 0;

    newRow.querySelector('.subtotal').value = 'Rp 0,00';

    tbody.appendChild(newRow);

    calculateTotal();

}


// HAPUS BARANG

function removeRow(button) {

    const rows = document.querySelectorAll('.product-row');

    if (rows.length <= 1) {

        alert('Minimal harus ada satu produk.');

        return;
    }

    button.closest('.product-row').remove();

    calculateTotal();

}

// VALIDASI SEBELUM SIMPAN

document.querySelector('form').addEventListener('submit', function(event) {

    const rows = document.querySelectorAll('.product-row');

    for (const row of rows) {

        const productId = row.querySelector('.product-id').value;

        const quantity = parseFloat(row.querySelector('.quantity').value);

        const price = parseFloat(row.querySelector('.price').value);

        if (!productId) {

            event.preventDefault();

            alert('Masukkan produk yang sudah terdaftar di Inventory.');

            row.querySelector('.product-name').focus();

            return;
        }

        if (!Number.isFinite(quantity) || quantity <= 0 ||
            !Number.isFinite(price) || price < 0) {

            event.preventDefault();

            alert('Periksa kembali jumlah dan harga barang.');

            return;
        }

    }

    
});

calculateTotal();

</script>

</body>
</html>
