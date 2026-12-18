<?php
/** @var array $customer */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pelanggan | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6fa">

<div class="container py-5">
    <div class="card border-0 shadow-sm p-4 mx-auto" style="max-width:750px">

        <h3 class="fw-bold">Edit Pelanggan</h3>
        <p class="text-secondary">
            <?= esc($customer['customer_code']) ?>
        </p>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('sales/customers/update/'.$customer['id']) ?>"
              method="POST">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama Pelanggan *</label>
                <input type="text" name="customer_name" class="form-control"
                       value="<?= esc(old('customer_name') ?? $customer['customer_name']) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control"
                       value="<?= esc(old('phone') ?? $customer['phone']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?= esc(old('email') ?? $customer['email']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="4"><?= esc(old('address') ?? $customer['address']) ?></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= site_url('sales/customers') ?>"
                   class="btn btn-light border">Batal</a>
                <button class="btn btn-primary">Simpan Perubahan</button>
            </div>

        </form>

    </div>
</div>
</body>
</html>
