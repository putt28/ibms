<?php
/**
 * @var string $title
 * @var array $suppliers
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body style="background:#f4f6fa">

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">Supplier Management</h3>
            <p class="text-secondary mb-0">
                Kelola informasi pemasok perusahaan.
            </p>
        </div>

        <?php if (can('suppliers', 'create')): ?>
<a href="<?= site_url('suppliers/create') ?>"
           class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Supplier
        </a>
<?php endif; ?>

    </div>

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

    <div class="card border-0 shadow-sm p-3">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode Supplier</th>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($suppliers as $i => $supplier): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <strong><?= esc($supplier['supplier_code']) ?></strong>
                            </td>

                            <td><?= esc($supplier['supplier_name']) ?></td>

                            <td><?= esc($supplier['contact_person'] ?? '-') ?></td>

                            <td><?= esc($supplier['phone'] ?? '-') ?></td>

                            <td><?= esc($supplier['email'] ?? '-') ?></td>

                            <td>
                                <?php if ($supplier['status'] === 'active'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="<?= site_url('suppliers/detail/'.$supplier['id']) ?>"
                                       class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <?php if (can('suppliers', 'edit')): ?>
<a href="<?= site_url('suppliers/edit/'.$supplier['id']) ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
<?php endif; ?>

                                    <?php if ($supplier['status'] === 'active'): ?>

                                        <?php if (can('suppliers', 'delete')): ?>
<form method="POST"
                                              action="<?= site_url('suppliers/deactivate/'.$supplier['id']) ?>"
                                              onsubmit="return confirm('Nonaktifkan supplier ini?')">

                                            <?= csrf_field() ?>

                                            <button class="btn btn-sm btn-danger">
                                                <i class="bi bi-power"></i>
                                            </button>

                                        </form>
<?php endif; ?>

                                    <?php else: ?>

                                        <form method="POST"
                                              action="<?= site_url('suppliers/activate/'.$supplier['id']) ?>">

                                            <?= csrf_field() ?>

                                            <button class="btn btn-sm btn-success">
                                                <i class="bi bi-check-lg"></i>
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($suppliers)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                Belum ada data supplier.
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <a href="<?= site_url('dashboard') ?>"
       class="btn btn-outline-secondary mt-3">
        <i class="bi bi-arrow-left"></i> Dashboard
    </a>

</div>

</body>
</html>
