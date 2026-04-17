<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kategori Perikanan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

/* BACKGROUND */
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #e3f2fd, #ffffff);
    margin: 0; /* Tambahan agar tidak ada jarak putih di pinggir */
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

/* BUTTON BACK */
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

/* SIDEBAR */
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

.sidebar a:hover, .dropdown-btn:hover {
    background: rgba(255,255,255,0.2);
}

/* DROPDOWN */
.dropdown-container {
    display: none;
    background: rgba(255,255,255,0.15);
}
.dropdown-container a {
    padding-left: 40px;
}

/* TITLE */
.section-title {
    margin-top: 100px;
    animation: fadeDown 1s ease;
}

/* CARD */
.kategori-card {
    border-radius: 25px;
    transition: all 0.4s ease;
    background: white;
}

.kategori-card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

/* ICON */
.kategori-card i {
    transition: 0.4s;
}

.kategori-card:hover i {
    transform: scale(1.2) rotate(10deg);
}

/* ANIMASI */
.fade-up {
    opacity: 0;
    transform: translateY(40px);
    animation: fadeUp 1s forwards;
}

.fade-up:nth-child(1) { animation-delay: 0.2s; }
.fade-up:nth-child(2) { animation-delay: 0.4s; }

@keyframes fadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeDown {
    from {
        opacity: 0;
        transform: translateY(-40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* LINK */
.card-link {
    text-decoration: none;
    color: inherit;
}

/* FOOTER */
footer {
    background: rgba(13,110,253,0.9);
    color: white;
}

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
    <a href="komparasi.php">Komparasi Produksi</a>

    <button class="dropdown-btn" onclick="toggleDropdown()">
        Statistik
    </button>

    <div class="dropdown-container" id="dropdownMenu">
        <a href="statistik_nelayan.php">Nelayan</a>
        <a href="statistik_rtp.php">Rumah Tangga Perikanan</a>
    </div>

    <a href="sarana.php">Tentang</a>
</div>

<div class="container py-5">

<h2 class="text-center mb-5 fw-bold section-title">
    Kategori Perairan
</h2>

<div class="row g-4 justify-content-center text-center">

    <div class="col-md-5 fade-up">
        <a href="kategori_pd.php" class="card-link">
            <div class="card kategori-card shadow p-5 h-100">

                <i class="fa-solid fa-water fa-3x text-primary mb-3"></i>

                <h3 class="fw-bold text-primary">
                    Perairan Darat (PD)
                </h3>

                <p class="text-muted">
                    Budidaya air tawar seperti sungai, danau, dan kolam.
                </p>

            </div>
        </a>
    </div>

    <div class="col-md-5 fade-up">
        <a href="kategori_laut.php" class="card-link">
            <div class="card kategori-card shadow p-5 h-100">

                <i class="fa-solid fa-fish fa-3x text-success mb-3"></i>

                <h3 class="fw-bold text-success">
                    Perairan Laut
                </h3>

                <p class="text-muted">
                    Budidaya ikan laut di wilayah pesisir dan laut terbuka.
                </p>

            </div>
        </a>
    </div>

</div>

</div>

<footer class="py-3 text-center mt-auto">
    <p class="mb-0 small">&copy; 2026 Portal Budidaya Perikanan Sulut</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// JS UNTUK SIDEBAR MENU
function toggleMenu() {
    const sidebar = document.getElementById("sidebar");
    sidebar.style.right = (sidebar.style.right === "0px") ? "-270px" : "0px";
}

function toggleDropdown() {
    const menu = document.getElementById("dropdownMenu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}
</script>

</body>
</html>