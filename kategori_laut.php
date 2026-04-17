<?php include 'koneksi.php'; ?>

<?php
// Kita ambil SEMUA data ikan, pencarian akan di-handle oleh JavaScript
$sql = "
SELECT jenis_ikan, SUM(volume_ton) AS total_volume
FROM produksi_laut
GROUP BY jenis_ikan
ORDER BY total_volume DESC
";
$result = $conn->query($sql);

// FUNCTION FOTO MULTI FORMAT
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
<title>Perairan Laut</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

/* BACK BUTTON */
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
h2 {
    margin-top: 100px;
    font-weight: 700;
    color: #198754;
    animation: fadeDown 1s ease;
}

/* SEARCH BOX */
.search-box {
    background: white;
    padding: 15px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

/* CARD */
.card {
    border-radius: 25px;
    overflow: hidden;
    transition: all 0.4s ease;
    cursor: pointer;
}

.card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

/* IMAGE */
.card-img-top {
    height: 250px;
    object-fit: contain;
    transition: 0.5s;
    background-color: #f8f9fa;
    padding: 10px;
}

.card:hover .card-img-top {
    transform: scale(1.05);
    filter: brightness(0.85);
}

/* TEXT */
.card-body h5 {
    font-weight: 600;
    color: #198754;
}

.card-body p {
    color: #555;
}

/* ANIMASI */
.fade-up {
    opacity: 0;
    transform: translateY(40px);
    animation: fadeUp 1s forwards;
}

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
    <a href="kategori.php" class="btn-back">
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

<h2 class="text-center mb-4">Perairan Laut</h2>

<div class="row justify-content-center mb-5 fade-up">
    <div class="col-md-6">
        <div class="search-box d-flex">
            <input type="text" id="searchInput" class="form-control me-2 border-success" placeholder="Ketik jenis ikan (misal: Tuna, Tongkol)...">
            <button class="btn btn-success px-4 disabled">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </div>
    </div>
</div>

<div class="row g-4" id="ikanContainer">

<?php
$delay = 0;

if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){

        $foto = getImage($row['jenis_ikan']);
        $delay += 0.1;
?>

<div class="col-md-4 fade-up ikan-item" style="animation-delay: <?= $delay ?>s;" data-nama="<?= strtolower($row['jenis_ikan']); ?>">
    <div class="card shadow h-100">

        <img src="<?= $foto ?>" class="card-img-top">

        <div class="card-body text-center">
            <h5><?= $row['jenis_ikan']; ?></h5>
            <p class="mb-0">
                Volume:
                <span class="fw-bold text-success">
                    <?= number_format($row['total_volume'], 2); ?>
                </span> Ton
            </p>
        </div>

    </div>
</div>

<?php
    }
} 
?>

<div id="dataKosong" class="col-12 text-center mt-4" style="display: none;">
    <i class='fa-solid fa-fish-fins fa-4x text-muted mb-3 opacity-50'></i>
    <h4 class='text-muted'>Data ikan tidak ditemukan</h4>
    <p class='text-muted'>Ikan yang Anda ketik tidak ada dalam data produksi.</p>
</div>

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

// JS UNTUK LIVE SEARCH
document.getElementById('searchInput').addEventListener('input', function() {
    // 1. Ambil kata yang diketik pengguna dan jadikan huruf kecil (lowercase)
    let keyword = this.value.toLowerCase();
    
    // 2. Ambil semua div yang berisi kartu ikan
    let items = document.querySelectorAll('.ikan-item');
    let dataKosong = document.getElementById('dataKosong');
    let ditemukan = 0; // Menghitung berapa ikan yang cocok

    // 3. Loop (periksa) setiap kartu ikan
    items.forEach(function(item) {
        // Ambil nama ikan dari atribut data-nama
        let namaIkan = item.getAttribute('data-nama');
        
        // 4. Jika nama ikan mengandung kata kunci yang diketik
        if (namaIkan.includes(keyword)) {
            item.style.display = ''; // Munculkan kartu
            ditemukan++; // Tambah jumlah yang ditemukan
        } else {
            item.style.display = 'none'; // Sembunyikan kartu jika tidak cocok
        }
    });

    // 5. Tampilkan pesan "Tidak ditemukan" jika pencarian 0
    if (ditemukan === 0) {
        dataKosong.style.display = 'block';
    } else {
        dataKosong.style.display = 'none';
    }
});
</script>
</body>
</html>