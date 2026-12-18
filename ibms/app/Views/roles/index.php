<?php
$roles = $roles ?? [];
$totalModules = (int) ($totalModules ?? 0);
$myRoleId = (int) ($myRoleId ?? 0);
$success = session()->getFlashdata('success');
$error = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Role & Permission') ?> | IBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; font-family: Arial, sans-serif; color: #1e293b; }
        .main-content { padding: 30px; }
        .content-card { background: white; border-radius: 13px; padding: 24px; box-shadow: 0 3px 15px rgba(0,0,0,.04); }
        .table th { background: #f8fafc; white-space: nowrap; font-size: 13px; }
        .action-buttons { display: flex; gap: 6px; flex-wrap: wrap; }
        @media(max-width: 768px) { .main-content { padding: 15px; } }
    </style>
</head>
<body>
<div class="main-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-shield-lock"></i> Role &amp; Permission</h3>
            <p class="text-secondary mb-0">
                Buat role sesuai kebutuhan perusahaan <strong><?= esc(company_name()) ?></strong>
                dan tentukan modul serta tindakan yang boleh dilakukan.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>
            <?php if (can('roles', 'create')): ?>
                <?php if (can('roles', 'create')): ?>
<a href="<?= site_url('roles/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Role
                </a>
<?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?= esc($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= esc($error) ?></div><?php endif; ?>

    <div class="content-card">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th><th>Nama Role</th><th>Deskripsi</th>
                        <th>Modul Diakses</th><th>Jumlah User</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($roles as $i => $role): ?>
                    <?php $isOwnerRole = (int) $role['is_owner'] === 1; ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <strong><?= esc($role['role_name']) ?></strong>
                            <?php if ($isOwnerRole): ?>
                                <span class="badge bg-dark">Bawaan sistem</span>
                            <?php endif; ?>
                            <?php if ((int) $role['id'] === $myRoleId): ?>
                                <span class="badge bg-info text-dark">Role Anda</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($role['description'] ?? '-') ?></td>
                        <td>
                            <?= $isOwnerRole
                                ? 'Semua modul'
                                : (int) $role['module_count'] . ' dari ' . $totalModules . ' modul' ?>
                        </td>
                        <td><?= (int) $role['user_count'] ?></td>
                        <td>
                            <div class="action-buttons">
                            <?php if ($isOwnerRole): ?>
                                <span class="text-secondary small">Tidak dapat diubah</span>
                            <?php elseif ((int) $role['id'] === $myRoleId): ?>
                                <span class="text-secondary small">Role sendiri</span>
                            <?php else: ?>
                                <?php if (can('roles', 'edit')): ?>
                                    <?php if (can('roles', 'edit')): ?>
<a href="<?= site_url('roles/edit/' . $role['id']) ?>"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
<?php endif; ?>
                                <?php endif; ?>
                                <?php if (can('roles', 'delete')): ?>
                                    <?php if (can('roles', 'delete')): ?>
<form method="POST" action="<?= site_url('roles/delete/' . $role['id']) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Hapus role ini? Role yang masih dipakai user tidak dapat dihapus.')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
<?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$roles): ?>
                    <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada role.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p class="small text-secondary mt-3 mb-0">
            Role Owner dibuat otomatis saat perusahaan didaftarkan dan selalu memiliki akses penuh.
            Perubahan izin berlaku langsung pada user yang sedang login.
        </p>
    </div>
</div>
</body>
</html>
