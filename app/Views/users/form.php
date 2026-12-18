<?php
$title = $title ?? 'Form User';
$mode = $mode ?? 'create';
$user = $user ?? [];
$roles = $roles ?? [];

$isEdit = $mode === 'edit';
$userId = (int) ($user['id'] ?? 0);

$formAction = $isEdit
    ? site_url('users/update/' . $userId)
    : site_url('users/store');

$oldValue = static function ($name, $default = '') {
    return old($name, $default);
};

$errors = session()->getFlashdata('errors') ?? [];
$error = session()->getFlashdata('error');
$success = session()->getFlashdata('success');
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

        .page-container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 16px;
        }

        .form-card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(0,0,0,.05);
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }
    </style>
</head>

<body>
<div class="page-container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1"><?= esc($title) ?></h3>
            <p class="text-secondary mb-0">
                <?= $isEdit
                    ? 'Perbarui informasi dan hak akses pengguna.'
                    : 'Buat akun baru untuk mengakses IBMS.' ?>
            </p>
        </div>

        <a href="<?= site_url('users') ?>"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <strong>Periksa data berikut:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= esc($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= esc($success) ?></div>
    <?php endif; ?>

    <div class="form-card">

        <form method="POST" action="<?= $formAction ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text"
                       name="full_name"
                       maxlength="100"
                       class="form-control"
                       value="<?= esc($oldValue(
                           'full_name',
                           $user['full_name'] ?? ''
                       )) ?>"
                       required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username *</label>
                    <input type="text"
                           name="username"
                           maxlength="50"
                           pattern="[A-Za-z0-9_.]{3,50}"
                           class="form-control"
                           value="<?= esc($oldValue(
                               'username',
                               $user['username'] ?? ''
                           )) ?>"
                           required>
                    <div class="form-text">
                        Minimal 3 karakter. Huruf, angka, titik, atau underscore.
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           maxlength="150"
                           class="form-control"
                           value="<?= esc($oldValue(
                               'email',
                               $user['email'] ?? ''
                           )) ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Role / Hak Akses *</label>

                <?php
                $selectedRole = (int) $oldValue(
                    'role_id',
                    $user['role_id'] ?? 0
                );
                ?>

                <select name="role_id" class="form-select" required>
                    <option value="">-- Pilih Role --</option>

                    <?php foreach ($roles as $role): ?>
                        <option value="<?= (int) $role['id'] ?>"
                            <?= $selectedRole === (int) $role['id']
                                ? 'selected'
                                : '' ?>>
                            <?= esc($role['role_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="form-text">
                    Role menentukan menu dan modul yang dapat diakses.
                </div>
            </div>

            <?php if (!$isEdit): ?>

                <hr>
                <h6 class="fw-bold mb-3">Password Akun Baru</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password *</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               minlength="8"
                               autocomplete="new-password"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password *</label>
                        <input type="password"
                               name="password_confirm"
                               class="form-control"
                               minlength="8"
                               autocomplete="new-password"
                               required>
                    </div>
                </div>

            <?php endif; ?>

            <div class="d-flex justify-content-end gap-2 mt-4">

                <a href="<?= site_url('users') ?>"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save"></i>
                    <?= $isEdit ? 'Simpan Perubahan' : 'Tambah User' ?>
                </button>

            </div>
        </form>

    </div>

    <?php if ($isEdit): ?>

        <div class="form-card mt-4">

            <h5 class="fw-bold mb-2">
                <i class="bi bi-key"></i> Reset Password
            </h5>

            <p class="text-secondary small">
                Masukkan password baru untuk akun ini.
                Password lama tidak akan ditampilkan.
            </p>

            <form method="POST"
                  action="<?= site_url('users/reset-password/' . $userId) ?>">

                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password"
                               name="new_password"
                               class="form-control"
                               minlength="8"
                               autocomplete="new-password"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password"
                               name="confirm_password"
                               class="form-control"
                               minlength="8"
                               autocomplete="new-password"
                               required>
                    </div>
                </div>

                <button type="submit"
                        class="btn btn-warning"
                        onclick="return confirm('Yakin ingin mengubah password akun ini?')">
                    <i class="bi bi-shield-lock"></i>
                    Reset Password
                </button>
            </form>
        </div>

    <?php endif; ?>

</div>
</body>
</html>
