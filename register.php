<?php
include "koneksi.php";

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if ($username === "" || $password === "") {
        $error = "Semua kolom harus diisi.";
    } elseif (strlen($username) < 3 || strlen($username) > 30) {
        $error = "Username harus 3 sampai 30 karakter.";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id_user FROM users WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);
        $hasilCek = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasilCek) > 0) {
            $error = "Username sudah digunakan.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "pengunjung";
            $ins = mysqli_prepare($conn, "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, "ssss", $username, $hash, $username, $role);
            if (mysqli_stmt_execute($ins)) {
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Gagal membuat akun, coba lagi.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Buat Akun — PerpusKu</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous" />
  </head>
  <body
    class="bg-light d-flex justify-content-center align-items-center"
    style="min-height: 100vh">
    <form method="post" novalidate
      class="card shadow-sm border-0 rounded-4 p-5 my-4"
      style="width: 460px">
      <div class="text-center mb-4">
        <a href="index.php" class="text-decoration-none">
          <h1 class="fw-bold"><span class="text-dark">Perpus</span><span class="text-success">Ku</span></h1>
        </a>
        <small class="text-muted">Buat akun pengunjung</small>
      </div>
      <?php if ($error !== "") { ?>
        <div class="alert alert-danger py-2"><?= $error ?></div>
      <?php } ?>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" value="<?= $username ?>" autocomplete="off" />
      </div>
      <div class="mb-4">
        <label class="form-label">Kata Sandi</label>
        <input type="password" name="password" class="form-control" />
      </div>
      <button type="submit" class="btn btn-success w-100 fw-bold">Buat Akun</button>
      <p class="text-center mt-4 mb-0">
        Sudah punya akun?
        <a href="login.php" class="text-success fw-bold text-decoration-none">Sign In</a>
      </p>
    </form>
  </body>
</html>
