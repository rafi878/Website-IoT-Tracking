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

// Hapus data jika ada request
if (isset($_GET['aksi']) && $_GET['aksi'] === 'hapus' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM Lokasi_Pendaki WHERE id_pendaki=$id");
    $conn->query("DELETE FROM Pendaki WHERE id=$id");
    header('Location: data_pendaki.php');
    exit;
}
// Update status jika ada request
if (isset($_GET['aksi']) && $_GET['aksi'] === 'status' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = ($_GET['status'] === 'aktif') ? 'non-aktif' : 'aktif';
    $conn->query("UPDATE Pendaki SET status='$status' WHERE id=$id");
    header('Location: data_pendaki.php');
    exit;
}
// Ambil data pendaki
$pendaki = $conn->query("SELECT id, nama, nomor_hp, alamat, status FROM Pendaki");
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Pendaki</h1>
        </div>
      </div>
    </div>
  </section>
  <section class="content">
    <div class="card">
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Nomor HP</th>
              <th>Alamat</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $pendaki->fetch_assoc()): ?>
            <tr>
              <td><?php echo htmlspecialchars($row['nama']); ?></td>
              <td><?php echo htmlspecialchars($row['nomor_hp']); ?></td>
              <td><?php echo htmlspecialchars($row['alamat']); ?></td>
              <td>
                <span class="badge badge-<?php echo $row['status'] === 'aktif' ? 'success' : 'secondary'; ?>">
                  <?php echo ucfirst($row['status']); ?>
                </span>
              </td>
              <td>
                <a href="?aksi=status&id=<?php echo $row['id']; ?>&status=<?php echo $row['status']; ?>" class="btn btn-sm btn-warning" onclick="return confirm('Ubah status pendaki ini?')">
                  <?php echo $row['status'] === 'aktif' ? 'Non-aktifkan' : 'Aktifkan'; ?>
                </a>
                <button class="btn btn-sm btn-info" onclick="lihatPosisi(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars(addslashes($row['nama'])); ?>')">Lihat Posisi</button>
                <a href="?aksi=hapus&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pendaki ini? Semua lokasi terkait juga akan dihapus!')">Hapus</a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
    <!-- Modal Peta -->
    <div class="modal fade" id="modalPeta" tabindex="-1" role="dialog" aria-labelledby="modalPetaLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalPetaLabel">Posisi Pendaki</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div id="map" style="height:400px;"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<script src="../leaflet/leaflet.js"></script>
<script>
function lihatPosisi(id, nama) {
  // Ambil posisi terakhir via AJAX
  fetch('get_posisi_pendaki.php?id=' + id)
    .then(res => res.json())
    .then(data => {
      $('#modalPeta').modal('show');
      setTimeout(function() {
        var map = L.map('map').setView([data.latitude, data.longitude], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; <a href=\"https://www.openstreetmap.org/copyright\">OpenStreetMap</a> contributors'
        }).addTo(map);
        L.marker([data.latitude, data.longitude]).addTo(map)
          .bindPopup('Posisi terakhir ' + nama).openPopup();
      }, 500);
    });
}
$('#modalPeta').on('hidden.bs.modal', function () {
  $('#map').html(''); // Reset map saat modal ditutup
});
</script>
<?php include 'includes/footer.php'; ?> 