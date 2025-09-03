<?php
session_start();
include 'koneksi/koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $kata_sandi = $_POST['kata_sandi'] ?? '';

    if ($email === '' || $kata_sandi === '') {
        $error = 'Email dan kata sandi wajib diisi!';
    } else {
        $stmt = $conn->prepare('SELECT id, nama, kata_sandi FROM Pendaki WHERE email = ? AND status = "aktif"');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $nama, $hash);
            $stmt->fetch();
            if (password_verify($kata_sandi, $hash)) {
                $_SESSION['pendaki_id'] = $id;
                $_SESSION['pendaki_nama'] = $nama;
                $_SESSION['pendaki_email'] = $email;
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Kata sandi salah!';
            }
        } else {
            $error = 'Email tidak ditemukan atau akun non-aktif!';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Pendaki</title>
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="#"><b>Login</b> Pendaki</a>
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Masuk untuk memulai sesi</p>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="kata_sandi" class="form-control" placeholder="Kata Sandi" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8"></div>
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Login</button>
          </div>
        </div>
      </form>
      <p class="mb-1">
        <a href="#">Lupa password?</a>
      </p>
      <p class="mb-0">
        <a href="register.php" class="text-center">Daftar akun baru</a>
      </p>
    </div>
  </div>
</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html> 