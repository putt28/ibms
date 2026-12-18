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
    <title>Edit Supplier | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6fa">

<div class="container py-5">

    <div class="card border-0 shadow-sm p-4 mx-auto"
         style="max-width:800px">

        <h3 class="fw-bold">Edit Supplier</h3>
        <p class="text-secondary">Perbarui informasi pemasok.</p>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('suppliers/update/'.$supplier['id']) ?>"
              method="POST">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Supplier</label>
                <input type="text" class="form-control"
                       value="<?= esc($supplier['supplier_code']) ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Supplier *</label>
                <input type="text" name="supplier_name"
                       class="form-control"
                       value="<?= esc(old('supplier_name') ?? $supplier['supplier_name']) ?>"
                       required>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Contact Person</label>
                    <input type="text" name="contact_person"
                           class="form-control"
                           value="<?= esc(old('contact_person') ?? $supplier['contact_person'] ?? '') ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nomor Telepon</label>
                    <input type="text" name="phone"
                           class="form-control"
                           value="<?= esc(old('phone') ?? $supplier['phone'] ?? '') ?>"
                           maxlength="20">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="<?= esc(old('email') ?? $supplier['email'] ?? '') ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="address"
                              class="form-control"
                              rows="4"><?= esc(old('address') ?? $supplier['address'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2">

                <a href="<?= site_url('suppliers') ?>"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
