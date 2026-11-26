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
        $error = "Username dan password harus diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id_user, nama_lengkap, password, role FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($hasil);

        $cocok = false;
        if ($user) {
            if (password_verify($password, $user["password"]) || $user["password"] === $password) {
                $cocok = true;
            }
        }

        if ($cocok) {
            $_SESSION["user_id"] = $user["id_user"];
            $_SESSION["user_name"] = $user["nama_lengkap"];
            $_SESSION["user_role"] = $user["role"];
            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sign In — PerpusKu</title>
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
      class="card shadow-sm border-0 rounded-4 p-5"
      style="width: 420px">
      <div class="text-center mb-4">
        <a href="index.php" class="text-decoration-none">
          <h1 class="fw-bold"><span class="text-dark">Perpus</span><span class="text-success">Ku</span></h1>
        </a>
        <small class="text-muted">Sign in untuk meminjam buku</small>
      </div>
      <?php if (isset($_GET["registered"])) { ?>
        <div class="alert alert-success py-2">Akun berhasil dibuat, silakan Sign In.</div>
      <?php } ?>
      <?php if ($error !== "") { ?>
        <div class="alert alert-danger py-2"><?= $error ?></div>
      <?php } ?>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" value="<?= $username ?>" autocomplete="off" />
      </div>
      <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" />
      </div>
      <button type="submit" class="btn btn-success w-100 fw-bold">Sign In</button>
      <p class="text-center mt-4 mb-0">
        Belum punya akun?
        <a href="register.php" class="text-success fw-bold text-decoration-none">Buat akun</a>
      </p>
    </form>
  </body>
</html>
