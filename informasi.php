<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'koneksi/koneksi.php';
$informasi = $conn->query("SELECT * FROM Informasi ORDER BY tanggal DESC");
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Informasi Pendakian</h1>
        </div>
      </div>
    </div>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <?php while($row = $informasi->fetch_assoc()): ?>
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($row['judul']); ?></h5>
            <p class="card-text"><?php echo nl2br(htmlspecialchars($row['isi'])); ?></p>
            <p class="card-text"><small class="text-muted">Diposting: <?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></small></p>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>
</div>
<?php include 'includes/footer.php'; ?> 