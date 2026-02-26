<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<div class="container">
    <h3>Live Tracker Map</h3>
    <div id="map" style="height: 500px;"></div>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
const map = L.map('map').setView([9.082, 8.6753], 6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
fetch('/api/positions.php').then(r => r.json()).then(rows => {
  rows.forEach(v => {
    const m = L.marker([v.last_lat, v.last_lng]).addTo(map);
    m.bindPopup(`${v.plate_no} - ${v.status}`);
  });
});
</script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
