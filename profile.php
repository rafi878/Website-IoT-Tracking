<?php
session_start();
if (!isset($_SESSION['pendaki_id'])) {
    header('Location: login.php');
    exit;
}
include 'koneksi/koneksi.php';

$pendaki_id = $_SESSION['pendaki_id'];
$success = $error = '';

// Handle form submission for profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $nomor_hp = trim($_POST['nomor_hp']);
    $alamat = trim($_POST['alamat']);
    $tanggal_lahir = trim($_POST['tanggal_lahir']);
    $kata_sandi_baru = $_POST['kata_sandi_baru'];

    if (empty($nama) || empty($email)) {
        $error = "Nama dan Email wajib diisi.";
    } else {
        $stmt_check_email = $conn->prepare("SELECT id FROM Pendaki WHERE email = ? AND id != ?");
        $stmt_check_email->bind_param("si", $email, $pendaki_id);
        $stmt_check_email->execute();
        $stmt_check_email->store_result();

        if ($stmt_check_email->num_rows > 0) {
            $error = "Email sudah digunakan oleh pendaki lain.";
        } else {
            $sql = "UPDATE Pendaki SET nama = ?, email = ?, nomor_hp = ?, alamat = ?, tanggal_lahir = ?";
            $params = [$nama, $email, $nomor_hp, $alamat, $tanggal_lahir];
            $types = "sssss";
            if (!empty($kata_sandi_baru)) {
                $hash_baru = password_hash($kata_sandi_baru, PASSWORD_DEFAULT);
                $sql .= ", kata_sandi = ?";
                $params[] = $hash_baru;
                $types .= "s";
            }
            $sql .= " WHERE id = ?";
            $params[] = $pendaki_id;
            $types .= "i";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            if ($stmt->execute()) {
                $success = "Profil berhasil diperbarui!";
                $_SESSION['pendaki_nama'] = $nama;
            } else {
                $error = "Gagal memperbarui profil: " . $conn->error;
            }
            $stmt->close();
        }
        $stmt_check_email->close();
    }
}

// Ambil data terbaru dari DB untuk ditampilkan
$pendaki = [
    'nama' => '',
    'email' => '',
    'nomor_hp' => '',
    'alamat' => '',
    'tanggal_lahir' => ''
];
$stmt = $conn->prepare("SELECT nama, email, nomor_hp, alamat, tanggal_lahir FROM Pendaki WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $pendaki_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $row = $result->fetch_assoc()) {
        $pendaki = $row;
    }
    $stmt->close();
}

include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Profile</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item active">User Profile</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3">

                    <!-- Profile Image -->
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            
                            <h3 class="profile-username text-center"><?php echo htmlspecialchars($pendaki['nama']); ?></h3>
                            <p class="text-muted text-center"><?php echo htmlspecialchars($pendaki['email']); ?></p>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->

                    <!-- About Me Box -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">About Me</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <strong><i class="fas fa-map-marker-alt mr-1"></i> Alamat</strong>
                            <p class="text-muted"><?php echo htmlspecialchars($pendaki['alamat'] ?: 'Belum diisi'); ?></p>
                            <hr>
                            <strong><i class="fas fa-phone mr-1"></i> Nomor HP</strong>
                            <p class="text-muted"><?php echo htmlspecialchars($pendaki['nomor_hp'] ?: 'Belum diisi'); ?></p>
                            <hr>
                            <strong><i class="fas fa-calendar-alt mr-1"></i> Tanggal Lahir</strong>
                            <p class="text-muted"><?php echo htmlspecialchars($pendaki['tanggal_lahir'] ? date('d F Y', strtotime($pendaki['tanggal_lahir'])) : 'Belum diisi'); ?></p>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                 <li class="nav-item"><span class="nav-link active">Settings</span></li>
                            </ul>
                        </div><!-- /.card-header -->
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
                                                <input type="text" name="nama" class="form-control" id="inputName" placeholder="Nama" value="<?php echo htmlspecialchars($pendaki['nama']); ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                                            <div class="col-sm-10">
                                                <input type="email" name="email" class="form-control" id="inputEmail" placeholder="Email" value="<?php echo htmlspecialchars($pendaki['email']); ?>" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="inputNomorHp" class="col-sm-2 col-form-label">Nomor HP</label>
                                            <div class="col-sm-10">
                                                <input type="text" name="nomor_hp" class="form-control" id="inputNomorHp" placeholder="Nomor HP" value="<?php echo htmlspecialchars($pendaki['nomor_hp']); ?>">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="inputAlamat" class="col-sm-2 col-form-label">Alamat</label>
                                            <div class="col-sm-10">
                                                <textarea name="alamat" class="form-control" id="inputAlamat" placeholder="Alamat"><?php echo htmlspecialchars($pendaki['alamat']); ?></textarea>
                                            </div>
                                        </div>
                                         <div class="form-group row">
                                            <label for="inputTanggalLahir" class="col-sm-2 col-form-label">Tanggal Lahir</label>
                                            <div class="col-sm-10">
                                                <input type="date" name="tanggal_lahir" class="form-control" id="inputTanggalLahir" value="<?php echo htmlspecialchars($pendaki['tanggal_lahir']); ?>">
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
                                <!-- /.tab-pane -->
                            </div>
                            <!-- /.tab-content -->
                        </div><!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php
include 'includes/footer.php';
?> 