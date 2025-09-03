<?php
include 'includes/header.php';
include '../includes/navbar.php';
include 'includes/sidebar.php';
include '../koneksi/koneksi.php';
// Ambil posisi terakhir semua pendaki
$data_pendaki = array();
$res = $conn->query("SELECT p.id, p.nama, l.latitude, l.longitude, l.waktu 
FROM pendaki p 
LEFT JOIN (
  SELECT id_pendaki, latitude, longitude, waktu
  FROM lokasi_pendaki
  WHERE (id_pendaki, waktu) IN (
    SELECT id_pendaki, MAX(waktu) FROM lokasi_pendaki GROUP BY id_pendaki
  )
) l ON p.id = l.id_pendaki 
WHERE l.latitude IS NOT NULL AND l.longitude IS NOT NULL");
while($row = $res->fetch_assoc()) {
  $data_pendaki[] = $row;
}
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Dashboard Admin</h1>
        </div>
      </div>
    </div>
  </section>
  <section class="content">
    <div class="card">
      <div class="card-body">
        <h3>Peta Posisi Semua Pendaki</h3>
        <a href="export_lokasi_excel.php" class="btn btn-success mb-3" target="_blank"><i class="fas fa-file-excel"></i> Download Excel Lokasi Pendaki</a>
        <div id="map" style="height:500px;"></div>
      </div>
    </div>
  </section>
</div>
<style>
  html, body, .content-wrapper, .card-body, #map {
    height: 100% !important;
    min-height: 500px;
  }
  #map { height: 500px !important; }
</style>
<script src="../leaflet/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
var map = L.map('map').setView([-2.5, 118], 5.5); // Pusat Indonesia
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

var markers = [];
var tracks = [];
function loadAllLocations() {
  $.getJSON('../get_lokasi_pendaki.php', function(data) {
    markers.forEach(function(m) { map.removeLayer(m); });
    markers = [];
    tracks.forEach(function(t) { map.removeLayer(t); });
    tracks = [];
    var group = {};
    var allPoints = [];
    data.forEach(function(item) {
      if (!group[item.id_pendaki]) group[item.id_pendaki] = [];
      group[item.id_pendaki].push(item);
    });
    Object.keys(group).forEach(function(id) {
      var points = group[id].map(function(i) {
        return [parseFloat(i.latitude), parseFloat(i.longitude)];
      });
      if (points.length > 1) {
        var poly = L.polyline(points, {color: 'blue'}).addTo(map);
        tracks.push(poly);
      }
      var last = group[id][0];
      var marker = L.marker([last.latitude, last.longitude]).addTo(map)
        .bindPopup('<b>' + last.nama + '</b><br>' + last.waktu);
      markers.push(marker);
      allPoints = allPoints.concat(points);
    });
    // Zoom dan center agar semua marker/track terlihat
    if (allPoints.length > 0) {
      var bounds = L.latLngBounds(allPoints);
      map.fitBounds(bounds, {padding: [50, 50]});
    }
  });
}
loadAllLocations();
setInterval(loadAllLocations, 5000);
</script>
<?php include 'includes/footer.php'; ?> 