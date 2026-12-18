<?php
/**
 * @var array $unit
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Satuan | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6fa">

<div class="container py-5">
    <div class="card border-0 shadow-sm p-4 mx-auto" style="max-width:650px">
        <h3 class="fw-bold">Edit Satuan</h3>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('inventory/units/update/'.$unit['id']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama Satuan</label>
                <input type="text" name="unit_name"
                       class="form-control"
                       value="<?= esc(old('unit_name') ?? $unit['unit_name']) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Simbol Satuan</label>
                <input type="text" name="unit_symbol"
                       class="form-control"
                       value="<?= esc(old('unit_symbol') ?? $unit['unit_symbol']) ?>"
                       required>
            </div>

            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= site_url('inventory/units') ?>" class="btn btn-light border">Batal</a>
        </form>
    </div>
</div>

</body>
</html>
