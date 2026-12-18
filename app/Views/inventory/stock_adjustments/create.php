<?php
/**
 * @var string $title
 * @var array $products
 */

$title = $title ?? 'Penyesuaian Stok';
$products = $products ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title) ?> | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .main-content {
            padding: 35px;
        }

        .form-card {
            background: white;
            max-width: 900px;
            margin: auto;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control,
        .form-select {
            padding: 11px;
            border-radius: 8px;
        }

        .stock-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 22px;
        }

        .difference-value {
            font-size: 28px;
            font-weight: bold;
        }

        .info-card {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            padding: 15px;
        }

        @media(max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="main-content">

    <div class="form-card">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-start mb-4">

            <div>
                <h3 class="fw-bold mb-2">
                    Penyesuaian Stok
                </h3>

                <p class="text-secondary mb-0">
                    Sesuaikan stok sistem dengan hasil penghitungan fisik gudang.
                </p>
            </div>

            <a href="<?= site_url('inventory/stock-adjustments') ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

        <!-- FLASH MESSAGE -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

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

        <?php if (empty($products)): ?>

            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i>
                Belum ada produk aktif. Tambahkan produk terlebih dahulu.
            </div>

            <a href="<?= site_url('inventory/products/create') ?>"
               class="btn btn-primary">
                <i class="bi bi-plus-lg"></i>
                Tambah Produk
            </a>

        <?php else: ?>

        <!-- FORM -->
        <form action="<?= site_url('inventory/stock-adjustments/store') ?>"
              method="POST"
              id="adjustmentForm">

            <?= csrf_field() ?>

            <!-- PILIH PRODUK -->
            <div class="mb-4">

                <label class="form-label">
                    Pilih Produk <span class="text-danger">*</span>
                </label>

                <select name="product_id"
                        id="product_id"
                        class="form-select"
                        required>

                    <option value="">-- Pilih Produk --</option>

                    <?php foreach ($products as $product): ?>

                        <option
                            value="<?= (int) $product['id'] ?>"
                            data-stock="<?= esc($product['current_stock']) ?>"
                            data-unit="<?= esc($product['unit_symbol']) ?>"
                            <?= old('product_id') == $product['id'] ? 'selected' : '' ?>>

                            <?= esc($product['product_code']) ?>
                            - <?= esc($product['product_name']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- INFORMASI STOK -->
            <div class="stock-box mb-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-box-seam text-primary"></i>
                    Informasi Persediaan
                </h5>

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label text-secondary">
                            Stok Sistem Saat Ini
                        </label>

                        <div class="form-control bg-white fw-bold"
                             id="systemStock">

                            Pilih produk terlebih dahulu

                        </div>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">
                            Stok Fisik Aktual
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="physical_stock"
                               id="physical_stock"
                               class="form-control"
                               min="0"
                               step="0.001"
                               value="<?= esc(old('physical_stock') ?? '') ?>"
                               placeholder="Masukkan stok fisik"
                               required>

                        <small class="text-secondary">
                            Masukkan jumlah stok hasil penghitungan fisik.
                        </small>

                    </div>

                    <div class="col-12">

                        <hr>

                        <label class="form-label text-secondary">
                            Selisih Stok
                        </label>

                        <div id="difference"
                             class="difference-value text-secondary">
                            -
                        </div>

                        <small id="differenceInfo" class="text-secondary">
                            Selisih akan dihitung otomatis.
                        </small>

                    </div>

                </div>

            </div>

            <!-- ALASAN -->
            <div class="mb-4">

                <label class="form-label">
                    Alasan Penyesuaian
                    <span class="text-danger">*</span>
                </label>

                <textarea name="notes"
                          id="notes"
                          class="form-control"
                          rows="4"
                          maxlength="500"
                          placeholder="Jelaskan alasan penyesuaian stok..."
                          required><?= esc(old('notes') ?? '') ?></textarea>

            </div>

            <!-- INFORMASI -->
            <div class="info-card mb-4">

                <div class="d-flex gap-2">

                    <i class="bi bi-info-circle text-primary fs-5"></i>

                    <div>
                        <strong>Informasi Penyesuaian</strong>

                        <p class="small text-secondary mb-0 mt-1">
                            Sistem akan memperbarui jumlah stok berdasarkan
                            stok fisik aktual dan mencatat pergerakannya
                            ke dalam riwayat persediaan.
                            Harga pokok rata-rata (Average Cost)
                            tetap dipertahankan.
                        </p>
                    </div>

                </div>

            </div>

            <!-- BUTTON -->
            <div class="d-flex justify-content-end gap-2">

                <a href="<?= site_url('inventory/stock-adjustments') ?>"
                   class="btn btn-light border px-4">
                    Batal
                </a>

                <button type="submit"
                        id="submitButton"
                        class="btn btn-primary px-4"
                        disabled>

                    <i class="bi bi-check-circle"></i>
                    Simpan Penyesuaian

                </button>

            </div>

        </form>

        <?php endif; ?>

    </div>

</div>

<script>
const productSelect = document.getElementById('product_id');
const physicalInput = document.getElementById('physical_stock');
const systemDisplay = document.getElementById('systemStock');
const differenceDisplay = document.getElementById('difference');
const differenceInfo = document.getElementById('differenceInfo');
const submitButton = document.getElementById('submitButton');

if (productSelect && physicalInput) {

    let systemStock = null;
    let unitSymbol = '';

    function formatNumber(value) {
        return new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 3
        }).format(value);
    }

    function updateProduct() {

        const option =
            productSelect.options[productSelect.selectedIndex];

        if (!option || !option.value) {

            systemStock = null;
            unitSymbol = '';

            systemDisplay.textContent =
                'Pilih produk terlebih dahulu';

            updateDifference();

            return;
        }

        systemStock = Number(option.dataset.stock);
        unitSymbol = option.dataset.unit || '';

        systemDisplay.textContent =
            formatNumber(systemStock) + ' ' + unitSymbol;

        updateDifference();
    }

    function updateDifference() {

        const physicalValue = physicalInput.value;

        if (
            systemStock === null ||
            physicalValue === '' ||
            !Number.isFinite(Number(physicalValue)) ||
            Number(physicalValue) < 0
        ) {

            differenceDisplay.textContent = '-';

            differenceDisplay.className =
                'difference-value text-secondary';

            differenceInfo.textContent =
                'Selisih akan dihitung otomatis.';

            submitButton.disabled = true;

            return;
        }

        const physical = Number(physicalValue);
        const difference = physical - systemStock;

        differenceDisplay.textContent =
            (difference > 0 ? '+' : '') +
            formatNumber(difference) + ' ' + unitSymbol;

        if (difference > 0) {

            differenceDisplay.className =
                'difference-value text-success';

            differenceInfo.textContent =
                'Stok akan bertambah sebanyak ' +
                formatNumber(difference) + ' ' + unitSymbol;

        } else if (difference < 0) {

            differenceDisplay.className =
                'difference-value text-danger';

            differenceInfo.textContent =
                'Stok akan berkurang sebanyak ' +
                formatNumber(Math.abs(difference)) + ' ' + unitSymbol;

        } else {

            differenceDisplay.className =
                'difference-value text-secondary';

            differenceInfo.textContent =
                'Stok tidak mengalami perubahan.';

        }

        submitButton.disabled = difference === 0;
    }

    productSelect.addEventListener('change', updateProduct);

    physicalInput.addEventListener('input', updateDifference);

    document.getElementById('adjustmentForm')
        .addEventListener('submit', function(e) {

            if (!this.reportValidity()) {
                e.preventDefault();
                return;
            }

            const confirmed = confirm(
                'Apakah kamu yakin ingin menyimpan penyesuaian stok ini?'
            );

            if (!confirmed) {
                e.preventDefault();
            }

        });

    updateProduct();
}
</script>

</body>
</html>
