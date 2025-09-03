<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
include '../koneksi/koneksi.php';
include 'includes/header.php';
include '../includes/navbar.php';
include 'includes/sidebar.php';

$admin_id = $_SESSION['admin_id'];
$success = $error = '';

// Handle form submission for profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $kata_sandi_baru = $_POST['kata_sandi_baru'];

    if (empty($nama) || empty($email)) {
        $error = "Nama dan Email wajib diisi.";
    } else {
        // Cek jika email diganti, pastikan unik
        $stmt_check_email = $conn->prepare("SELECT id FROM Admin WHERE email = ? AND id != ?");
        $stmt_check_email->bind_param("si", $email, $admin_id);
        $stmt_check_email->execute();
        $stmt_check_email->store_result();
        if ($stmt_check_email->num_rows > 0) {
            $error = "Email sudah digunakan oleh admin lain.";
        } else {
            $sql = "UPDATE Admin SET nama = ?, email = ?";
            $params = [$nama, $email];
            $types = "ss";
            if (!empty($kata_sandi_baru)) {
                $hash_baru = password_hash($kata_sandi_baru, PASSWORD_DEFAULT);
                $sql .= ", kata_sandi = ?";
                $params[] = $hash_baru;
                $types .= "s";
            }
            $sql .= " WHERE id = ?";
            $params[] = $admin_id;
            $types .= "i";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            if ($stmt->execute()) {
                $success = "Profil admin berhasil diperbarui!";
                $_SESSION['admin_nama'] = $nama;
            } else {
                $error = "Gagal memperbarui profil: " . $conn->error;
            }
            $stmt->close();
        }
        $stmt_check_email->close();
    }
}

// Ambil data terbaru dari DB untuk ditampilkan
$admin = [
    'nama' => '',
    'email' => ''
];
$stmt = $conn->prepare("SELECT nama, email FROM Admin WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $admin = $row;
    }
    $stmt->close();
}
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Profile Admin</h1>
        </div>
      </div>
    </div>
  </section>
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-8">
          <div class="card">
            <div class="card-header p-2">
              <ul class="nav nav-pills">
                <li class="nav-item"><span class="nav-link active">Settings</span></li>
              </ul>
            </div>
            <div class="card-body">
              <div class="tab-content">
                <div class="active tab-pane" id="settings">
                  <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                  <?php elseif ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                  <?php endif; ?>
                  <form class="form-horizontal" method="POST">
                    <div class="form-group row">
                      <label for="inputName" class="col-sm-2 col-form-label">Nama</label>
                      <div class="col-sm-10">
                        <input type="text" name="nama" class="form-control" id="inputName" placeholder="Nama" value="<?php echo htmlspecialchars($admin['nama']); ?>" required>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                      <div class="col-sm-10">
                        <input type="email" name="email" class="form-control" id="inputEmail" placeholder="Email" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                      </div>
                    </div>
                    <hr>
                    <p class="text-muted">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                    <div class="form-group row">
                      <label for="inputKataSandiBaru" class="col-sm-2 col-form-label">Kata Sandi Baru</label>
                      <div class="col-sm-10">
                        <input type="password" name="kata_sandi_baru" class="form-control" id="inputKataSandiBaru" placeholder="Kata Sandi Baru">
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="offset-sm-2 col-sm-10">
                        <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php include 'includes/footer.php'; ?> 