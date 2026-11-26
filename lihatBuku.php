<?php
include "koneksi.php";

if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "petugas") {
    header("Location: dashboard.php");
    exit;
}

$q = isset($_GET["q"]) ? trim($_GET["q"]) : "";

$sql = "SELECT * FROM buku";
if ($q !== "") {
    $sql .= " WHERE judul_buku LIKE ? OR pengarang LIKE ?";
}
$sql .= " ORDER BY id_buku DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($q !== "") {
    $like = "%" . $q . "%";
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$judulHalaman = "Lihat Buku";
include "header.php";
?>
<section>
    <div class="container mt-4 mb-5">
        <div class="row justify-content-between align-items-center mb-4">
            <div class="col-md-5">
                <h4 class="fw-bold mb-2 mb-md-0">Koleksi Buku</h4>
            </div>
            <div class="col-md-7">
                <form method="GET" action="lihatBuku.php" class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="Cari judul atau pengarang..." value="<?= $q ?>">
                    <button type="submit" class="btn btn-success">Cari</button>
                    <?php if ($q !== "") { ?>
                        <a href="lihatBuku.php" class="btn btn-outline-secondary">Reset</a>
                    <?php } ?>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <?php
            $adaData = false;
            while ($b = mysqli_fetch_assoc($hasil)) {
                $adaData = true;
                kartuBuku($b);
            }
            if (!$adaData) { ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">Buku yang dicari tidak ditemukan.</div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php include "footer.php"; ?>
