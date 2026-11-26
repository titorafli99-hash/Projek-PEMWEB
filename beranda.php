<?php
include "koneksi.php";

if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "petugas") {
    header("Location: dashboard.php");
    exit;
}

$bukuPilihan = [
    [
        "judul"     => "Laskar Pelangi",
        "pengarang" => "Andrea Hirata",
        "tahun"     => 2005,
        "genre"     => "Novel",
        "sinopsis"  => "Kisah sepuluh anak di sebuah sekolah dasar sederhana di Belitung yang tetap semangat belajar meski serba kekurangan, bersama guru-guru yang tulus mengajar.",
    ],
    [
        "judul"     => "Bumi Manusia",
        "pengarang" => "Pramoedya Ananta Toer",
        "tahun"     => 1980,
        "genre"     => "Novel Sejarah",
        "sinopsis"  => "Novel pertama Tetralogi Buru tentang Minke, pemuda pribumi terpelajar di masa kolonial Belanda, yang berhadapan dengan ketidakadilan dan jatuh cinta pada Annelies.",
    ],
    [
        "judul"     => "Atomic Habits",
        "pengarang" => "James Clear",
        "tahun"     => 2018,
        "genre"     => "Pengembangan Diri",
        "sinopsis"  => "Panduan membangun kebiasaan baik dan meninggalkan kebiasaan buruk lewat perubahan kecil yang dilakukan terus-menerus hingga hasilnya terasa besar.",
    ],
];

$judulHalaman = "Beranda";
include "header.php";
?>
<section>
    <div id="heroPerpusku" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="d-flex flex-column justify-content-center align-items-center text-center px-5"
                    style="min-height: 460px; padding-bottom: 110px; background: linear-gradient(135deg, #0b3d2e, #1f7a52)">
                    <h1 class="fw-bold display-4" style="color: #c6f000">SELAMAT DATANG DI PERPUSKU</h1>
                    <p class="fs-4 text-light mb-0">Temukan dan pinjam buku favoritmu dari mana saja</p>
                </div>
            </div>
            <div class="carousel-item">
                <div class="d-flex flex-column justify-content-center align-items-center text-center px-5"
                    style="min-height: 460px; padding-bottom: 110px; background: linear-gradient(135deg, #123a5e, #1f6f9a)">
                    <h1 class="fw-bold display-4" style="color: #c6f000">PINJAM BUKU TANPA ANTRE</h1>
                    <p class="fs-4 text-light mb-0">Ajukan online, ambil langsung di meja perpustakaan</p>
                </div>
            </div>
            <div class="carousel-item">
                <div class="d-flex flex-column justify-content-center align-items-center text-center px-5"
                    style="min-height: 460px; padding-bottom: 110px; background: linear-gradient(135deg, #3b2a14, #8a5a24)">
                    <h1 class="fw-bold display-4" style="color: #c6f000">KOLEKSI BUKU LENGKAP</h1>
                    <p class="fs-4 text-light mb-0">Cari berdasarkan judul atau pengarang</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroPerpusku" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Sebelumnya</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroPerpusku" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Berikutnya</span>
        </button>
    </div>
</section>

<section>
    <div class="container" style="margin-top: -90px; position: relative; z-index: 2">
        <div class="card border-0 shadow rounded-4 text-center p-4 p-lg-5">
            <h2 class="fw-bold display-6">
                <span class="text-dark">Perpus</span><span class="text-success">Ku</span>
            </h2>
            <p class="text-secondary fst-italic">pinjam buku jadi mudah!</p>
            <p class="mx-auto mb-4" style="max-width: 760px">
                PerpusKu adalah layanan perpustakaan online untuk melihat koleksi buku dan mengajukan peminjaman
                dari mana saja. Pilih bukumu, ajukan peminjaman, tunggu petugas menyiapkannya, lalu ambil
                langsung di meja perpustakaan.
            </p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="lihatBuku.php" class="btn btn-success fw-bold px-4">Lihat Buku</a>
                <a href="pinjamBuku.php" class="btn btn-outline-success fw-bold px-4">Pinjam Buku</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Buku <span class="text-success">Pilihan</span></h2>
            <p class="text-muted">Tiga bacaan yang layak dicoba.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($bukuPilihan as $b) { ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-success"><?= $b["genre"] ?></span>
                            </div>
                            <h5 class="card-title fw-bold text-dark"><?= $b["judul"] ?></h5>
                            <p class="text-muted small mb-3"><?= $b["pengarang"] ?> • <?= $b["tahun"] ?></p>
                            <p class="small mb-4"><?= $b["sinopsis"] ?></p>
                            <a href="lihatBuku.php?q=<?= urlencode($b["judul"]) ?>"
                                class="btn btn-outline-success btn-sm mt-auto align-self-start">
                                Cek di Koleksi
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="text-center mt-4">
            <a href="lihatBuku.php" class="btn btn-outline-dark px-4">Lihat Semua Buku →</a>
        </div>
    </div>
</section>
<?php include "footer.php"; ?>
