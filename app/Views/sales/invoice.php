<?php
/** @var array $sale */
/** @var array $items */

$rupiah = static function ($value): string {
    return 'Rp' . number_format((float) $value, 0, ',', '.');
};

$formatQty = static function ($value): string {
    $value = (float) $value;
    $decimals = abs($value - round($value)) < 0.000001 ? 0 : 3;
    return number_format($value, $decimals, ',', '.');
};

$remaining = max(
    0,
    (float) $sale['grand_total'] - (float) $sale['paid_amount']
);

$paymentLabels = [
    'unpaid' => 'BELUM DIBAYAR',
    'partial' => 'DIBAYAR SEBAGIAN',
    'paid' => 'LUNAS',
];

$paymentStatus = $paymentLabels[$sale['payment_status']]
    ?? strtoupper($sale['payment_status']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Invoice') ?> | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .invoice-container {
            max-width: 950px;
            margin: 30px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }

        .invoice-title {
            font-size: 30px;
            font-weight: 800;
            color: #1e40af;
        }

        .company-name {
            font-size: 24px;
            font-weight: 800;
            color: #172554;
        }

        .info-label {
            font-size: 12px;
            color: #64748b;
        }

        .table thead th {
            background: #eff6ff;
            color: #1e3a8a;
        }

        .total-box {
            background: #f8fafc;
            border-radius: 9px;
            padding: 18px;
        }

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {
            body {
                background: white !important;
            }

            .no-print {
                display: none !important;
            }

            .invoice-container {
                max-width: none;
                margin: 0;
                padding: 0;
                border-radius: 0;
                box-shadow: none;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<div class="invoice-container">

    <div class="d-flex justify-content-end gap-2 mb-4 no-print">
        <a href="<?= site_url('sales/detail/' . $sale['id']) ?>"
           class="btn btn-outline-secondary">
            Kembali
        </a>

        <button type="button"
                onclick="window.print()"
                class="btn btn-primary">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="row align-items-start mb-4">
        <div class="col-6">
            <div class="company-name">IBMS.</div>
            <div class="text-secondary small">
                Integrated Business Management System
            </div>
        </div>

        <div class="col-6 text-end">
            <div class="invoice-title">INVOICE</div>
            <div class="fw-bold">
                <?= esc($sale['invoice_number']) ?>
            </div>

            <div class="text-secondary small">
                <?= date('d-m-Y', strtotime($sale['sale_date'])) ?>
            </div>
        </div>
    </div>

    <hr>

    <div class="row mb-4">
        <div class="col-md-7 mb-3">
            <div class="info-label mb-1">DITAGIHKAN KEPADA</div>

            <div class="fw-bold fs-5">
                <?= esc($sale['customer_name']) ?>
            </div>

            <div><?= esc($sale['phone'] ?: '-') ?></div>
            <div><?= nl2br(esc($sale['address'] ?: '-')) ?></div>
        </div>

        <div class="col-md-5 text-md-end">
            <div class="info-label">STATUS PEMBAYARAN</div>

            <span class="badge bg-<?=
                $sale['payment_status'] === 'paid'
                    ? 'success'
                    : ($sale['payment_status'] === 'partial' ? 'warning' : 'danger')
            ?> mt-2">
                <?= esc($paymentStatus) ?>
            </span>
        </div>
    </div>

    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Produk</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-end">Harga Jual</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($items as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>

                        <td>
                            <strong><?= esc($item['product_name']) ?></strong>
                            <div class="text-secondary small">
                                <?= esc($item['product_code']) ?>
                            </div>
                        </td>

                        <td class="text-end">
                            <?= $formatQty($item['quantity']) ?>
                            <?= esc($item['unit_symbol']) ?>
                        </td>

                        <td class="text-end">
                            <?= $rupiah($item['selling_price']) ?>
                        </td>

                        <td class="text-end fw-semibold">
                            <?= $rupiah($item['subtotal']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="row justify-content-end">
        <div class="col-md-6">
            <div class="total-box">

                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <strong><?= $rupiah($sale['subtotal']) ?></strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Diskon</span>
                    <strong><?= $rupiah($sale['discount']) ?></strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between fs-5 mb-3">
                    <strong>Total</strong>
                    <strong class="text-primary">
                        <?= $rupiah($sale['grand_total']) ?>
                    </strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Sudah Dibayar</span>
                    <strong class="text-success">
                        <?= $rupiah($sale['paid_amount']) ?>
                    </strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Sisa Tagihan</span>
                    <strong class="text-danger">
                        <?= $rupiah($remaining) ?>
                    </strong>
                </div>

            </div>
        </div>
    </div>

    <hr class="mt-5">

    <div class="text-secondary small">
        <strong>Catatan:</strong>
        <?= esc($sale['notes'] ?: 'Terima kasih atas transaksi Anda.') ?>
    </div>

    <div class="text-center mt-4 text-secondary small">
        Dokumen ini dihasilkan oleh sistem IBMS.
    </div>

</div>

</body>
</html>
