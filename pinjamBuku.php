<?php
include "koneksi.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "petugas") {
    header("Location: index.php");
    exit;
}

$idUser = (int) $_SESSION["user_id"];

$pesan = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["pinjam_buku"])) {
    $idBuku = isset($_POST["id_buku"]) ? (int) $_POST["id_buku"] : 0;

    $stmt = mysqli_prepare($conn, "SELECT stok, judul_buku FROM buku WHERE id_buku = ?");
    mysqli_stmt_bind_param($stmt, "i", $idBuku);
    mysqli_stmt_execute($stmt);
    $buku = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($idBuku <= 0) {
        $error = "Pilih buku yang ingin dipinjam terlebih dahulu.";
    } elseif (!$buku) {
        $error = "Buku tidak ditemukan.";
    } elseif ((int) $buku["stok"] <= 0) {
        $error = "Maaf, stok buku sudah habis.";
    } else {
        $ins = mysqli_prepare($conn, "INSERT INTO peminjaman (id_user, id_buku, tanggal_pesan, status) VALUES (?, ?, NOW(), 'pending')");
        mysqli_stmt_bind_param($ins, "ii", $idUser, $idBuku);

        $upd = mysqli_prepare($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku = ? AND stok > 0");
        mysqli_stmt_bind_param($upd, "i", $idBuku);

        if (mysqli_stmt_execute($ins) && mysqli_stmt_execute($upd)) {
            $pesan = "Pengajuan peminjaman "" . $buku["judul_buku"] . "" berhasil. Silakan tunggu petugas menyiapkan buku!";
        } else {
            $error = "Gagal memproses peminjaman, coba lagi.";
        }
    }
}

$bukuTersedia = mysqli_query($conn, "SELECT id_buku, judul_buku, pengarang, stok FROM buku WHERE stok > 0 ORDER BY judul_buku ASC");

$stmt = mysqli_prepare(
    $conn,
    "SELECT p.id_peminjaman, p.tanggal_pesan, p.status, b.judul_buku, b.pengarang
     FROM peminjaman p
     INNER JOIN buku b ON p.id_buku = b.id_buku
     WHERE p.id_user = ?
     ORDER BY p.id_peminjaman DESC"
);
mysqli_stmt_bind_param($stmt, "i", $idUser);
mysqli_stmt_execute($stmt);
$hasilRiwayat = mysqli_stmt_get_result($stmt);

$judulHalaman = "Pinjam Buku";
include "header.php";
?>
<section>
    <div class="container mt-4 mb-5">
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <h5 class="alert-heading fw-bold mb-1">Cara Meminjam Buku</h5>
            <p class="mb-0 small">Ajukan peminjaman di sini, tunggu status jadi <strong>Siap Diambil di Meja</strong>, lalu datang langsung ke meja peminjaman perpustakaan.</p>
        </div>

        <?php if ($pesan !== "") { ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $pesan ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>

        <?php if ($error !== "") { ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>

        <div class="card border-0 shadow-sm mb-5">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Ajukan Peminjaman</h5>
                <form method="POST" action="pinjamBuku.php" class="row g-2">
                    <div class="col-md-9">
                        <select name="id_buku" class="form-select">
                            <option value="0">-- Pilih buku yang ingin dipinjam --</option>
                            <?php while ($b = mysqli_fetch_assoc($bukuTersedia)) { ?>
                                <option value="<?= $b["id_buku"] ?>">
                                    <?= $b["judul_buku"] ?> — <?= $b["pengarang"] ?> (stok <?= $b["stok"] ?>)
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" name="pinjam_buku" class="btn btn-success fw-bold"
                            onclick="return confirm('Pinjam buku ini untuk diambil di perpustakaan?')">
                            Pinjam Buku
                        </button>
                    </div>
                </form>
                <small class="text-muted d-block mt-2">
                    Ingin melihat koleksi dulu? <a href="lihatBuku.php" class="text-success fw-bold text-decoration-none">Lihat Buku</a>
                </small>
            </div>
        </div>

        <h4 class="fw-bold mb-3">Peminjaman Saya</h4>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-success">
                            <tr>
                                <th width="5%">No</th>
                                <th>Judul Buku</th>
                                <th>Tanggal Pengajuan</th>
                                <th width="22%">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $adaRiwayat = false;
                            while ($r = mysqli_fetch_assoc($hasilRiwayat)) {
                                $adaRiwayat = true;
                                $st = statusPesanan($r["status"]); ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <strong><?= $r["judul_buku"] ?></strong><br>
                                        <small class="text-muted"><?= $r["pengarang"] ?></small>
                                    </td>
                                    <td><?= $r["tanggal_pesan"] ?></td>
                                    <td><span class="badge <?= $st["badge"] ?>"><?= $st["label"] ?></span></td>
                                </tr>
                            <?php }
                            if (!$adaRiwayat) { ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Kamu belum pernah meminjam buku.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include "footer.php"; ?>
