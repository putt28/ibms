<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | IBMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f3f6fb;
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            background: #fff;
            padding: 38px;
            border-radius: 18px;
            box-shadow: 0 8px 35px rgba(0,0,0,.07);
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            background: #e8f0ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-control {
            padding: 12px;
            border-radius: 9px;
        }

        .btn-login {
            background: #2563eb;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #1d4ed8;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="brand-icon">I</div>

        <h3 class="fw-bold mb-1">Welcome Back!</h3>

        <p class="text-secondary mb-4">
            Login ke Integrated Business Management System
        </p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('login') ?>" method="POST">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Username atau Email
                </label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username atau email"
                    value="<?= old('username') ?>"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-login w-100">
                Login
            </button>

            <div style="text-align: center; margin-top: 20px;">
                <p>
                    Belum punya akun?
                    <a href="<?= site_url('register') ?>"
                    style="color: #2563eb; font-weight: 600;">
                        Daftar sebagai Owner
                    </a>
                </p>
            </div>

        </form>

        <div class="text-center mt-4">
            <small class="text-secondary">
                © <?= date('Y') ?> IBMS. All Rights Reserved.
            </small>
        </div>

    </div>

</div>

</body>
</html>
