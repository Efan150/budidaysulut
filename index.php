<?php include 'koneksi.php'; ?>

<?php
$qNelayan = $conn->query("
SELECT SUM(total) as total_nelayan 
FROM nelayan 
WHERE provinsi='SULAWESI UTARA'
");
$dNelayan = $qNelayan->fetch_assoc();

$qRTP = $conn->query("
SELECT SUM(jumlah_rtp) as total_rtp 
FROM rumah_tangga_perikanan 
WHERE provinsi='SULAWESI UTARA'
");
$dRTP = $qRTP->fetch_assoc();

// FUNCTION FOTO DINAMIS
function getImage($nama){
    $nama = preg_replace('/[^a-z0-9]/', '_', strtolower($nama));

    $extensions = ['jpg','jpeg','png','webp','avif'];

    foreach($extensions as $ext){
        $path = "img/" . $nama . "." . $ext;
        if(file_exists($path)){
            return $path;
        }
    }

    return "img/default.jpg";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perikanan Sulut</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    background: linear-gradient(135deg, #e3f2fd, #ffffff);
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
}

/* HAMBURGER */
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

/* SLIDER */
.slide {
    height: 100vh;
    position: relative;
    color: white;
    overflow: hidden;
    cursor: pointer;
}

/* BACKGROUND */
.slide-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center 25%;
    animation: fadeBg 1s ease;
}

/* OVERLAY */
.slide::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.5);
}

/* TEXT */
.slide-content {
    position: relative;
    z-index: 2;
    text-align: center;
    animation: fadeUp 1s ease;
}

.judul {
    font-size: 55px;
    font-weight: 800;
}

.deskripsi {
    font-size: 18px;
    max-width: 600px;
    margin: auto;
    opacity: 0.9;
}

/* ANIMASI */
@keyframes fadeUp {
    from {opacity:0; transform: translateY(40px);}
    to {opacity:1; transform: translateY(0);}
}

@keyframes fadeBg {
    from {opacity: 0;}
    to {opacity: 1;}
}

/* FOOTER */
footer {
    background: rgba(13,110,253,0.9);
    color: white;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header-box"></div>

<!-- MENU -->
<div class="menu-btn" onclick="toggleMenu()">☰</div>

<!-- SIDEBAR -->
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

<!-- SLIDER -->
<div id="carouselExample" class="carousel slide" data-bs-ride="false">

<div class="carousel-inner">

<!-- SLIDE 1 -->
<div class="carousel-item active">
<div class="slide d-flex align-items-center justify-content-center"
onclick="window.location='statistik_nelayan.php'">

<div class="slide-bg" style="background-image:url('<?php echo getImage("nelayann"); ?>')"></div>

<div class="slide-content">
<h1 class="judul">Total Nelayan</h1>
<p class="deskripsi">
Jumlah nelayan mencapai <b><?= number_format($dNelayan['total_nelayan']); ?></b> orang.
</p>
</div>

</div>
</div>

<!-- SLIDE 2 -->
<div class="carousel-item">
<div class="slide d-flex align-items-center justify-content-center"
onclick="window.location='statistik_rtp.php'">

<div class="slide-bg" style="background-image:url('<?php echo getImage("rtp"); ?>')"></div>

<div class="slide-content">
<h1 class="judul">Rumah Tangga Perikanan</h1>
<p class="deskripsi">
Total RTP sebanyak <b><?= number_format($dRTP['total_rtp']); ?></b>.
</p>
</div>

</div>
</div>

<!-- SLIDE 3 -->
<div class="carousel-item">
<div class="slide d-flex align-items-center justify-content-center"
onclick="window.location='kategori.php'">

<div class="slide-bg" style="background-image:url('<?php echo getImage("kategori"); ?>')"></div>

<div class="slide-content">
<h1 class="judul">Kategori Perairan</h1>
<p class="deskripsi">
Eksplorasi data perairan darat dan laut.
</p>
</div>

</div>
</div>

<!-- ✅ SLIDE BARU -->
<div class="carousel-item">
<div class="slide d-flex align-items-center justify-content-center"
onclick="window.location='index.php'">

<div class="slide-bg" style="background-image:url('<?php echo getImage("perikanan_tangkap"); ?>')"></div>

<div class="slide-content">
<h1 class="judul">Perikanan Tangkap</h1>
<p class="deskripsi">
Potensi perikanan tangkap di Sulawesi Utara yang kaya dan beragam.
</p>
</div>

</div>
</div>

</div>

<!-- CONTROL -->
<button class="carousel-control-prev" data-bs-target="#carouselExample" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" data-bs-target="#carouselExample" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>

<!-- FOOTER -->
<footer class="py-3 text-center">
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
</script>

</body>
</html>