<?php
/**
 * @var array $supplier
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Supplier | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6fa">

<div class="container py-5">

    <div class="card border-0 shadow-sm p-4">

        <div class="d-flex justify-content-between mb-4">
            <div>
                <h3 class="fw-bold">Detail Supplier</h3>
                <p class="text-secondary">Informasi lengkap pemasok.</p>
            </div>

            <a href="<?= site_url('suppliers') ?>"
               class="btn btn-outline-secondary align-self-start">
                Kembali
            </a>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <small class="text-secondary">Kode Supplier</small>
                <h6><?= esc($supplier['supplier_code']) ?></h6>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Nama Supplier</small>
                <h6><?= esc($supplier['supplier_name']) ?></h6>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Contact Person</small>
                <h6><?= esc($supplier['contact_person'] ?? '-') ?></h6>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Nomor Telepon</small>
                <h6><?= esc($supplier['phone'] ?? '-') ?></h6>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Email</small>
                <h6><?= esc($supplier['email'] ?? '-') ?></h6>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Status</small>
                <h6>
                    <?php if ($supplier['status'] === 'active'): ?>
                        <span class="badge bg-success">Aktif</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Nonaktif</span>
                    <?php endif; ?>
                </h6>
            </div>

            <div class="col-md-12">
                <small class="text-secondary">Alamat</small>
                <p><?= nl2br(esc($supplier['address'] ?? '-')) ?></p>
            </div>

        </div>

        <div class="mt-3">
            <?php if (can('suppliers', 'edit')): ?>
<a href="<?= site_url('suppliers/edit/'.$supplier['id']) ?>"
               class="btn btn-warning">
                Edit Supplier
            </a>
<?php endif; ?>
        </div>

    </div>

</div>

</body>
</html>
