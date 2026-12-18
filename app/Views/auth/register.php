<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Owner - IBMS</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #10244b, #2456b8);
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,.18);
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            color: #17366d;
            margin-bottom: 10px;
        }

        h2 { margin: 15px 0 8px; color: #152947; }

        .subtitle { color: #64748b; font-size: 14px; }

        .form-group { margin-top: 17px; }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #334155;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 13px;
            margin-top: 24px;
            border: none;
            border-radius: 9px;
            background: #1d4ed8;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover { background: #1e40af; }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        a { color: #1d4ed8; text-decoration: none; }

        .alert {
            padding: 12px;
            margin-top: 15px;
            border-radius: 8px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 13px;
        }

        .alert ul { margin: 0; padding-left: 18px; }
    </style>
</head>
<body>

<div class="register-card">
    <div class="brand">▥ IBMS.</div>

    <h2>Daftar Akun Owner</h2>
    <p class="subtitle">
        Daftarkan perusahaan Anda untuk mulai menggunakan IBMS.
    </p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('register') ?>" method="POST">

        <?= csrf_field() ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label>Nama Perusahaan *</label>
            <input type="text" name="company_name"
                value="<?= esc(old('company_name')) ?>"
                maxlength="150" required>
        </div>

        <div class="form-group">
            <label>Nama Lengkap Owner *</label>
            <input type="text" name="name"
                value="<?= esc(old('name')) ?>"
                maxlength="100" required>
        </div>

        <div class="form-group">
            <label>Username *</label>
            <input type="text" name="username"
                value="<?= esc(old('username')) ?>"
                minlength="3" maxlength="50" required>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email"
                value="<?= esc(old('email')) ?>"
                maxlength="150" required>
        </div>

        <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password"
                minlength="8" maxlength="72" required>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password *</label>
            <input type="password" name="password_confirm"
                minlength="8" maxlength="72" required>
        </div>

        <button type="submit" class="btn">
            Daftar sebagai Owner
        </button>

    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="<?= site_url('login') ?>">Masuk sekarang</a>
    </div>
</div>

</body>
</html>
