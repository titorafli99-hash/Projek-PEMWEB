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

$judulHalaman = "Dashboard Petugas";
include "header.php";
?>
<section>
    <div class="container mt-4">
        <div class="alert alert-info border-0 shadow-sm">
            <h5 class="alert-heading mb-1">Selamat Datang di Panel Petugas!</h5>
            <p class="mb-0 small">Gunakan menu di atas untuk mengelola koleksi buku dan pesanan.</p>
        </div>
    </div>
</section>
<?php include "footer.php"; ?>
