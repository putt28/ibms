<?php

$employee = $employee ?? [];
$users = $users ?? [];
$mode = $mode ?? 'create';
$isEdit = $mode === 'edit';
$id = (int) ($employee['id'] ?? 0);

$action = $isEdit
    ? site_url('employees/update/' . $id)
    : site_url('employees/store');

$val = static fn($field, $fallback = '') =>
    old($field, $employee[$field] ?? $fallback);

$gender = (string) $val('gender');
$employmentType = (string) $val('employment_type', 'permanent');
$selectedUserId = (string) $val('user_id');

$errors = session()->getFlashdata('errors') ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Form Karyawan') ?> | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        .page-container {
            max-width: 950px;
            margin: 30px auto;
            padding: 0 15px;
        }

        .form-card {
            background: white;
            padding: 28px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        .form-label {
            font-weight: 600;
        }
    </style>
</head>

<body>
<div class="page-container">

    <div class="d-flex justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <?= $isEdit ? 'Edit Karyawan' : 'Tambah Karyawan' ?>
            </h3>
            <p class="text-secondary mb-0">
                Lengkapi data identitas dan pekerjaan karyawan.
            </p>
        </div>

        <a href="<?= site_url('employees') ?>"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <strong>Periksa kembali input berikut:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="<?= $action ?>">
            <?= csrf_field() ?>

            <h5 class="fw-bold mb-3">Identitas Karyawan</h5>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Kode Karyawan *</label>
                    <input type="text" name="employee_code"
                           maxlength="30" minlength="2"
                           pattern="[A-Za-z0-9_-]{2,30}"
                           value="<?= esc($val('employee_code')) ?>"
                           class="form-control" required>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="full_name"
                           maxlength="100"
                           value="<?= esc($val('full_name')) ?>"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="gender" class="form-select">
                        <option value="">-- Tidak diisi --</option>
                        <option value="male" <?= $gender === 'male' ? 'selected' : '' ?>>
                            Laki-laki
                        </option>
                        <option value="female" <?= $gender === 'female' ? 'selected' : '' ?>>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone"
                           maxlength="30"
                           value="<?= esc($val('phone')) ?>"
                           class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           maxlength="150"
                           value="<?= esc($val('email')) ?>"
                           class="form-control">
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" rows="2"
                              class="form-control"><?= esc($val('address')) ?></textarea>
                </div>

            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">Informasi Pekerjaan</h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Jabatan *</label>
                    <input type="text" name="position"
                           maxlength="100"
                           value="<?= esc($val('position')) ?>"
                           class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Departemen</label>
                    <input type="text" name="department"
                           maxlength="100"
                           value="<?= esc($val('department')) ?>"
                           class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Masuk *</label>
                    <input type="date" name="join_date"
                           value="<?= esc($val('join_date', date('Y-m-d'))) ?>"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jenis Pekerjaan *</label>
                    <select name="employment_type" class="form-select" required>
                        <option value="permanent"
                            <?= $employmentType === 'permanent' ? 'selected' : '' ?>>
                            Karyawan Tetap
                        </option>
                        <option value="contract"
                            <?= $employmentType === 'contract' ? 'selected' : '' ?>>
                            Kontrak
                        </option>
                        <option value="intern"
                            <?= $employmentType === 'intern' ? 'selected' : '' ?>>
                            Magang
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Gaji Pokok (Rp) *</label>
                    <input type="number" name="basic_salary"
                           min="0" step="0.01"
                           value="<?= esc($val('basic_salary', '0')) ?>"
                           class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Hubungkan dengan Akun Login</label>
                    <select name="user_id" class="form-select">
                        <option value="">-- Tanpa akun login --</option>

                        <?php foreach ($users as $user): ?>
                            <option value="<?= (int) $user['id'] ?>"
                                <?= $selectedUserId === (string) $user['id']
                                    ? 'selected'
                                    : '' ?>>
                                <?= esc($user['full_name']) ?>
                                (<?= esc($user['username']) ?>)
                                <?= $user['status'] === 'inactive'
                                    ? ' - Nonaktif'
                                    : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">
                        Opsional. Satu akun login hanya boleh terhubung
                        dengan satu karyawan.
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="<?= site_url('employees') ?>"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save"></i>
                    <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Karyawan' ?>
                </button>
            </div>

        </form>
    </div>
</div>
</body>
</html>
