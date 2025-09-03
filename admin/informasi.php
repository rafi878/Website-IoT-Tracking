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

// Handle tambah informasi
if (isset($_POST['tambah'])) {
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $stmt = $conn->prepare("INSERT INTO Informasi (judul, isi, admin_id) VALUES (?, ?, ?)");
    $stmt->bind_param('ssi', $judul, $isi, $_SESSION['admin_id']);
    $stmt->execute();
    $stmt->close();
    header('Location: informasi.php');
    exit;
}
// Handle hapus informasi
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM Informasi WHERE id=$id");
    header('Location: informasi.php');
    exit;
}
// Handle edit informasi
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $stmt = $conn->prepare("UPDATE Informasi SET judul=?, isi=? WHERE id=?");
    $stmt->bind_param('ssi', $judul, $isi, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: informasi.php');
    exit;
}
// Ambil data informasi
$informasi = $conn->query("SELECT * FROM Informasi ORDER BY tanggal DESC");
// Untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM Informasi WHERE id=$id");
    $edit_data = $res->fetch_assoc();
}
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Manajemen Informasi</h1>
        </div>
      </div>
    </div>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><b><?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Informasi</b></div>
          <div class="card-body">
            <form method="post">
              <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
              <?php endif; ?>
              <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required value="<?php echo $edit_data['judul'] ?? ''; ?>">
              </div>
              <div class="form-group">
                <label>Isi</label>
                <textarea name="isi" class="form-control" rows="4" required><?php echo $edit_data['isi'] ?? ''; ?></textarea>
              </div>
              <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn btn-primary">
                <?php echo $edit_data ? 'Update' : 'Tambah'; ?> Informasi
              </button>
              <?php if ($edit_data): ?>
                <a href="informasi.php" class="btn btn-secondary">Batal</a>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><b>Daftar Informasi</b></div>
          <div class="card-body">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>Judul</th>
                  <th>Tanggal</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = $informasi->fetch_assoc()): ?>
                <tr>
                  <td><?php echo htmlspecialchars($row['judul']); ?></td>
                  <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                  <td>
                    <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus informasi ini?')">Hapus</a>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php include 'includes/footer.php'; ?> 