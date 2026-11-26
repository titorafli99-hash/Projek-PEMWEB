<?php
include "koneksi.php";

if (isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "petugas") {
    header("Location: dashboard.php");
} else {
    header("Location: beranda.php");
}
exit;
