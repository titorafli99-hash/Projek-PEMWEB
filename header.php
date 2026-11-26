<?php
include_once "koneksi.php";

$telp_perpus  = "+62 000 0000 0000";
$email_perpus = "perpusku@email.com";

$halaman = basename($_SERVER["PHP_SELF"]);
$judulHalaman = isset($judulHalaman) ? $judulHalaman : "PerpusKu";
$isPetugas = isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "petugas";
$sudahLogin = isset($_SESSION["user_id"]);
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= $judulHalaman ?> — PerpusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>

<body class="bg-light">
<?php if ($isPetugas) { ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">PerpusKu (Petugas)</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $halaman === "dashboard.php" ? "active" : "" ?>" href="dashboard.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($halaman === "buku.php" || $halaman === "tambahBuku.php" || $halaman === "ubahBuku.php") ? "active" : "" ?>" href="buku.php">Kelola Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $halaman === "pesanan.php" ? "active" : "" ?>" href="pesanan.php">Pesanan Click &amp; Collect</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3 small">Halo, <strong><?= isset($_SESSION["user_name"]) ? $_SESSION["user_name"] : "" ?></strong></span>
                    <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin keluar?')">Keluar</a>
                </div>
            </div>
        </div>
    </nav>
<?php } else { ?>
    <div class="bg-success" style="height: 8px"></div>
    <header class="bg-white shadow-sm">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center py-3 gap-3">
                <a href="beranda.php" class="text-decoration-none me-lg-4">
                    <div class="fs-2 fw-bold lh-1">
                        <span class="text-dark">Perpus</span><span class="text-success">Ku</span>
                    </div>
                    <small class="text-muted">Layanan Perpustakaan</small>
                </a>
                <div class="flex-grow-1">
                    <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-2 small text-secondary">
                        <div>
                            <?= $telp_perpus ?>
                            <span class="mx-2">|</span>
                            <a href="mailto:<?= $email_perpus ?>" class="text-secondary text-decoration-none"><?= $email_perpus ?></a>
                        </div>
                        <div>
                            <?php if ($sudahLogin) { ?>
                                Halo, <strong><?= isset($_SESSION["user_name"]) ? $_SESSION["user_name"] : "" ?></strong>
                                <a href="logout.php" class="btn btn-outline-danger btn-sm ms-2 py-0"
                                    onclick="return confirm('Yakin ingin keluar?')">Keluar</a>
                            <?php } else { ?>
                                <a href="login.php" class="btn btn-success btn-sm fw-bold px-4">Sign In</a>
                            <?php } ?>
                        </div>
                    </div>
                    <nav class="d-flex flex-wrap pt-2">
                        <a href="beranda.php"
                            class="nav-link fw-bold text-uppercase px-3 <?= $halaman === "beranda.php" ? "text-success border-bottom border-3 border-success" : "text-dark" ?>">Beranda</a>
                        <a href="lihatBuku.php"
                            class="nav-link fw-bold text-uppercase px-3 <?= $halaman === "lihatBuku.php" ? "text-success border-bottom border-3 border-success" : "text-dark" ?>">Lihat Buku</a>
                        <a href="pinjamBuku.php"
                            class="nav-link fw-bold text-uppercase px-3 <?= $halaman === "pinjamBuku.php" ? "text-success border-bottom border-3 border-success" : "text-dark" ?>">Pinjam Buku</a>
                    </nav>
                </div>
            </div>
        </div>
    </header>
<?php } ?>
