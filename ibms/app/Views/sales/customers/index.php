<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pelanggan | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6fa">

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between mb-4">
        <div>
            <h3 class="fw-bold">Data Pelanggan</h3>
            <p class="text-secondary">Kelola data pelanggan perusahaan.</p>
        </div>

        <div>
            <a href="<?= site_url('sales') ?>" class="btn btn-outline-secondary">
                Kembali
            </a>
            <?php if (can('customers', 'create')): ?>
<a href="<?= site_url('sales/customers/create') ?>" class="btn btn-primary">
                + Tambah Pelanggan
            </a>
<?php endif; ?>
        </div>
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
            <table class="table table-hover table-bordered align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Pelanggan</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($customers)): ?>

                    <?php foreach ($customers as $i => $customer): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($customer['customer_code']) ?></td>
                            <td><?= esc($customer['customer_name']) ?></td>
                            <td><?= esc($customer['phone'] ?? '-') ?></td>
                            <td><?= esc($customer['email'] ?? '-') ?></td>
                            <td><?= esc($customer['address'] ?? '-') ?></td>
                            <td>
                                <span class="badge bg-<?= $customer['status'] === 'active' ? 'success' : 'secondary' ?>">
                                    <?= esc(strtoupper($customer['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <?php if (can('customers', 'edit')): ?>
<a href="<?= site_url('sales/customers/edit/'.$customer['id']) ?>"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>
<?php endif; ?>

                                <?php if ($customer['status'] === 'active'): ?>
                                    <?php if (can('customers', 'delete')): ?>
<form action="<?= site_url('sales/customers/deactivate/'.$customer['id']) ?>"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Nonaktifkan pelanggan ini?')">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-danger">
                                            Nonaktifkan
                                        </button>
                                    </form>
<?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            Belum ada data pelanggan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>

</div>
</body>
</html>
