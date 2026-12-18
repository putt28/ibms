<?php
/**
 * @var array $category
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6fa">

<div class="container py-5">
    <div class="card border-0 shadow-sm p-4 mx-auto" style="max-width:650px">
        <h3 class="fw-bold">Edit Kategori</h3>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('inventory/categories/update/'.$category['id']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="category_name"
                       class="form-control"
                       value="<?= esc(old('category_name') ?? $category['category_name']) ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3"><?= esc(old('description') ?? $category['description'] ?? '') ?></textarea>
            </div>

            <button class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= site_url('inventory/categories') ?>" class="btn btn-light border">Batal</a>
        </form>
    </div>
</div>

</body>
</html>
