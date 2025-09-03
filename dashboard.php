<?php
session_start();
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'koneksi/koneksi.php';
?>

<!--
Tambahkan style untuk div peta.
Bisa juga ditaruh di file CSS terpisah.
-->
<style>
  #map {
    height: 600px;
    width: 100%;
  }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Maps Tracking</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Peta</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Lokasi Saya</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <div id="map"></div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->



<!-- Script untuk inisialisasi Peta Leaflet -->
<script src="leaflet/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
var map = L.map('map').setView([-6.2088, 106.8456], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

var markers = [];
var tracks = [];
function loadMyLocation() {
  var id_pendaki = <?= $_SESSION['pendaki_id'] ?>;
 // Ganti dengan id dari session/login
  $.getJSON('get_lokasi_saya.php?id_pendaki=' + id_pendaki, function(data) {
    markers.forEach(function(m) { map.removeLayer(m); });
    markers = [];
    tracks.forEach(function(t) { map.removeLayer(t); });
    tracks = [];
    // Tampilkan jejak sebagai titik biru kecil
    data.forEach(function(item, idx) {
      var latlng = [parseFloat(item.latitude), parseFloat(item.longitude)];
      if (idx === 0) {
        // Marker utama (terakhir)
        var marker = L.marker(latlng).addTo(map)
          .bindPopup('Lokasi Anda<br>' + item.waktu);
        markers.push(marker);
        map.setView(latlng, map.getZoom());
      } else {
        // Titik biru kecil untuk jejak
        var blueDot = L.circleMarker(latlng, {
          radius: 5,
          color: 'blue',
          fillColor: 'blue',
          fillOpacity: 0.8
        }).addTo(map);
        tracks.push(blueDot);
      }
    });
  });
}
loadMyLocation();
setInterval(loadMyLocation, 5000);
</script> 
<?php
include 'includes/footer.php';
?>