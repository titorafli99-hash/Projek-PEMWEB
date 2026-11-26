<?php
include "koneksi.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "petugas") {
    header("Location: index.php");
    exit;
}

$error = "";
$judul = "";
$pengarang = "";
$tahun = "";
$stok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = isset($_POST["judul_buku"]) ? trim($_POST["judul_buku"]) : "";
    $pengarang = isset($_POST["pengarang"]) ? trim($_POST["pengarang"]) : "";
    $tahun = isset($_POST["tahun_terbit"]) ? $_POST["tahun_terbit"] : "";
    $stok = isset($_POST["stok"]) ? $_POST["stok"] : "";

    if ($judul === "" || $pengarang === "" || $tahun === "" || $stok === "" || !is_numeric($tahun) || !is_numeric($stok) || (int) $stok < 0) {
        $error = "Lengkapi semua data buku dengan benar (stok tidak boleh negatif).";
    } else {
        $tahunInt = (int) $tahun;
        $stokInt = (int) $stok;
        $stmt = mysqli_prepare($conn, "INSERT INTO buku (judul_buku, pengarang, tahun_terbit, stok) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssii", $judul, $pengarang, $tahunInt, $stokInt);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: buku.php");
            exit;
        } else {
            $error = "Gagal menambah buku, coba lagi.";
        }
    }
}

$judulHalaman = "Tambah Buku";
include "header.php";
?>
<section>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="post" novalidate class="card border-0 shadow-sm rounded-4 p-4">
                    <h4 class="fw-bold mb-3 text-primary">Tambah Buku Baru</h4>
                    <?php if ($error !== "") { ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php } ?>
                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" name="judul_buku" class="form-control" value="<?= $judul ?>" autocomplete="off" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pengarang</label>
                        <input type="text" name="pengarang" class="form-control" value="<?= $pengarang ?>" autocomplete="off" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="<?= $tahun ?>" required />
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Jumlah Stok</label>
                        <input type="number" name="stok" class="form-control" min="0" value="<?= $stok ?>" required />
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="buku.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Buku</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include "footer.php"; ?>
