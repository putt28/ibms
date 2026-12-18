<?php

/** @var array $sale */
/** @var array $items */
/** @var array $payments */

$sale = $sale ?? [];
$items = $items ?? [];
$payments = $payments ?? [];

$isCancelled = ($sale['status'] ?? '') === 'cancelled';
$isCompleted = ($sale['status'] ?? '') === 'completed';
$isPaid = ($sale['payment_status'] ?? '') === 'paid';

$remaining = max(
    0,
    round(
        (float) ($sale['grand_total'] ?? 0)
        - (float) ($sale['paid_amount'] ?? 0),
        2
    )
);

$hasPayments = !empty($payments);

$canCancel = (
    session()->get('role_name') === 'Owner'
    && $isCompleted
    && ($sale['payment_status'] ?? '') === 'unpaid'
    && (float) ($sale['paid_amount'] ?? 0) <= 0
    && !$hasPayments
);

$canPay = $isCompleted && $remaining > 0;

$rupiah = static function ($value): string {
    return 'Rp' . number_format(
        (float) $value,
        2,
        ',',
        '.'
    );
};

$statusLabels = [
    'unpaid' => 'Belum Dibayar',
    'partial' => 'Dibayar Sebagian',
    'paid' => 'Lunas',
];

$paymentStatus = $sale['payment_status'] ?? 'unpaid';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Detail Penjualan | IBMS</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .main-content {
            padding: 30px;
            max-width: 1400px;
            margin: auto;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .invoice-number {
            color: #2563eb;
            font-weight: 700;
        }

        .table th {
            white-space: nowrap;
            font-size: 13px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 10px;
        }

        .summary-row strong {
            text-align: right;
        }

        @media(max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .content-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<div class="main-content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between
                align-items-start flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                Detail Penjualan
            </h3>

            <p class="invoice-number mb-2">
                Invoice <?= esc($sale['invoice_number'] ?? '-') ?>
            </p>

            <?php if ($isCancelled): ?>
                <span class="badge bg-danger fs-6">
                    <i class="bi bi-x-circle"></i>
                    Dibatalkan
                </span>
            <?php else: ?>
                <span class="badge bg-success fs-6">
                    <i class="bi bi-check-circle"></i>
                    Selesai
                </span>
            <?php endif; ?>

            <span class="badge bg-<?=
                $paymentStatus === 'paid'
                    ? 'success'
                    : ($paymentStatus === 'partial'
                        ? 'warning text-dark'
                        : 'secondary')
            ?> ms-1">
                <?= esc(
                    $statusLabels[$paymentStatus]
                    ?? $paymentStatus
                ) ?>
            </span>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="d-flex gap-2 flex-wrap">

            <a href="<?= site_url('sales') ?>"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

            <a href="<?= site_url(
                'sales/invoice/' . $sale['id']
            ) ?>"
               class="btn btn-primary">

                <i class="bi bi-printer"></i>
                Cetak Invoice
            </a>

            <?php if ($canCancel): ?>

                <form
                    method="POST"
                    action="<?= site_url(
                        'sales/cancel/' . $sale['id']
                    ) ?>"
                    onsubmit="return confirm(
                        'Yakin ingin membatalkan transaksi ini? Stok barang akan dikembalikan.'
                    );">

                    <?= csrf_field() ?>

                    <button
                        type="submit"
                        class="btn btn-outline-danger">

                        <i class="bi bi-x-circle"></i>
                        Batalkan Transaksi
                    </button>

                </form>

            <?php endif; ?>

        </div>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle"></i>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- INFORMASI PEMBATALAN -->
    <?php if ($isCancelled): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i>

            <strong>Transaksi telah dibatalkan.</strong>

            Pembayaran baru tidak dapat dilakukan.
            Pengembalian stok seharusnya sudah tercatat
            dalam riwayat Inventory saat pembatalan berhasil.
        </div>
    <?php endif; ?>

    <!-- DETAIL TRANSAKSI -->
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-4">
            <i class="bi bi-receipt"></i>
            Informasi Penjualan
        </h5>

        <div class="row g-4">

            <div class="col-md-6">
                <small class="text-secondary">
                    Nomor Invoice
                </small>

                <h5 class="fw-bold">
                    <?= esc($sale['invoice_number'] ?? '-') ?>
                </h5>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">
                    Tanggal Penjualan
                </small>

                <h5>
                    <?= esc(date(
                        'd-m-Y H:i',
                        strtotime($sale['sale_date'])
                    )) ?>
                </h5>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">
                    Pelanggan
                </small>

                <h5>
                    <?= esc($sale['customer_name'] ?? '-') ?>
                </h5>

                <small>
                    <?= esc($sale['phone'] ?? '-') ?>
                </small>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">
                    Alamat
                </small>

                <p>
                    <?= esc($sale['address'] ?? '-') ?>
                </p>
            </div>

        </div>

        <hr class="my-4">

        <!-- DETAIL PRODUK -->
        <h5 class="fw-bold mb-3">
            <i class="bi bi-box-seam"></i>
            Detail Produk
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode Produk</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Harga Jual</th>
                        <th>HPP</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($items as $i => $item): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <?= esc($item['product_code']) ?>
                            </td>

                            <td>
                                <?= esc($item['product_name']) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (float) $item['quantity'],
                                    3,
                                    ',',
                                    '.'
                                ) ?>

                                <?= esc($item['unit_symbol']) ?>
                            </td>

                            <td>
                                <?= $rupiah(
                                    $item['selling_price']
                                ) ?>
                            </td>

                            <td>
                                <?= $rupiah(
                                    $item['cost_price']
                                ) ?>
                            </td>

                            <td class="fw-semibold">
                                <?= $rupiah(
                                    $item['subtotal']
                                ) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <!-- RINGKASAN NOMINAL -->
        <div class="row justify-content-end mt-3">

            <div class="col-md-5">

                <div class="summary-row">
                    <span>Subtotal</span>

                    <strong>
                        <?= $rupiah($sale['subtotal']) ?>
                    </strong>
                </div>

                <div class="summary-row">
                    <span>Diskon</span>

                    <strong>
                        <?= $rupiah($sale['discount']) ?>
                    </strong>
                </div>

                <hr>

                <div class="summary-row fs-5">
                    <strong>Total</strong>

                    <strong class="text-primary">
                        <?= $rupiah($sale['grand_total']) ?>
                    </strong>
                </div>

                <hr>

                <div class="summary-row">
                    <span>Sudah Dibayar</span>

                    <strong class="text-success">
                        <?= $rupiah($sale['paid_amount']) ?>
                    </strong>
                </div>

                <div class="summary-row">
                    <span>Sisa Tagihan</span>

                    <strong class="text-danger">
                        <?= $rupiah($remaining) ?>
                    </strong>
                </div>

            </div>
        </div>

    </div>

    <!-- RIWAYAT PEMBAYARAN -->
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-wallet2"></i>
            Riwayat Pembayaran
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Referensi</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($payments)): ?>

                    <?php foreach ($payments as $payment): ?>

                        <tr>
                            <td>
                                <?= esc(date(
                                    'd-m-Y H:i',
                                    strtotime($payment['payment_date'])
                                )) ?>
                            </td>

                            <td>
                                <?= esc(strtoupper(
                                    $payment['payment_method']
                                )) ?>
                            </td>

                            <td>
                                <?= esc(
                                    $payment['reference_number']
                                    ?: '-'
                                ) ?>
                            </td>

                            <td class="fw-semibold">
                                <?= $rupiah($payment['amount']) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4"
                            class="text-center text-secondary py-4">

                            Belum ada pembayaran.

                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

        <!-- FORM PEMBAYARAN -->
        <?php if ($canPay): ?>

            <hr>

            <h6 class="fw-bold mb-3">
                <i class="bi bi-cash-coin"></i>
                Catat Pembayaran
            </h6>

            <form
                method="POST"
                action="<?= site_url(
                    'sales/payment/' . $sale['id']
                ) ?>">

                <?= csrf_field() ?>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">
                            Jumlah Pembayaran
                        </label>

                        <input
                            type="number"
                            name="amount"
                            class="form-control"
                            min="0.01"
                            max="<?= esc(number_format(
                                $remaining,
                                2,
                                '.',
                                ''
                            )) ?>"
                            step="0.01"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Metode Pembayaran
                        </label>

                        <select
                            name="payment_method"
                            class="form-select"
                            required>

                            <option value="cash">
                                Tunai
                            </option>

                            <option value="transfer">
                                Transfer
                            </option>

                            <option value="other">
                                Lainnya
                            </option>

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Nomor Referensi
                        </label>

                        <input
                            type="text"
                            name="reference_number"
                            maxlength="100"
                            class="form-control">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">
                            Catatan
                        </label>

                        <input
                            type="text"
                            name="notes"
                            class="form-control">
                    </div>

                    <div class="col-md-12 text-end">
                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-check-circle"></i>
                            Simpan Pembayaran
                        </button>
                    </div>

                </div>
            </form>

        <?php elseif ($isCancelled): ?>

            <div class="alert alert-warning mb-0">
                <i class="bi bi-x-circle"></i>
                Transaksi dibatalkan.
                Pembayaran baru tidak diperbolehkan.
            </div>

        <?php elseif ($isPaid || $remaining <= 0): ?>

            <div class="alert alert-success mb-0">
                <i class="bi bi-check-circle"></i>
                Transaksi telah lunas.
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
