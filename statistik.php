<?php include 'koneksi.php'; ?>

<?php
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '2024';
$tipe = isset($_GET['tipe']) ? $_GET['tipe'] : 'semua';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Statistik Perikanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold">Akuakultur Sulut</a>
    </div>
</nav>

<div class="container py-5">

<h2 class="text-center mb-4">
Statistik Tahun <?php echo $tahun; ?>
</h2>

<!-- FILTER -->
<form method="GET" class="text-center mb-4">

    <!-- PILIH TAHUN -->
    <select name="tahun" class="form-select w-auto d-inline">
        <option value="2024" <?php if($tahun=='2024') echo 'selected'; ?>>2024</option>
        <option value="2023" <?php if($tahun=='2023') echo 'selected'; ?>>2023</option>
    </select>

    <!-- PILIH TIPE -->
    <select name="tipe" class="form-select w-auto d-inline">
        <option value="semua" <?php if($tipe=='semua') echo 'selected'; ?>>Semua</option>
        <option value="nelayan" <?php if($tipe=='nelayan') echo 'selected'; ?>>Nelayan</option>
        <option value="rtp" <?php if($tipe=='rtp') echo 'selected'; ?>>RTP</option>
    </select>

    <button class="btn btn-primary">Tampilkan</button>
</form>

<?php
$sql = "
SELECT 
    n.kabupaten,
    SUM(n.total) AS total_nelayan,
    IFNULL(SUM(r.jumlah_rtp),0) AS jumlah_rtp
FROM nelayan n
LEFT JOIN rumah_tangga_perikanan r 
ON n.kabupaten = r.kabupaten 
AND n.tahun = r.tahun
WHERE n.provinsi = 'SULAWESI UTARA'
AND n.tahun = '$tahun'
GROUP BY n.kabupaten
ORDER BY n.kabupaten ASC
";

$result = $conn->query($sql);

$label = [];
$dataNelayan = [];
$dataRTP = [];
?>

<!-- CHART -->
<div class="card p-4 mb-5">
<canvas id="chart"></canvas>
</div>

<!-- TABEL -->
<div class="card p-4">
<table class="table table-bordered text-center">
<thead class="table-primary">
<tr>
    <th>No</th>
    <th>Kabupaten</th>
    <th>Tahun</th>

    <?php if($tipe == 'semua' || $tipe == 'nelayan') echo "<th>Nelayan</th>"; ?>
    <?php if($tipe == 'semua' || $tipe == 'rtp') echo "<th>RTP</th>"; ?>

</tr>
</thead>

<tbody>

<?php
if ($result->num_rows > 0) {
    $no = 1;
    while($row = $result->fetch_assoc()) {

        $label[] = $row['kabupaten'];
        $dataNelayan[] = $row['total_nelayan'];
        $dataRTP[] = $row['jumlah_rtp'];

        echo "<tr>";
        echo "<td>".$no++."</td>";
        echo "<td>".$row['kabupaten']."</td>";
        echo "<td>".$tahun."</td>";

        if($tipe == 'semua' || $tipe == 'nelayan'){
            echo "<td>".number_format($row['total_nelayan'])."</td>";
        }

        if($tipe == 'semua' || $tipe == 'rtp'){
            echo "<td>".number_format($row['jumlah_rtp'])."</td>";
        }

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

<script>
const ctx = document.getElementById('chart');

const tipe = "<?php echo $tipe; ?>";

let datasets = [];

if(tipe === 'semua' || tipe === 'nelayan'){
    datasets.push({
        label: 'Nelayan',
        data: <?php echo json_encode($dataNelayan); ?>,
        backgroundColor: 'rgba(13,110,253,0.8)'
    });
}

if(tipe === 'semua' || tipe === 'rtp'){
    datasets.push({
        label: 'RTP',
        data: <?php echo json_encode($dataRTP); ?>,
        backgroundColor: 'rgba(25,135,84,0.8)'
    });
}

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($label); ?>,
        datasets: datasets
    }
});
</script>

</body>
</html>