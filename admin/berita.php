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

// Handle tambah berita
if (isset($_POST['tambah'])) {
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $nama_file = 'berita_' . time() . '.' . $ext;
        $target = '../uploads/berita/' . $nama_file;
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            $gambar = 'uploads/berita/' . $nama_file;
        }
    }
    $stmt = $conn->prepare("INSERT INTO Berita (judul, gambar, isi, admin_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('sssi', $judul, $gambar, $isi, $_SESSION['admin_id']);
    $stmt->execute();
    $stmt->close();
    header('Location: berita.php');
    exit;
}
// Handle hapus berita
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    // Hapus gambar jika ada
    $res = $conn->query("SELECT gambar FROM Berita WHERE id=$id");
    if ($row = $res->fetch_assoc()) {
        if ($row['gambar'] && file_exists('../'.$row['gambar'])) {
            unlink('../'.$row['gambar']);
        }
    }
    $conn->query("DELETE FROM Berita WHERE id=$id");
    header('Location: berita.php');
    exit;
}
// Handle edit berita
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $gambar = $_POST['gambar_lama'];
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $nama_file = 'berita_' . time() . '.' . $ext;
        $target = '../uploads/berita/' . $nama_file;
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            // Hapus gambar lama
            if ($gambar && file_exists('../'.$gambar)) {
                unlink('../'.$gambar);
            }
            $gambar = 'uploads/berita/' . $nama_file;
        }
    }
    $stmt = $conn->prepare("UPDATE Berita SET judul=?, gambar=?, isi=? WHERE id=?");
    $stmt->bind_param('sssi', $judul, $gambar, $isi, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: berita.php');
    exit;
}
// Ambil data berita
$berita = $conn->query("SELECT * FROM Berita ORDER BY tanggal DESC");
// Untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM Berita WHERE id=$id");
    $edit_data = $res->fetch_assoc();
}
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Manajemen Berita</h1>
        </div>
      </div>
    </div>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><b><?php echo $edit_data ? 'Edit' : 'Tambah'; ?> Berita</b></div>
          <div class="card-body">
            <form method="post" enctype="multipart/form-data">
              <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                <input type="hidden" name="gambar_lama" value="<?php echo $edit_data['gambar']; ?>">
              <?php endif; ?>
              <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required value="<?php echo $edit_data['judul'] ?? ''; ?>">
              </div>
              <div class="form-group">
                <label>Gambar</label>
                <?php if ($edit_data && $edit_data['gambar']): ?>
                  <div><img src="../<?php echo $edit_data['gambar']; ?>" width="100"></div>
                <?php endif; ?>
                <input type="file" name="gambar" class="form-control">
              </div>
              <div class="form-group">
                <label>Isi</label>
                <textarea name="isi" class="form-control" rows="4" required><?php echo $edit_data['isi'] ?? ''; ?></textarea>
              </div>
              <button type="submit" name="<?php echo $edit_data ? 'edit' : 'tambah'; ?>" class="btn btn-primary">
                <?php echo $edit_data ? 'Update' : 'Tambah'; ?> Berita
              </button>
              <?php if ($edit_data): ?>
                <a href="berita.php" class="btn btn-secondary">Batal</a>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card">
          <div class="card-header"><b>Daftar Berita</b></div>
          <div class="card-body">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>Gambar</th>
                  <th>Judul</th>
                  <th>Tanggal</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = $berita->fetch_assoc()): ?>
                <tr>
                  <td><?php if ($row['gambar']): ?><img src="../<?php echo $row['gambar']; ?>" width="60"><?php endif; ?></td>
                  <td><?php echo htmlspecialchars($row['judul']); ?></td>
                  <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                  <td>
                    <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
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