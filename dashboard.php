<?php
session_start();

if(!isset($_SESSION['login']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit;
}

include "config.php";

// Hitung data
function countData($conn, $table){
    $result = mysqli_query($conn, "SELECT * FROM $table");
    return mysqli_num_rows($result);
}

$dokter = countData($conn, "dokter");
$obat = countData($conn, "obat");
$pasien = countData($conn, "pasien");
$pemeriksaan = countData($conn, "pemeriksaan");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin Klinik</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:#f5f7fb;
}

.sidebar{
    position:fixed;
    width:220px;
    height:100vh;
    background:#17395f;
    color:white;
    padding:20px;
}

.logo{
    font-size:20px;
    font-weight:bold;
}

.logo small{
    display:block;
    font-size:11px;
    color:#9fc5ff;
}

.menu{
    margin-top:40px;
}

.menu h4{
    font-size:12px;
    color:#9fc5ff;
    margin:20px 0 10px;
}

.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
}

.menu a:hover{
    background:#285889;
    border-radius:8px;
}

.content{
    margin-left:220px;
    padding:30px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-top:30px;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 5px 15px #ddd;
}

.card h1{
    font-size:32px;
}

.blue{border-left:7px solid #2563eb;}
.green{border-left:7px solid green;}
.orange{border-left:7px solid orange;}
.red{border-left:7px solid red;}

.box{
    background:white;
    padding:25px;
    margin-top:30px;
    border-radius:10px;
    box-shadow:0 5px 15px #ddd;
}
</style>

</head>

<body>

<div class="sidebar">
    <div class="logo">
        🏥 Klinik Kesehatan
        <small>Sistem Manajemen Klinik</small>
    </div>

    <div class="menu">
        <h4>UTAMA</h4>
        <a href="dashboard.php">Dashboard</a>
        <a href="dokter.php">Data Dokter</a>
        <a href="pasien.php">Data Pasien</a>

        <h4>LAYANAN</h4>
        <a href="obat.php">Data Obat</a>
        <a href="pemeriksaan.php">Pemeriksaan</a>

        <h4>SISTEM</h4>
        <a href="laporan.php">📊 Laporan</a>
        <a href="pengaturan.php">⚙️ Pengaturan</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<div class="content">

    <div class="header">
        <h2>Dashboard</h2>
        <p><?= date("l, d M Y"); ?></p>
    </div>

    <div class="cards">
        <div class="card blue">
            <h1><?= $dokter ?></h1>
            <p>Dokter</p>
        </div>

        <div class="card green">
            <h1><?= $obat ?></h1>
            <p>Obat</p>
        </div>

        <div class="card orange">
            <h1><?= $pasien ?></h1>
            <p>Pasien</p>
        </div>

        <div class="card red">
            <h1><?= $pemeriksaan ?></h1>
            <p>Pemeriksaan</p>
        </div>
    </div>

    <div class="box">
        <h3>📊 Grafik Klinik</h3>
        <canvas id="chartKlinik"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chartKlinik');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Dokter', 'Obat', 'Pasien', 'Pemeriksaan'],
        datasets: [{
            label: 'Jumlah Data',
            data: [
                <?= $dokter ?>,
                <?= $obat ?>,
                <?= $pasien ?>,
                <?= $pemeriksaan ?>
            ],
            backgroundColor: [
                '#2563eb',
                'green',
                'orange',
                'red'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins:{
            legend:{
                display:false
            }
        },
        scales:{
            y:{
                beginAtZero:true
            }
        }
    }
});
</script>

</body>
</html>