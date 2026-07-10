<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

if($_SESSION['level']!="sales"){
    header("Location:../login.php");
    exit;
}

include "../config/koneksi.php";

$id_sales=$_SESSION['id_user'];

$total_resto=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM resto
WHERE sales_owner='$id_sales'
"));

$total_kunjungan=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM kunjungan
WHERE id_sales='$id_sales'
"));

$today=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM kunjungan
WHERE id_sales='$id_sales'
AND tanggal=CURDATE()
"));
?>
<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Dashboard Sales</title>

<link rel="stylesheet" href="../assets/plugins/fontawesome-free/css/all.min.css">

<link rel="stylesheet" href="../assets/dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<div class="content-wrapper">

<section class="content">

<div class="container-fluid">

<br>

<div class="row">

<div class="col-md-4">

<div class="small-box bg-info">

<div class="inner">

<h3><?= $total_resto['total']; ?></h3>

<p>Total Resto</p>

</div>

<div class="icon">

<i class="fas fa-store"></i>

</div>

</div>

</div>

<div class="col-md-4">

<div class="small-box bg-success">

<div class="inner">

<h3><?= $today['total']; ?></h3>

<p>Kunjungan Hari Ini</p>

</div>

<div class="icon">

<i class="fas fa-calendar"></i>

</div>

</div>

</div>

<div class="col-md-4">

<div class="small-box bg-warning">

<div class="inner">

<h3><?= $total_kunjungan['total']; ?></h3>

<p>Total Kunjungan</p>

</div>

<div class="icon">

<i class="fas fa-map-marker-alt"></i>

</div>

</div>

</div>

</div>

</div>

</section>

</div>

</div>

</body>

</html>