<?php
$isEdit = ($mode ?? 'create') === 'edit';
$role = $role ?? null;
$matrix = $matrix ?? [];
$mine = $mine ?? [];
$errors = session()->getFlashdata('errors') ?? [];
$errors = is_array($errors) ? $errors : [$errors];
$oldName = old('role_name', $role['role_name'] ?? '');
$oldDesc = old('description', $role['description'] ?? '');
$oldPerm = old('perm');
$actionLabels = [
    'view' => 'Lihat', 'create' => 'Tambah', 'edit' => 'Ubah',
    'delete' => 'Hapus', 'export' => 'Export',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Role') ?> | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; font-family: Arial, sans-serif; color: #1e293b; }
        .main-content { max-width: 980px; margin: auto; padding: 30px; }
        .content-card { background: white; border-radius: 13px; padding: 24px; box-shadow: 0 3px 15px rgba(0,0,0,.04); }
        .table th { background: #f8fafc; font-size: 13px; text-align: center; white-space: nowrap; }
        .table td.cell { text-align: center; }
        @media(max-width: 768px) { .main-content { padding: 15px; } }
    </style>
</head>
<body>
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <h3 class="fw-bold mb-0">
            <i class="bi bi-shield-lock"></i> <?= $isEdit ? 'Edit Role' : 'Tambah Role' ?>
        </h3>
        <a href="<?= site_url('roles') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="content-card"
          action="<?= $isEdit ? site_url('roles/update/' . $role['id']) : site_url('roles/store') ?>">
        <?= csrf_field() ?>

        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Nama Role *</label>
                <input type="text" name="role_name" class="form-control" maxlength="50" required
                       placeholder="mis. Finance, Sales, Warehouse, HRD"
                       value="<?= esc($oldName) ?>">
            </div>
            <div class="col-md-7">
                <label class="form-label">Deskripsi</label>
                <input type="text" name="description" class="form-control" maxlength="255"
                       value="<?= esc($oldDesc) ?>">
            </div>
        </div>

        <h5 class="fw-bold mb-2">Izin per Modul</h5>
        <p class="text-secondary small">
            "Lihat" wajib dicentang agar tindakan lain dapat diberikan. Tindakan yang tidak tersedia
            untuk suatu modul tidak ditampilkan.
        </p>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th class="text-start">Modul</th>
                        <?php foreach ($actionLabels as $label): ?><th><?= esc($label) ?></th><?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach (\App\Libraries\Permission::MODULES as $module => $def): ?>
                    <tr>
                        <td><i class="bi <?= esc($def['icon']) ?>"></i> <?= esc($def['label']) ?></td>
                        <?php foreach ($actionLabels as $action => $label): ?>
                            <td class="cell">
                                <?php if (in_array($action, $def['actions'], true)): ?>
                                    <?php $allowed = !empty($mine[$module][$action]); ?>
                                    <input type="checkbox" class="form-check-input perm-<?= esc($module) ?>"
                                           name="perm[<?= esc($module) ?>][<?= esc($action) ?>]" value="1"
                                           data-module="<?= esc($module) ?>" data-action="<?= esc($action) ?>"
                                           <?= (is_array($oldPerm)
                                                ? (isset($oldPerm[$module][$action]) && (string) $oldPerm[$module][$action] === '1')
                                                : !empty($matrix[$module][$action])) ? 'checked' : '' ?>
                                           <?= $allowed ? '' : 'disabled' ?>>
                                <?php else: ?>
                                    <span class="text-muted">–</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Role' ?>
            </button>
            <a href="<?= site_url('roles') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
// "Lihat" must be on for any other action; unchecking "Lihat" clears the rest.
document.querySelectorAll('input[data-action]').forEach(function (box) {
    box.addEventListener('change', function () {
        var m = box.dataset.module;
        var view = document.querySelector('input[data-module="' + m + '"][data-action="view"]');
        if (box.dataset.action !== 'view' && box.checked && view && !view.disabled) {
            view.checked = true;
        }
        if (box.dataset.action === 'view' && !box.checked) {
            document.querySelectorAll('input[data-module="' + m + '"]').forEach(function (b) { b.checked = false; });
        }
    });
});
</script>
</body>
</html>
