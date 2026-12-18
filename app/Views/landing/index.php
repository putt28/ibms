<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>IBMS | Integrated Business Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        :root {
            --navy: #102451;
            --blue: #2563eb;
            --light: #f4f7fc;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1e293b;
            background: white;
        }

        .navbar {
            background: var(--navy);
            padding: 18px 0;
        }

        .navbar-brand {
            color: white !important;
            font-size: 26px;
            font-weight: 800;
        }

        .nav-link {
            color: #dbeafe !important;
            margin-left: 20px;
        }

        .nav-link:hover {
            color: white !important;
        }

        .hero {
            background: linear-gradient(
                135deg,
                #102451 0%,
                #173777 60%,
                #2563eb 100%
            );
            color: white;
            padding: 115px 0 130px;
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 62px);
            font-weight: 800;
            line-height: 1.15;
        }

        .hero p {
            font-size: 18px;
            color: #dbeafe;
            max-width: 650px;
            line-height: 1.8;
        }

        .hero-badge {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            padding: 9px 17px;
            border-radius: 30px;
            display: inline-block;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .btn-main {
            background: #fff;
            color: var(--navy);
            border-radius: 10px;
            padding: 14px 28px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
        }

        .btn-main:hover {
            background: #dbeafe;
            color: var(--navy);
        }

        .btn-outline-hero {
            border: 1px solid rgba(255,255,255,.6);
            border-radius: 10px;
            color: white;
            padding: 14px 28px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        .btn-outline-hero:hover {
            color: var(--navy);
            background: white;
        }

        .hero-visual {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 25px 50px rgba(0,0,0,.15);
        }

        .visual-card {
            background: white;
            color: #1e293b;
            padding: 20px;
            border-radius: 13px;
            margin-bottom: 12px;
        }

        .visual-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: var(--blue);
            border-radius: 11px;
            font-size: 22px;
        }

        .section {
            padding: 90px 0;
        }

        .section-title {
            font-size: 36px;
            font-weight: 800;
            color: var(--navy);
        }

        .section-desc {
            max-width: 650px;
            margin: 15px auto 45px;
            color: #64748b;
            line-height: 1.8;
        }

        .feature-card {
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 30px;
            background: white;
            height: 100%;
            transition: .2s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,.07);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #eff6ff;
            color: var(--blue);
            font-size: 28px;
            margin-bottom: 22px;
        }

        .feature-card h5 {
            font-weight: 700;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .about {
            background: var(--light);
        }

        .about-point {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 20px;
        }

        .about-point i {
            color: #16a34a;
            font-size: 23px;
        }

        .cta {
            background: var(--navy);
            color: white;
            border-radius: 25px;
            padding: 65px 25px;
            text-align: center;
        }

        .cta h2 {
            font-weight: 800;
        }

        footer {
            background: #0b1735;
            color: #cbd5e1;
            padding: 28px 0;
        }

        @media (max-width: 991px) {
            .hero {
                padding: 75px 0;
            }

            .hero-visual {
                margin-top: 35px;
            }

            .section {
                padding: 65px 0;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">

        <a class="navbar-brand" href="<?= site_url('/') ?>">
            <i class="bi bi-buildings"></i> IBMS.
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse"
             id="navbarMenu">

            <div class="navbar-nav ms-auto align-items-lg-center">

                <a class="nav-link" href="#home">
                    Beranda
                </a>

                <a href="#demo"
                class="btn-outline-hero">
                    <i class="bi bi-play-circle"></i>
                    Jelajahi Demo Fitur
                </a>

                <a class="nav-link" href="#about">
                    Tentang
                </a>

            </div>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero" id="home">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-7">

                <div class="hero-badge">
                    <i class="bi bi-stars"></i>
                    Integrated Business Management System
                </div>

                <h1>
                    Kelola Bisnis Lebih Mudah
                    <span style="color:#93c5fd;">
                        dalam Satu Sistem.
                    </span>
                </h1>

                <p class="mt-4">
                    IBMS membantu mengintegrasikan
                    pengelolaan persediaan, pembelian,
                    penjualan, keuangan, karyawan,
                    absensi, dan penggajian melalui
                    satu platform manajemen.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <a href="<?= site_url('login') ?>"
                       class="btn-main">
                        Masuk ke Sistem
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="#features"
                       class="btn-outline-hero">
                        Jelajahi Fitur
                    </a>

                </div>

            </div>

            <div class="col-lg-5">
                <div class="hero-visual">

                    <div class="d-flex justify-content-between
                                align-items-center mb-4">
                        <strong>
                            <i class="bi bi-grid"></i>
                            Business Overview
                        </strong>

                        <span class="badge bg-success">
                            Integrated
                        </span>
                    </div>

                    <div class="visual-card d-flex gap-3 align-items-center">
                        <div class="visual-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div>
                            <strong>Inventory</strong>
                            <div class="text-secondary small">
                                Kelola produk dan persediaan
                            </div>
                        </div>
                    </div>

                    <div class="visual-card d-flex gap-3 align-items-center">
                        <div class="visual-icon">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <div>
                            <strong>Purchasing & Sales</strong>
                            <div class="text-secondary small">
                                Pantau pembelian dan penjualan
                            </div>
                        </div>
                    </div>

                    <div class="visual-card d-flex gap-3 align-items-center">
                        <div class="visual-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <strong>HR & Payroll</strong>
                            <div class="text-secondary small">
                                Kelola karyawan dan penggajian
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="section" id="features">
    <div class="container">

        <div class="text-center">
            <h2 class="section-title">
                Fitur Utama IBMS
            </h2>

            <p class="section-desc">
                Modul-modul terintegrasi untuk
                membantu perusahaan mengelola
                kegiatan operasional secara efisien.
            </p>
        </div>

        <?php
        $features = [
            [
                'icon' => 'bi-box-seam',
                'title' => 'Inventory Management',
                'desc' => 'Kelola produk, kategori, satuan, stok, dan nilai persediaan.'
            ],
            [
                'icon' => 'bi-cart-check',
                'title' => 'Purchasing',
                'desc' => 'Kelola supplier, purchase order, dan penerimaan barang.'
            ],
            [
                'icon' => 'bi-graph-up-arrow',
                'title' => 'Sales',
                'desc' => 'Catat transaksi penjualan, pembayaran, dan piutang pelanggan.'
            ],
            [
                'icon' => 'bi-wallet2',
                'title' => 'Finance',
                'desc' => 'Mendukung pengelolaan informasi keuangan perusahaan.'
            ],
            [
                'icon' => 'bi-calendar-check',
                'title' => 'Attendance',
                'desc' => 'Catat kehadiran, jam masuk, dan jam pulang karyawan.'
            ],
            [
                'icon' => 'bi-file-earmark-text',
                'title' => 'Payroll',
                'desc' => 'Kelola penggajian dan slip gaji berdasarkan hak akses.'
            ]
        ];
        ?>

        <div class="row g-4">

            <?php foreach ($features as $feature): ?>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">

                        <div class="feature-icon">
                            <i class="bi <?= esc($feature['icon']) ?>"></i>
                        </div>

                        <h5>
                            <?= esc($feature['title']) ?>
                        </h5>

                        <p>
                            <?= esc($feature['desc']) ?>
                        </p>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>


<!-- DEMO INTERAKTIF IBMS -->
<section class="section" id="demo"
         style="background:#f4f7fc;">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">
                Jelajahi Demo Fitur IBMS
            </h2>

            <p class="section-desc">
                Pilih salah satu modul untuk melihat
                contoh tampilan dan cara penggunaannya.
                Seluruh data merupakan simulasi.
            </p>
        </div>

        <div class="row g-4">

            <!-- MENU DEMO -->
            <div class="col-lg-4">

                <div class="bg-white rounded-4 p-3 shadow-sm">

                    <h5 class="fw-bold p-2">
                        Pilih Modul
                    </h5>

                    <div class="list-group" id="demoMenu">

                        <button type="button"
                                class="list-group-item list-group-item-action active"
                                data-demo="inventory">
                            <i class="bi bi-box-seam me-2"></i>
                            Inventory
                        </button>

                        <button type="button"
                                class="list-group-item list-group-item-action"
                                data-demo="purchasing">
                            <i class="bi bi-cart-check me-2"></i>
                            Purchasing
                        </button>

                        <button type="button"
                                class="list-group-item list-group-item-action"
                                data-demo="sales">
                            <i class="bi bi-graph-up-arrow me-2"></i>
                            Sales
                        </button>

                        <button type="button"
                                class="list-group-item list-group-item-action"
                                data-demo="finance">
                            <i class="bi bi-wallet2 me-2"></i>
                            Finance
                        </button>

                        <button type="button"
                                class="list-group-item list-group-item-action"
                                data-demo="attendance">
                            <i class="bi bi-calendar-check me-2"></i>
                            Attendance
                        </button>

                        <button type="button"
                                class="list-group-item list-group-item-action"
                                data-demo="payroll">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            Payroll
                        </button>

                    </div>

                </div>

            </div>

            <!-- PREVIEW -->
            <div class="col-lg-8">

                <div class="bg-white rounded-4 p-4 shadow-sm h-100">

                    <div class="d-flex justify-content-between
                                align-items-center flex-wrap gap-2 mb-3">

                        <h4 class="fw-bold mb-0" id="demoTitle">
                            Inventory Management
                        </h4>

                        <span class="badge bg-primary">
                            Simulasi
                        </span>

                    </div>

                    <p class="text-secondary" id="demoDesc">
                        Pantau persediaan dan status stok.
                    </p>

                    <div class="table-responsive mt-4">

                        <table class="table table-bordered
                                      table-hover align-middle">

                            <thead class="table-light">
                                <tr id="demoHead"></tr>
                            </thead>

                            <tbody id="demoBody"></tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<script>
const demoData = {
    inventory: {
        title: "Inventory Management",
        desc: "Mengelola produk, stok, dan status persediaan.",
        headers: ["Nama Produk", "Stok", "Status"],
        rows: [
            ["Laptop Kantor", "12 unit", "Tersedia"],
            ["Mouse Wireless", "3 unit", "Stok Menipis"],
            ["Keyboard", "20 unit", "Tersedia"]
        ]
    },

    purchasing: {
        title: "Purchasing Management",
        desc: "Memantau pemesanan dan penerimaan barang.",
        headers: ["Nomor PO", "Supplier", "Status"],
        rows: [
            ["PO-DEMO-001", "Supplier A", "Diterima"],
            ["PO-DEMO-002", "Supplier B", "Dipesan"],
            ["PO-DEMO-003", "Supplier C", "Draft"]
        ]
    },

    sales: {
        title: "Sales Management",
        desc: "Memantau transaksi penjualan dan pembayaran.",
        headers: ["Invoice", "Total", "Pembayaran"],
        rows: [
            ["INV-DEMO-001", "Rp3.500.000", "Lunas"],
            ["INV-DEMO-002", "Rp2.000.000", "Sebagian"],
            ["INV-DEMO-003", "Rp1.250.000", "Belum Dibayar"]
        ]
    },

    finance: {
        title: "Finance",
        desc: "Contoh ringkasan informasi keuangan.",
        headers: ["Kategori", "Nominal", "Keterangan"],
        rows: [
            ["Pemasukan", "Rp15.000.000", "Penjualan"],
            ["Pengeluaran", "Rp5.000.000", "Operasional"],
            ["Selisih", "Rp10.000.000", "Simulasi"]
        ]
    },

    attendance: {
        title: "Attendance Management",
        desc: "Karyawan melakukan absen masuk dan pulang.",
        headers: ["Karyawan", "Jam Masuk", "Jam Pulang"],
        rows: [
            ["Karyawan A", "07:58", "17:02"],
            ["Karyawan B", "08:10", "17:15"],
            ["Karyawan C", "08:03", "-"]
        ]
    },

    payroll: {
        title: "Payroll Management",
        desc: "Contoh rekap penggajian dan slip karyawan.",
        headers: ["Periode", "Gaji Bersih", "Status"],
        rows: [
            ["September 2026", "Rp5.000.000", "Final"],
            ["Oktober 2026", "Rp5.150.000", "Final"],
            ["November 2026", "Rp5.200.000", "Draft"]
        ]
    }
};

function showDemo(key) {
    const data = demoData[key];

    if (!data) return;

    document.getElementById("demoTitle").textContent =
        data.title;

    document.getElementById("demoDesc").textContent =
        data.desc;

    const head = document.getElementById("demoHead");
    const body = document.getElementById("demoBody");

    head.replaceChildren();
    body.replaceChildren();

    data.headers.forEach(header => {
        const th = document.createElement("th");
        th.textContent = header;
        head.appendChild(th);
    });

    data.rows.forEach(row => {
        const tr = document.createElement("tr");

        row.forEach(cell => {
            const td = document.createElement("td");
            td.textContent = cell;
            tr.appendChild(td);
        });

        body.appendChild(tr);
    });
}

document.querySelectorAll("#demoMenu button").forEach(button => {

    button.addEventListener("click", function () {

        document.querySelectorAll("#demoMenu button")
            .forEach(item => {
                item.classList.remove("active");
            });

        this.classList.add("active");

        showDemo(this.dataset.demo);

    });

});

showDemo("inventory");
</script>

<!-- ABOUT -->
<section class="section about" id="about">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <h2 class="section-title">
                    Mengapa Menggunakan IBMS?
                </h2>

                <p class="text-secondary mt-4"
                   style="line-height:1.9;">
                    IBMS dirancang untuk membantu
                    proses bisnis yang sebelumnya
                    dikelola melalui berbagai
                    pencatatan terpisah menjadi
                    lebih terpusat, terstruktur,
                    dan mudah dipantau.
                </p>

                <div class="about-point">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>
                        <strong>Sistem Terintegrasi</strong>
                        <p class="text-secondary">
                            Modul operasional berada
                            dalam satu aplikasi.
                        </p>
                    </div>
                </div>

                <div class="about-point">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>
                        <strong>Akses Berdasarkan Role</strong>
                        <p class="text-secondary">
                            Setiap pengguna memiliki
                            hak akses sesuai tugasnya.
                        </p>
                    </div>
                </div>

                <div class="about-point">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>
                        <strong>Informasi Terpusat</strong>
                        <p class="text-secondary">
                            Data operasional dapat
                            dipantau melalui Dashboard.
                        </p>
                    </div>
                </div>

            </div>

            <div class="col-lg-6">

                <div class="bg-white rounded-4 shadow-sm p-5 text-center">

                    <i class="bi bi-diagram-3-fill"
                       style="font-size:85px;color:#2563eb;">
                    </i>

                    <h4 class="fw-bold mt-4">
                        Satu Platform untuk Operasional Bisnis
                    </h4>

                    <p class="text-secondary">
                        Hubungkan proses manajemen
                        gudang, transaksi, dan sumber
                        daya manusia dalam satu sistem.
                    </p>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <strong>
                <i class="bi bi-buildings"></i> IBMS.
            </strong>

            <span>
                &copy; <?= date('Y') ?>
                Integrated Business Management System
            </span>

        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
