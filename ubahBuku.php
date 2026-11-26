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

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM buku WHERE id_buku = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$buku = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$buku) {
    header("Location: buku.php");
    exit;
}

$error = "";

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
        $upd = mysqli_prepare($conn, "UPDATE buku SET judul_buku = ?, pengarang = ?, tahun_terbit = ?, stok = ? WHERE id_buku = ?");
        mysqli_stmt_bind_param($upd, "ssiii", $judul, $pengarang, $tahunInt, $stokInt, $id);
        if (mysqli_stmt_execute($upd)) {
            header("Location: buku.php");
            exit;
        } else {
            $error = "Gagal mengubah data buku, coba lagi.";
        }
    }

    $buku["judul_buku"] = $judul;
    $buku["pengarang"] = $pengarang;
    $buku["tahun_terbit"] = $tahun;
    $buku["stok"] = $stok;
}

$judulHalaman = "Ubah Buku";
include "header.php";
?>
<section>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="post" action="ubahBuku.php?id=<?= $id ?>" novalidate class="card border-0 shadow-sm rounded-4 p-4">
                    <h4 class="fw-bold mb-3 text-primary">Ubah Data Buku</h4>
                    <?php if ($error !== "") { ?>
                        <div class="alert alert-danger py-2"><?= $error ?></div>
                    <?php } ?>
                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" name="judul_buku" class="form-control" value="<?= $buku["judul_buku"] ?>" autocomplete="off" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pengarang</label>
                        <input type="text" name="pengarang" class="form-control" value="<?= $buku["pengarang"] ?>" autocomplete="off" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="<?= $buku["tahun_terbit"] ?>" required />
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Jumlah Stok</label>
                        <input type="number" name="stok" class="form-control" min="0" value="<?= $buku["stok"] ?>" required />
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="buku.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include "footer.php"; ?>
