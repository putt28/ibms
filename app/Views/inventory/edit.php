<?php
/**
 * @var array $product
 * @var array $categories
 * @var array $units
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Produk | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6fa">

<div class="container py-5">

    <div class="card border-0 shadow-sm p-4 mx-auto"
         style="max-width:850px;border-radius:14px">

        <h3 class="fw-bold">Edit Produk</h3>

        <p class="text-secondary">
            Perbarui informasi produk.
        </p>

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

        <form action="<?= site_url('inventory/products/update/'.$product['id']) ?>"
              method="POST">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Produk</label>

                <input type="text"
                       class="form-control"
                       value="<?= esc($product['product_code']) ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>

                <input type="text"
                       name="product_name"
                       class="form-control"
                       value="<?= esc(old('product_name') ?? $product['product_name']) ?>"
                       required>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kategori</label>

                    <select name="category_id" class="form-select" required>

                        <?php foreach ($categories as $category): ?>

                            <option value="<?= $category['id'] ?>"
                                <?= (old('category_id') ?? $product['category_id']) == $category['id'] ? 'selected' : '' ?>>

                                <?= esc($category['category_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Satuan</label>

                    <select name="unit_id" class="form-select" required>

                        <?php foreach ($units as $unit): ?>

                            <option value="<?= $unit['id'] ?>"
                                <?= (old('unit_id') ?? $product['unit_id']) == $unit['id'] ? 'selected' : '' ?>>

                                <?= esc($unit['unit_name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

            </div>

            <div class="mb-3">
                <label for="selling_price" class="form-label fw-semibold">
                    Harga Jual (Rp)
                </label>

                <input type="text"
                    name="selling_price"
                    id="selling_price"
                    class="form-control"
                    inputmode="numeric"
                    value="<?= esc(
                        old('selling_price')
                        ?? number_format(
                            (float) $product['selling_price'],
                            0,
                            ',',
                            '.'
                        )
                    ) ?>"
                    placeholder="Contoh: 115.000"
                    required>
            </div>

            <div class="mb-3">
                <label for="minimum_stock" class="form-label fw-semibold">
                    Minimum Stok
                </label>

                <input type="number"
                    name="minimum_stock"
                    id="minimum_stock"
                    class="form-control"
                    min="0"
                    step="1"
                    value="<?= esc(
                        (int) (old('minimum_stock')
                        ?? $product['minimum_stock'])
                    ) ?>"
                    placeholder="Contoh: 5"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>

                <textarea name="description"
                          class="form-control"
                          rows="3"><?= esc(old('description') ?? $product['description']) ?></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">

                <a href="<?= site_url('inventory') ?>"
                   class="btn btn-light border">
                    Batal
                </a>

                <button class="btn btn-primary" type="submit">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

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

    </body>
    </html>
    
</body>

</html>
