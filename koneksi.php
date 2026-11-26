<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = mysqli_connect("localhost", "root", "", "perpusku");
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

function statusPesanan($status)
{
    if ($status === "pending") {
        return ["label" => "Menunggu Disiapkan", "badge" => "bg-warning text-dark"];
    } elseif ($status === "siap_diambil") {
        return ["label" => "Siap Diambil di Meja", "badge" => "bg-info text-dark"];
    } elseif ($status === "dipinjam") {
        return ["label" => "Sedang Dipinjam", "badge" => "bg-primary"];
    } elseif ($status === "dikembalikan") {
        return ["label" => "Sudah Dikembalikan", "badge" => "bg-success"];
    } else {
        return ["label" => $status, "badge" => "bg-secondary"];
    }
}

function kartuBuku($b)
{
    $tersedia = (int) $b["stok"] > 0;
    ?>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold text-dark"><?= $b["judul_buku"] ?></h5>
                <p class="text-muted small mb-1">Pengarang: <?= $b["pengarang"] ?></p>
                <p class="text-muted small mb-2">Tahun: <?= $b["tahun_terbit"] ?></p>

                <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                    <span class="badge <?= $tersedia ? "bg-primary" : "bg-danger" ?>">
                        Stok: <?= $b["stok"] ?>
                    </span>

                    <?php if (!isset($_SESSION["user_id"])) { ?>
                        <a href="login.php" class="btn btn-outline-success btn-sm">Sign In untuk Pinjam</a>
                    <?php } elseif ($tersedia) { ?>
                        <form method="POST" action="pinjamBuku.php" class="d-inline">
                            <input type="hidden" name="id_buku" value="<?= $b["id_buku"] ?>">
                            <button type="submit" name="pinjam_buku" class="btn btn-success btn-sm"
                                onclick="return confirm('Pinjam buku ini untuk diambil di perpustakaan?')">
                                Pinjam Buku
                            </button>
                        </form>
                    <?php } else { ?>
                        <button class="btn btn-secondary btn-sm" disabled>Stok Habis</button>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <?php
}
