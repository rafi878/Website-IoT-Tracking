<?php
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'koneksi/koneksi.php';
$berita = $conn->query("SELECT * FROM Berita ORDER BY tanggal DESC");
?>
<style>
  .berita-img {
    width: 100%;
    max-width: 200px;
    height: 150px;
    object-fit: contain;
    border-radius: 8px;
    background: #f4f6f9;
    border: 1px solid #ddd;
    display: block;
    margin: 0 auto;
  }
  @media (max-width: 600px) {
    .berita-img { max-width: 100%; height: 120px; }
  }
</style>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Berita Pendakian</h1>
        </div>
      </div>
    </div>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <?php while($row = $berita->fetch_assoc()): ?>
        <div class="card mb-3">
          <div class="row no-gutters align-items-center">
            <?php if ($row['gambar']): ?>
            <div class="col-md-3 text-center p-2">
              <img src="<?php echo $row['gambar']; ?>" class="berita-img" alt="Gambar Berita">
            </div>
            <?php endif; ?>
            <div class="col-md-9">
              <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($row['judul']); ?></h5>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($row['isi'])); ?></p>
                <p class="card-text"><small class="text-muted">Diposting: <?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></small></p>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>
</div>
<?php include 'includes/footer.php'; ?> 