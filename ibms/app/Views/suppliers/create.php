<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Supplier | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6fa"> 

<div class="container py-5">

    <div class="card border-0 shadow-sm p-4 mx-auto"
         style="max-width:800px">

        <h3 class="fw-bold">Tambah Supplier</h3>
        <p class="text-secondary">Masukkan informasi pemasok baru.</p>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('suppliers/store') ?>" method="POST">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Supplier *</label>
                <input type="text" name="supplier_name"
                       class="form-control"
                       value="<?= esc(old('supplier_name') ?? '') ?>"
                       required>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Contact Person</label>
                    <input type="text" name="contact_person"
                           class="form-control"
                           value="<?= esc(old('contact_person') ?? '') ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nomor Telepon</label>
                    <input type="text" name="phone"
                           class="form-control"
                           value="<?= esc(old('phone') ?? '') ?>"
                           maxlength="20">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="<?= esc(old('email') ?? '') ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label fw-semibold">Alamat Supplier</label>
                    <textarea name="address"
                              class="form-control"
                              rows="4"><?= esc(old('address') ?? '') ?></textarea>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2">

                <a href="<?= site_url('suppliers') ?>"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Supplier
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
