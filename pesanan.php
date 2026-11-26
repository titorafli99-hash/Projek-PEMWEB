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

$notif = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ubah_status"])) {
    $idPeminjaman = isset($_POST["id_peminjaman"]) ? (int) $_POST["id_peminjaman"] : 0;
    $aksi = isset($_POST["aksi"]) ? $_POST["aksi"] : "";

    $stmt = mysqli_prepare($conn, "SELECT id_buku, status FROM peminjaman WHERE id_peminjaman = ?");
    mysqli_stmt_bind_param($stmt, "i", $idPeminjaman);
    mysqli_stmt_execute($stmt);
    $pinjam = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($pinjam) {
        $idBuku = (int) $pinjam["id_buku"];
        $statusLama = $pinjam["status"];
        $statusBaru = "";

        if ($aksi === "siapkan" && $statusLama === "pending") {
            $statusBaru = "siap_diambil";
            $notif = "Status pesanan diubah menjadi Siap Diambil.";
        } elseif ($aksi === "pinjamkan" && $statusLama === "siap_diambil") {
            $statusBaru = "dipinjam";
            $notif = "Buku telah diserahkan ke pengunjung (Sedang Dipinjam).";
        } elseif ($aksi === "kembalikan" && $statusLama === "dipinjam") {
            $statusBaru = "dikembalikan";
            $notif = "Buku telah dikembalikan dan stok bertambah +1.";
        }

        if ($statusBaru !== "") {
            $upd = mysqli_prepare($conn, "UPDATE peminjaman SET status = ? WHERE id_peminjaman = ?");
            mysqli_stmt_bind_param($upd, "si", $statusBaru, $idPeminjaman);
            mysqli_stmt_execute($upd);

            if ($statusBaru === "dikembalikan") {
                $updStok = mysqli_prepare($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku = ?");
                mysqli_stmt_bind_param($updStok, "i", $idBuku);
                mysqli_stmt_execute($updStok);
            }
        }
    }
}

$hasil = mysqli_query(
    $conn,
    "SELECT p.id_peminjaman, p.tanggal_pesan, p.status, u.nama_lengkap, b.judul_buku, b.stok
     FROM peminjaman p
     INNER JOIN users u ON p.id_user = u.id_user
     INNER JOIN buku b ON p.id_buku = b.id_buku
     ORDER BY p.id_peminjaman DESC"
);

$judulHalaman = "Kelola Pesanan";
include "header.php";
?>
<section>
    <div class="container mt-4 mb-5">
        <h4 class="fw-bold mb-3">Daftar Pesanan Click &amp; Collect</h4>

        <?php if ($notif !== "") { ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $notif ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%">No</th>
                                <th>Pengunjung</th>
                                <th>Judul Buku</th>
                                <th>Waktu Pesan</th>
                                <th>Status</th>
                                <th width="22%" class="text-center">Aksi Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $adaData = false;
                            while ($row = mysqli_fetch_assoc($hasil)) {
                                $adaData = true;
                                $st = statusPesanan($row["status"]); ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row["nama_lengkap"] ?></td>
                                    <td>
                                        <?= $row["judul_buku"] ?><br>
                                        <small class="text-muted">Sisa stok saat ini: <?= $row["stok"] ?></small>
                                    </td>
                                    <td><?= $row["tanggal_pesan"] ?></td>
                                    <td><span class="badge <?= $st["badge"] ?>"><?= $st["label"] ?></span></td>
                                    <td class="text-center">
                                        <form method="post" action="pesanan.php" class="d-inline">
                                            <input type="hidden" name="id_peminjaman" value="<?= $row["id_peminjaman"] ?>">
                                            <?php if ($row["status"] === "pending") { ?>
                                                <input type="hidden" name="aksi" value="siapkan">
                                                <button type="submit" name="ubah_status" class="btn btn-info btn-sm">Tandai Siap Diambil</button>
                                            <?php } elseif ($row["status"] === "siap_diambil") { ?>
                                                <input type="hidden" name="aksi" value="pinjamkan">
                                                <button type="submit" name="ubah_status" class="btn btn-primary btn-sm">Serahkan Buku</button>
                                            <?php } elseif ($row["status"] === "dipinjam") { ?>
                                                <input type="hidden" name="aksi" value="kembalikan">
                                                <button type="submit" name="ubah_status" class="btn btn-success btn-sm">Konfirmasi Kembali</button>
                                            <?php } else { ?>
                                                <span class="text-muted small">Selesai</span>
                                            <?php } ?>
                                        </form>
                                    </td>
                                </tr>
                            <?php }
                            if (!$adaData) { ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Belum ada pesanan masuk.</td>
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
