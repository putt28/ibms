<?php
/**
 * @var array $order
 * @var array $items
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Goods Receipt | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6fa">

<div class="container-fluid p-4">

    <div class="card border-0 shadow-sm p-4">

        <h3 class="fw-bold">Penerimaan Barang</h3>

        <p class="text-secondary">
            Catat barang yang diterima dari supplier.
        </p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <small class="text-secondary">Nomor PO</small>
                <h6><?= esc($order['po_number']) ?></h6>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Supplier</small>
                <h6><?= esc($order['supplier_name']) ?></h6>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Tanggal Pesanan</small>
                <h6><?= esc($order['order_date']) ?></h6>
            </div>

        </div>

        <hr>

        <form action="<?= site_url('purchasing/receive/'.$order['id']) ?>"
              method="POST">

            <?= csrf_field() ?>

            <h5 class="fw-bold mb-3">Detail Barang</h5>

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah Pesanan</th>
                            <th>Sudah Diterima</th>
                            <th>Sisa Pesanan</th>
                            <th>Jumlah Diterima</th>
                            <th>Harga Aktual</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($items as $item): ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?= esc($item['product_name']) ?>
                                    </strong>
                                    <br>
                                    <small class="text-secondary">
                                        <?= esc($item['product_code']) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= esc($item['quantity']) ?>
                                </td>

                                <td>
                                    <?= esc($item['received_quantity']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-warning text-dark">
                                        <?= esc($item['remaining_quantity']) ?>
                                    </span>
                                </td>

                                <td>
                                    <input type="number"
                                           name="received_quantity[<?= $item['id'] ?>]"
                                           class="form-control"
                                           min="0"
                                           max="<?= esc($item['remaining_quantity']) ?>"
                                           step="0.001"
                                           value="0"
                                           <?= (float)$item['remaining_quantity'] <= 0 ? 'disabled' : '' ?>>
                                </td>

                                <td>
                                    <input type="number"
                                           name="unit_cost[<?= $item['id'] ?>]"
                                           class="form-control"
                                           min="0"
                                           step="0.01"
                                           value="<?= esc($item['unit_price']) ?>"
                                           <?= (float)$item['remaining_quantity'] <= 0 ? 'disabled' : '' ?>>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Catatan Penerimaan
                </label>

                <textarea name="notes"
                          class="form-control"
                          rows="3"
                          placeholder="Catatan kondisi barang..."></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">

                <a href="<?= site_url('purchasing') ?>"
                   class="btn btn-light border">
                    Kembali
                </a>

                <button type="submit"
                        class="btn btn-success"
                        onclick="return confirm('Konfirmasi penerimaan barang?')">
                    Konfirmasi Penerimaan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
