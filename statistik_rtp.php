<?php include 'koneksi.php'; ?>

<?php
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '2024';
$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : 'semua';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Statistik RTP</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    background: linear-gradient(135deg, #e3f2fd, #ffffff);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
}

/* HEADER (SAMA DENGAN NELAYAN) */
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
    color: #0d6efd;
    animation: fadeDown 1s ease;
}

/* FILTER */
.filter-box {
    background: white;
    padding: 20px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* CARD */
.card {
    border-radius: 20px;
    transition: all 0.4s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

/* TABLE */
.table thead {
    background: rgba(13,110,253,0.8);
    color: white;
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

<h2 class="text-center mb-4">
    Statistik Rumah Tangga Perikanan Tahun <?php echo $tahun; ?>
</h2>

<div class="filter-box mb-4 fade-up">
<form method="GET" class="row g-3 justify-content-center">

<?php
$qTahun = $conn->query("
    SELECT DISTINCT tahun 
    FROM rumah_tangga_perikanan 
    WHERE tahun IS NOT NULL 
    AND tahun != '' 
    AND tahun != 0
    ORDER BY tahun DESC
");
?>

<div class="col-md-3">
    <label class="fw-bold">Tahun</label>
    <select name="tahun" class="form-select" onchange="this.form.submit()">
        <?php while($t = $qTahun->fetch_assoc()){ ?>
            <option value="<?= $t['tahun']; ?>" <?= ($tahun==$t['tahun'])?'selected':'' ?>>
                <?= $t['tahun']; ?>
            </option>
        <?php } ?>
    </select>
</div>

<div class="col-md-3">
    <label class="fw-bold">Jenis Usaha</label>
    <select name="jenis" class="form-select" onchange="this.form.submit()">
        <option value="semua" <?= ($jenis=='semua')?'selected':'' ?>>Semua</option>
        <option value="PD" <?= ($jenis=='PD')?'selected':'' ?>>Perairan Darat (PD)</option>
        <option value="Laut" <?= ($jenis=='Laut')?'selected':'' ?>>Laut</option>
    </select>
</div>

</form>
</div>

<?php
$whereJenis = "";
if ($jenis != 'semua') {
    $whereJenis = "AND jenis_usaha = '$jenis'";
}

$sql = "
SELECT 
    kabupaten,
    jenis_usaha,
    SUM(jumlah_rtp) AS total_rtp
FROM rumah_tangga_perikanan
WHERE provinsi = 'SULAWESI UTARA'
AND tahun = '$tahun'
$whereJenis
GROUP BY kabupaten, jenis_usaha
ORDER BY kabupaten ASC
";

$result = $conn->query($sql);

$label = [];
$dataRTP = [];
?>

<div class="card p-4 mb-5 shadow-sm fade-up">
    <canvas id="chart"></canvas>
</div>

<div class="card p-4 shadow-sm fade-up">
<table class="table table-bordered text-center align-middle">
<thead>
<tr>
    <th>No</th>
    <th>Kabupaten</th>
    <th>Tahun</th>
    <th>Jenis Usaha</th>
    <th>Jumlah RTP</th>
</tr>
</thead>

<tbody>

<?php
if ($result && $result->num_rows > 0) {
    $no = 1;
    while($row = $result->fetch_assoc()) {

        $label[] = $row['kabupaten'] . " (" . $row['jenis_usaha'] . ")";
        $dataRTP[] = $row['total_rtp'];

        echo "<tr>";
        echo "<td>".$no++."</td>";
        echo "<td>".$row['kabupaten']."</td>";
        echo "<td>".$tahun."</td>";
        echo "<td>".$row['jenis_usaha']."</td>";
        echo "<td>".number_format($row['total_rtp'])."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>Data tidak ada</td></tr>";
}
?>

</tbody>
</table>
</div>

</div>
</main>

<footer class="py-3 text-center">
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

// JS UNTUK CHART
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($label); ?>,
        datasets: [{
            label: 'Jumlah RTP',
            data: <?php echo json_encode($dataRTP); ?>,
            backgroundColor: 'rgba(13,110,253,0.8)'
        }]
    }
});
</script>

</body>
</html>