<?= $this->extend('dashboard/dashboard_layout') ?>

<?= $this->section('content') ?>

<div class="container">
    <div class="row mb-3">
        <div class="col">
            <span>Distanza: <strong><span id="trackLength">..</span> km</strong></span> |
            <span>Discesa: <strong><span id="trackDescent">..</span> m</strong></span>
            <span>Discesa: <strong><span id="trackDescent">..</span> m</strong></span>
        </div>
    </div>
    <div id="map" style="height: 500px; width: 100%;"></div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
 <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-gpx/1.5.1/gpx.js"></script>
<script>
// Inizializza mappa Leaflet e carica GPX
var map = L.map('map').setView([45.4642, 9.19], 13); // Centro su Milano come default

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 18,
    attribution: '© OpenStreetMap contributors'
}).addTo(map);
console.log("Caricamento GPX da: <?= esc($track['gpx_link']) ?>");
new L.GPX("<?= esc($track['gpx_link']) ?>", {
    async: true,
    marker_options: { startIconUrl: null, endIconUrl: null, shadowUrl: null },
}).on('loaded', function(e) {
    map.fitBounds(e.target.getBounds());
    document.getElementById('trackLength').textContent = (e.target.get_distance()/1000).toFixed(2);
    document.getElementById('trackAscent').textContent = e.target.get_elevation_gain().toFixed(0);
    document.getElementById('trackDescent').textContent = e.target.get_elevation_loss().toFixed(0);
}).addTo(map);
</script>
<?= $this->endSection() ?>