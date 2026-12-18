<?php
/**
 * @var array $units
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Unit Management | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6fa">

<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <div>
            <h3 class="fw-bold">Unit Management</h3>
            <p class="text-secondary">Kelola satuan produk perusahaan.</p>
        </div>

        <?php if (can('units', 'create')): ?>
<a href="<?= site_url('inventory/units/create') ?>"
           class="btn btn-primary align-self-start">
            + Tambah Satuan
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
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Satuan</th>
                        <th>Simbol</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($units as $i => $unit): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($unit['unit_name']) ?></td>
                            <td><?= esc($unit['unit_symbol']) ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <?php if (can('units', 'edit')): ?>
<a href="<?= site_url('inventory/units/edit/'.$unit['id']) ?>"
                                       class="btn btn-sm btn-warning">Edit</a>
<?php endif; ?>

                                    <?php if (can('units', 'delete')): ?>
<form method="POST"
                                          action="<?= site_url('inventory/units/delete/'.$unit['id']) ?>"
                                          onsubmit="return confirm('Hapus satuan ini?')">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
<?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($units)): ?>
                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada satuan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="<?= site_url('inventory') ?>" class="btn btn-outline-secondary mt-3">
        Kembali ke Inventory
    </a>
</div>

</body>
</html>
