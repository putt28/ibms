<?php

$employees = $employees ?? [];
$totalEmployees = $totalEmployees ?? 0;
$activeEmployees = $activeEmployees ?? 0;

$rupiah = static fn($value) =>
    'Rp' . number_format((float) $value, 2, ',', '.');

$employmentLabels = [
    'permanent' => 'Tetap',
    'contract' => 'Kontrak',
    'intern' => 'Magang',
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employees Management | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .main-content {
            max-width: 1450px;
            margin: auto;
            padding: 30px;
        }

        .content-card {
            background: white;
            padding: 24px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #1d4ed8;
        }

        .table th {
            white-space: nowrap;
            background: #f8fafc;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .main-content { padding: 15px; }
        }
    </style>
</head>

<body>
<div class="main-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-people"></i>
                Employees Management
            </h3>
            <p class="text-secondary mb-0">
                Pengelolaan data karyawan perusahaan.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= site_url('dashboard') ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>

            <?php if (can('employees', 'create')): ?>
<a href="<?= site_url('employees/create') ?>"
               class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Tambah Karyawan
            </a>
<?php endif; ?>
        </div>
    </div>

    <?php if ($message = session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc($message) ?></div>
    <?php endif; ?>

    <?php if ($message = session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc($message) ?></div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="content-card h-100">
                <div class="text-secondary">Total Karyawan</div>
                <div class="stat-number"><?= (int) $totalEmployees ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card h-100">
                <div class="text-secondary">Karyawan Aktif</div>
                <div class="stat-number text-success">
                    <?= (int) $activeEmployees ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card h-100">
                <div class="text-secondary">Karyawan Nonaktif</div>
                <div class="stat-number text-danger">
                    <?= (int) $totalEmployees - (int) $activeEmployees ?>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Daftar Karyawan</h5>

            <input
                id="searchEmployee"
                class="form-control"
                style="max-width:300px"
                placeholder="Cari nama, kode, atau jabatan...">
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" id="employeeTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Departemen</th>
                        <th>Jenis Kerja</th>
                        <th>Tanggal Masuk</th>
                        <th>Gaji Pokok</th>
                        <th>Akun Login</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($employees): ?>
                    <?php foreach ($employees as $i => $employee): ?>
                        <?php
                        $active = $employee['status'] === 'active';
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($employee['employee_code']) ?></td>
                            <td class="fw-semibold">
                                <?= esc($employee['full_name']) ?>
                            </td>
                            <td><?= esc($employee['position']) ?></td>
                            <td><?= esc($employee['department'] ?? '-') ?></td>
                            <td>
                                <?= esc(
                                    $employmentLabels[$employee['employment_type']]
                                    ?? $employee['employment_type']
                                ) ?>
                            </td>
                            <td>
                                <?= esc(date('d-m-Y', strtotime($employee['join_date']))) ?>
                            </td>
                            <td><?= $rupiah($employee['basic_salary']) ?></td>
                            <td><?= esc($employee['username'] ?? '-') ?></td>
                            <td>
                                <span class="badge bg-<?= $active ? 'success' : 'secondary' ?>">
                                    <?= $active ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <?php if (can('employees', 'edit')): ?>
<a href="<?= site_url('employees/edit/' . $employee['id']) ?>"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
<?php endif; ?>

                                    <?php if (can('employees', 'delete')): ?>
<form method="POST"
                                          action="<?= site_url('employees/toggle-status/' . $employee['id']) ?>"
                                          onsubmit="return confirm('Yakin ingin mengubah status karyawan ini?');">
                                        <?= csrf_field() ?>

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-<?= $active ? 'danger' : 'success' ?>">
                                            <?= $active ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
<?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" class="text-center text-secondary py-4">
                            Belum ada data karyawan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('searchEmployee').addEventListener('input', function () {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('#employeeTable tbody tr').forEach(function (row) {
        row.style.display = row.textContent.toLowerCase().includes(keyword)
            ? ''
            : 'none';
    });
});
</script>

</body>
</html>
