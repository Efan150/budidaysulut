<?php include 'koneksi.php'; ?>

<?php
// Menghitung total produksi laut
$qLaut = $conn->query("SELECT SUM(volume_ton) AS total_laut FROM produksi_laut");
$dLaut = $qLaut->fetch_assoc();
$totalLaut = $dLaut['total_laut'] ? $dLaut['total_laut'] : 0;

// Menghitung total produksi darat (PD)
$qPD = $conn->query("SELECT SUM(volume_ton) AS total_pd FROM produksi_pd");
$dPD = $qPD->fetch_assoc();
$totalPD = $dPD['total_pd'] ? $dPD['total_pd'] : 0;

// Total keseluruhan
$totalSemua = $totalLaut + $totalPD;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Komparasi Produksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    background: linear-gradient(135deg, #e3f2fd, #ffffff);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
}

/* HEADER */
.header-box {
    position: fixed;
    top: 0;
    width: 100%;
    height: 70px;
    background: rgba(13,110,253,0.3);
    backdrop-filter: blur(12px);
    z-index: 1000;
    display: flex;
    align-items: center;
    padding: 0 20px;
}

.btn-back {
    color: white;
    font-weight: 500;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: 0.3s;
}

.btn-back:hover {
    transform: translateX(-5px);
    color: #e3f2fd;
}

/* HAMBURGER MENU */
.menu-btn {
    position: fixed;
    top: 18px;
    right: 25px;
    font-size: 30px;
    color: white;
    cursor: pointer;
    z-index: 1101;
}

.sidebar {
    position: fixed;
    top: 0;
    right: -270px;
    width: 270px;
    height: 100%;
    background: rgba(13,110,253,0.8);
    backdrop-filter: blur(12px);
    padding-top: 90px;
    transition: 0.4s;
    z-index: 1050;
    box-shadow: -10px 0 25px rgba(0,0,0,0.2);
}

.sidebar a, .dropdown-btn {
    display: flex;
    justify-content: space-between;
    padding: 15px 22px;
    color: white;
    text-decoration: none;
    font-size: 16px;
    border: none;
    background: none;
    width: 100%;
    cursor: pointer;
    text-align: left;
}

.sidebar a:hover, .dropdown-btn:hover { background: rgba(255,255,255,0.2); }
.dropdown-container { display: none; background: rgba(255,255,255,0.15); }
.dropdown-container a { padding-left: 40px; }

h2 {
    margin-top: 100px;
    font-weight: 700;
    color: #0d6efd;
    animation: fadeDown 1s ease;
}

.card { border-radius: 20px; transition: all 0.4s ease; border: none; }
.card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }

.fade-up { opacity: 0; transform: translateY(40px); animation: fadeUp 1s forwards; }
@keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
@keyframes fadeDown { from { opacity: 0; transform: translateY(-40px); } to { opacity: 1; transform: translateY(0); } }

footer { background: rgba(13,110,253,0.9); color: white; }
</style>
</head>

<body>

<div class="header-box">
    <a href="index.php" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="menu-btn" onclick="toggleMenu()">☰</div>

<div class="sidebar" id="sidebar">
    <a href="index.php">Beranda</a>
    <a href="kategori.php">Kategori</a>
    <a href="komparasi.php">Komparasi Produksi</a> <button class="dropdown-btn" onclick="toggleDropdown()">
        Statistik
    </button>
    <div class="dropdown-container" id="dropdownMenu">
        <a href="statistik_nelayan.php">Nelayan</a>
        <a href="statistik_rtp.php">Rumah Tangga Perikanan</a>
    </div>
    <a href="sarana.php">Tentang</a>
</div>

<main class="py-5">
<div class="container">

<h2 class="text-center mb-5">Komparasi Volume Produksi Ikan</h2>

<div class="row align-items-center justify-content-center">
    
    <div class="col-lg-6 mb-4 fade-up">
        <div class="card p-4 shadow-sm text-center">
            <h5 class="mb-4 fw-bold" style="color: #495057;">Proporsi Perairan Laut vs Darat</h5>
            <div style="position: relative; height:350px; width:100%; display:flex; justify-content:center;">
                <canvas id="komparasiChart"></canvas>
            </div>
            <p class="mt-4 text-muted">
                Total Keseluruhan: <b><?= number_format($totalSemua, 2) ?> Ton</b>
            </p>
        </div>
    </div>

    <div class="col-lg-5 mb-4 fade-up" style="animation-delay: 0.2s;">
        <div class="card p-4 shadow-sm">
            <h5 class="mb-4 fw-bold text-center" style="color: #495057;">Ringkasan Data</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-fish text-success me-2"></i> Perairan Laut</span>
                    <span class="badge bg-success rounded-pill fs-6"><?= number_format($totalLaut, 2) ?> Ton</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center mt-2">
                    <span><i class="fa-solid fa-water text-primary me-2"></i> Perairan Darat</span>
                    <span class="badge bg-primary rounded-pill fs-6"><?= number_format($totalPD, 2) ?> Ton</span>
                </li>
            </ul>
            <div class="mt-4 text-center">
                <a href="kategori.php" class="btn btn-outline-primary btn-sm w-100">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Lihat Detail Spesies Ikan
                </a>
            </div>
        </div>
    </div>

</div>

</div>
</main>

<footer class="py-3 text-center mt-auto">
    <p class="mb-0 small">&copy; 2026 Portal Budidaya Perikanan Sulut</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleMenu() {
    const sidebar = document.getElementById("sidebar");
    sidebar.style.right = (sidebar.style.right === "0px") ? "-270px" : "0px";
}

function toggleDropdown() {
    const menu = document.getElementById("dropdownMenu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

// JS UNTUK DOUGHNUT CHART
const ctx = document.getElementById('komparasiChart');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Perairan Laut (Ton)', 'Perairan Darat (Ton)'],
        datasets: [{
            data: [<?= $totalLaut ?>, <?= $totalPD ?>],
            backgroundColor: ['rgba(25, 135, 84, 0.85)', 'rgba(13, 110, 253, 0.85)'],
            hoverBackgroundColor: ['#198754', '#0d6efd'],
            borderWidth: 2,
            hoverOffset: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 14 } } }
        }
    }
});
</script>
</body>
</html>