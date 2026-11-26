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

$hasil = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku ASC");

$judulHalaman = "Kelola Buku";
include "header.php";
?>
<section>
    <div class="container mt-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Kelola Data Buku</h4>
            <a href="tambahBuku.php" class="btn btn-primary btn-sm px-3">+ Tambah Buku</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Judul Buku</th>
                                <th>Pengarang</th>
                                <th>Tahun</th>
                                <th>Stok</th>
                                <th width="160" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $adaData = false;
                            while ($row = mysqli_fetch_assoc($hasil)) {
                                $adaData = true; ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row["judul_buku"] ?></td>
                                    <td><?= $row["pengarang"] ?></td>
                                    <td><?= $row["tahun_terbit"] ?></td>
                                    <td><?= $row["stok"] ?></td>
                                    <td class="text-center">
                                        <a href="ubahBuku.php?id=<?= $row["id_buku"] ?>" class="btn btn-warning btn-sm">Ubah</a>
                                        <a href="hapusBuku.php?id=<?= $row["id_buku"] ?>" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php }
                            if (!$adaData) { ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada data buku.</td>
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
