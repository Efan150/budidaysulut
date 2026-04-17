<?php 
include 'koneksi.php'; 
$id_daerah = $_GET['id'];

// Ambil info daerah
$sql_info = "SELECT nama_daerah FROM statistik_daerah WHERE id = $id_daerah";
$daerah = $conn->query($sql_info)->fetch_assoc();

// Ambil semua kecamatan di daerah ini yang punya koordinat
$sql_map = "SELECT * FROM statistik_kecamatan WHERE id_daerah = $id_daerah AND latitude IS NOT NULL";
$result_map = $conn->query($sql_map);
$data_lokasi = [];
while($row = $result_map->fetch_assoc()) {
    $data_lokasi[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Sebaran - <?= $daerah['nama_daerah'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map { height: 600px; border-radius: 15px; z-index: 1; }
        .search-container { 
            position: absolute; 
            top: 20px; 
            left: 60px; 
            z-index: 1000; 
            width: 300px; 
        }
        /* Custom Popup Styling */
        .leaflet-popup-content-wrapper {
            border-radius: 12px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .leaflet-popup-content {
            margin: 0;
            width: 250px !important;
        }
        .popup-img {
            width: 100%;
            height: 140px;
            object-fit: cover;
        }
        .popup-body {
            padding: 12px;
        }
        .popup-title {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 5px;
            color: #0d6efd;
            text-align: center;
        }
        .stat-line {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 4px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-0"><i class="fa-solid fa-map-location-dot me-2 text-primary"></i>Peta Lokasi: <?= $daerah['nama_daerah'] ?></h3>
                <p class="text-muted small">Klik marker untuk melihat detail foto dan data produksi</p>
            </div>
            <a href="detail_kecamatan.php?id=<?= $id_daerah ?>" class="btn btn-secondary shadow-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card shadow border-0 position-relative">
            <div class="search-container">
                <div class="input-group shadow">
                    <span class="input-group-text bg-white border-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" id="mapSearch" class="form-control border-0" placeholder="Cari kecamatan...">
                </div>
            </div>
            
            <div id="map"></div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inisialisasi Peta
        const map = L.map('map').setView([1.4748, 124.8421], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Data dari PHP
        const lokasiKecamatan = <?php echo json_encode($data_lokasi); ?>;
        const markers = [];

        // Tambahkan Titik (Markers)
        lokasiKecamatan.forEach(loc => {
            if(loc.latitude && loc.longitude) {
                // Logika Foto: Jika di DB kosong, gunakan foto dummy Unsplash bertema perikanan
                const fotoUrl = loc.foto ? loc.foto : `https://images.unsplash.com/photo-1551244072-5d12893278ab?w=400&h=250&fit=crop`;
                
                // URL Google Maps untuk navigasi
                const googleMapsUrl = `https://www.google.com/maps/search/?api=1&query=${loc.latitude},${loc.longitude}`;

                const marker = L.marker([loc.latitude, loc.longitude])
                    .addTo(map)
                    .bindPopup(`
                        <img src="${fotoUrl}" class="popup-img">
                        <div class="popup-body">
                            <div class="popup-title">${loc.nama_kecamatan}</div>
                            <hr class="my-2">
                            <div class="stat-line">
                                <span><i class="fa-solid fa-water text-primary"></i> Produksi Laut:</span>
                                <b>${loc.produksi_laut_ton} Ton</b>
                            </div>
                            <div class="stat-line">
                                <span><i class="fa-solid fa-mound text-success"></i> Produksi Darat:</span>
                                <b>${loc.produksi_darat_ton} Ton</b>
                            </div>
                            <div class="stat-line mb-3">
                                <span><i class="fa-solid fa-users text-warning"></i> RTP:</span>
                                <b>${loc.rtp_kk} KK</b>
                            </div>
                            <a href="${googleMapsUrl}" target="_blank" class="btn btn-primary btn-sm w-100 text-white shadow-sm">
                                <i class="fa-solid fa-location-arrow me-1"></i> Lihat di Google Maps
                            </a>
                        </div>
                    `);
                
                markers.push({ name: loc.nama_kecamatan.toLowerCase(), marker: marker });
            }
        });

        // Fitur Search Bar
        document.getElementById('mapSearch').addEventListener('input', function(e) {
            const val = e.target.value.toLowerCase();
            if (val === "") return;

            markers.forEach(item => {
                if(item.name.includes(val)) {
                    map.setView(item.marker.getLatLng(), 14);
                    item.marker.openPopup();
                }
            });
        });

        // Menyesuaikan zoom agar semua marker terlihat
        if (markers.length > 0) {
            const group = new L.featureGroup(markers.map(m => m.marker));
            map.fitBounds(group.getBounds().pad(0.2));
        }
    </script>
</body>
</html>