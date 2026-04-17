<?php 
include 'koneksi.php'; 
$id_daerah = $_GET['id']; // Mengambil ID dari klik di halaman sebelumnya

// Ambil nama daerah untuk judul
$sql_info = "SELECT nama_daerah FROM statistik_daerah WHERE id = $id_daerah";
$res_info = $conn->query($sql_info);
$daerah = $res_info->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kecamatan - <?= $daerah['nama_daerah'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Akuakultur Sulut</a>
        </div>
    </nav>

    <main class="py-5 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="statistik.php">Statistik Provinsi</a></li>
                    <li class="breadcrumb-item active">Kecamatan di <?= $daerah['nama_daerah'] ?></li>
                </ol>
            </nav>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Data Produksi Kecamatan: <?= $daerah['nama_daerah'] ?></h2>
            </div>
            
            <div class="card shadow-sm border-0 p-4 mb-4 bg-white">
                <div style="position: relative; height: 400px; width: 100%;">
                    <canvas id="kecamatanChart"></canvas>
                </div>
                
                <div class="text-center mt-4">
                    <a href="peta_kecamatan.php?id=<?= $id_daerah ?>" class="btn btn-primary btn-lg shadow-sm px-4">
                        <i class="fa-solid fa-map-location-dot me-2"></i> Eksplor Lokasi pada Peta
                    </a>
                </div>
            </div>

            <div class="card shadow-sm border-0 p-4 bg-white overflow-auto">
                <table class="table table-hover table-bordered text-center align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Kecamatan</th>
                            <th>Laut (Ton)</th>
                            <th>Darat (Ton)</th>
                            <th>Luas (Ha)</th>
                            <th>RTP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM statistik_kecamatan WHERE id_daerah = $id_daerah";
                        $result = $conn->query($sql);
                        
                        $labels = []; $laut = []; $darat = [];

                        if ($result->num_rows > 0) {
                            $no = 1;
                            while($row = $result->fetch_assoc()) {
                                $labels[] = $row['nama_kecamatan'];
                                $laut[] = $row['produksi_laut_ton'];
                                $darat[] = $row['produksi_darat_ton'];

                                echo "<tr>
                                    <td>$no</td>
                                    <td class='text-start fw-bold'>".$row['nama_kecamatan']."</td>
                                    <td>".number_format($row['produksi_laut_ton'], 2, ',', '.')."</td>
                                    <td>".number_format($row['produksi_darat_ton'], 2, ',', '.')."</td>
                                    <td>".number_format($row['luas_area_ha'], 2, ',', '.')."</td>
                                    <td>".number_format($row['rtp_kk'], 0, ',', '.')."</td>
                                </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='6' class='py-4 text-muted'>Belum ada data kecamatan untuk daerah ini.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="py-3 text-center"><p class="mb-0 small">&copy; 2026 Portal Budidaya Perikanan Sulut.</p></footer>

    <script>
        const ctx = document.getElementById('kecamatanChart').getContext('2d');
        const kecamatanChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [
                    {
                        label: 'Produksi Laut (Ton)',
                        data: <?php echo json_encode($laut); ?>,
                        backgroundColor: 'rgba(13, 110, 253, 0.85)',
                        borderColor: '#0d6efd',
                        borderWidth: 1,
                        borderRadius: 5
                    },
                    {
                        label: 'Produksi Darat (Ton)',
                        data: <?php echo json_encode($darat); ?>,
                        backgroundColor: 'rgba(25, 135, 84, 0.85)',
                        borderColor: '#198754',
                        borderWidth: 1,
                        borderRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    title: {
                        display: true,
                        text: 'Grafik Produksi Perikanan per Kecamatan',
                        font: { size: 18, weight: 'bold' }
                    }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>