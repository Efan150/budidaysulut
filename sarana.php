<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tentang - Sulut</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    background: linear-gradient(135deg, #e3f2fd, #ffffff);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
}

/* HEADER TRANSPARAN */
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

/* TOMBOL KEMBALI */
.btn-back {
    color: white;
    font-size: 18px;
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
h2 {
    margin-top: 100px;
    font-weight: 700;
    color: #0d6efd;
    animation: fadeDown 1s ease;
}

/* CARD ANGGOTA */
.card-anggota {
    border-radius: 20px;
    transition: all 0.4s ease;
    background: white;
}

.card-anggota:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

/* TEXT */
.card-anggota h5 {
    color: #0d6efd;
    font-weight: 700;
}

.card-anggota p {
    color: #555;
    font-weight: 500;
}

/* ANIMASI */
.fade-up {
    opacity: 0;
    transform: translateY(40px);
    animation: fadeUp 1s forwards;
}

.fade-up:nth-child(1){animation-delay:0.2s;}
.fade-up:nth-child(2){animation-delay:0.4s;}
.fade-up:nth-child(3){animation-delay:0.6s;}
.fade-up:nth-child(4){animation-delay:0.8s;}
.fade-up:nth-child(5){animation-delay:1s;}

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

<main class="py-5">
<div class="container">

<h2 class="text-center mb-5">Kelompok 9</h2>

<div class="row g-4 justify-content-center">

<?php
$anggota = [
    ["SEFANYA REYNALDY KAMBEY", "231011060035"],
    ["PUTRI ELVIRA WOROTIKAN", "231011060046"],
    ["SYALOM SIRITA", "231011060049"],
    ["INJILIA VENSY SYALOMITA POLII", "231011060044"],
    ["FABRIANE JOHANA SASELAH", "231011060052"]
];

foreach($anggota as $a){
?>
<div class="col-md-4 fade-up">
    <div class="card card-anggota shadow text-center p-4 h-100">
        <h5><?php echo $a[0]; ?></h5>
        <p class="mb-0"><?php echo $a[1]; ?></p>
    </div>
</div>
<?php } ?>

</div>

</div>
</main>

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