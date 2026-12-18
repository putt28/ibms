<?php
/**
 * @var array $categories
 * @var array $units
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tambah Produk | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .main-content {
            padding: 35px;
        }

        .form-card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control, .form-select {
            padding: 11px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="main-content">

    <div class="form-card">

        <div class="mb-4">
            <h3 class="fw-bold">Tambah Produk</h3>
            <p class="text-secondary">
                Masukkan informasi produk baru perusahaan.
            </p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('inventory/products/store') ?>" method="POST">

            <?= csrf_field() ?>

            <div class="row g-3">

                <div class="col-md-12">
                    <label class="form-label">Nama Produk *</label>

                    <input type="text"
                           name="product_name"
                           class="form-control"
                           placeholder="Contoh: Laptop Lenovo ThinkPad"
                           value="<?= esc(old('product_name') ?? '') ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kategori *</label>

                    <select name="category_id" class="form-select" required>
                        <option value="">Pilih kategori</option>

                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"
                                <?= old('category_id') == $category['id'] ? 'selected' : '' ?>>

                                <?= esc($category['category_name']) ?>

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Satuan *</label>

                    <select name="unit_id" class="form-select" required>
                        <option value="">Pilih satuan</option>

                        <?php foreach ($units as $unit): ?>
                            <option value="<?= $unit['id'] ?>"
                                <?= old('unit_id') == $unit['id'] ? 'selected' : '' ?>>

                                <?= esc($unit['unit_name']) ?>
                                (<?= esc($unit['unit_symbol']) ?>)

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Harga Beli Awal (Rp) *</label>

                    <input type="number"
                           name="purchase_price"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="<?= esc(old('purchase_price') ?? '0') ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Harga Jual (Rp) *</label>

                    <input type="text"
                        name="selling_price"
                        id="selling_price"
                        inputmode="numeric"
                        value="<?= esc(old('selling_price') ?? '0') ?>"
                        required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Stok Awal *</label>

                    <input type="number"
                           name="initial_stock"
                           class="form-control"
                           min="0"
                           step="0.001"
                           value="<?= esc(old('initial_stock') ?? '0') ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Minimum Stok *</label>

                    <input type="number"
                           name="minimum_stock"
                           class="form-control"
                           min="0"
                           step="1"
                           value="<?= esc((int) (old('minimum_stock') ?? 0)) ?>"
                           required>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Deskripsi Produk</label>

                    <textarea name="description"
                              class="form-control"
                              rows="3"
                              placeholder="Keterangan produk..."><?= esc(old('description') ?? '') ?></textarea>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">

                <a href="<?= site_url('inventory') ?>"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save"></i>
                    Simpan Produk
                </button>

            </div>

        </form>

    </div>

</div>

</body>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const harga = document.getElementById('selling_price');

        if (!harga) return;

        function formatHarga(value) {
            const angka = value.replace(/\D/g, '');

            if (angka === '') return '';

            return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        harga.value = formatHarga(harga.value);

        harga.addEventListener('input', function () {
            this.value = formatHarga(this.value);
        });
    });
    </script>

</html>
