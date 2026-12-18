<?php
$title = $title ?? 'User Management';
$users = $users ?? [];
$totalUsers = (int) ($totalUsers ?? count($users));
$currentUserId = (int) ($currentUserId ?? 0);

$success = session()->getFlashdata('success');
$error = session()->getFlashdata('error');

$totalActive = count(array_filter(
    $users,
    static fn($user) => $user['status'] === 'active'
));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .main-content {
            padding: 30px;
        }

        .content-card {
            background: white;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #1d4ed8;
        }

        .table th {
            background: #f8fafc;
            white-space: nowrap;
            font-size: 13px;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        @media(max-width: 768px) {
            .main-content { padding: 15px; }
        }
    </style>
</head>

<body>
<div class="main-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-people"></i> User Management
            </h3>
            <p class="text-secondary mb-0">
                Pengelolaan akun dan hak akses pengguna IBMS.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= site_url('dashboard') ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>

            <?php if (can('users', 'create')): ?>
<a href="<?= site_url('users/create') ?>"
               class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Tambah User
            </a>
<?php endif; ?>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= esc($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= esc($error) ?></div>
    <?php endif; ?>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="content-card">
                <div class="text-secondary">Total User</div>
                <div class="stat-value">
                    <?= number_format($totalUsers, 0, ',', '.') ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="content-card">
                <div class="text-secondary">User Aktif</div>
                <div class="stat-value text-success">
                    <?= number_format($totalActive, 0, ',', '.') ?>
                </div>
            </div>
        </div>

    </div>

    <div class="content-card">

        <h5 class="fw-bold mb-3">Daftar Pengguna</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Login Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($users): ?>

                    <?php foreach ($users as $i => $user): ?>

                        <?php
                        $isActive = $user['status'] === 'active';
                        $isSelf = (int) $user['id'] === $currentUserId;
                        ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

                            <td>
                                <strong><?= esc($user['full_name']) ?></strong>

                                <?php if ($isSelf): ?>
                                    <span class="badge bg-info text-dark">
                                        Anda
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td><?= esc($user['username']) ?></td>

                            <td><?= esc($user['email'] ?? '-') ?></td>

                            <td>
                                <span class="badge bg-primary">
                                    <?= esc($user['role_name']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-<?= $isActive ? 'success' : 'secondary' ?>">
                                    <?= $isActive ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>

                            <td>
                                <?php if ($user['last_login']): ?>
                                    <?= esc(date(
                                        'd-m-Y H:i',
                                        strtotime($user['last_login'])
                                    )) ?>
                                <?php else: ?>
                                    Belum login
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <?php if (can('users', 'edit')): ?>
<a href="<?= site_url('users/edit/' . $user['id']) ?>"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
<?php endif; ?>

                                    <?php if (!$isSelf): ?>

                                        <?php if (can('users', 'delete')): ?>
<form method="POST"
                                              action="<?= site_url('users/toggle-status/' . $user['id']) ?>">

                                            <?= csrf_field() ?>

                                            <button type="submit"
                                                    class="btn btn-sm btn-<?= $isActive ? 'outline-danger' : 'outline-success' ?>"
                                                    onclick="return confirm('Yakin ingin mengubah status akun ini?')">

                                                <i class="bi bi-power"></i>

                                                <?= $isActive
                                                    ? 'Nonaktifkan'
                                                    : 'Aktifkan' ?>

                                            </button>
                                        </form>
<?php endif; ?>

                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">
                            Belum ada pengguna.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="small text-secondary mt-3 mb-0">
            Akun yang dinonaktifkan tidak dihapus dari database.
            Akun Owner yang sedang digunakan tidak dapat
            dinonaktifkan melalui halaman ini.
        </p>

    </div>

</div>
</body>
</html>
