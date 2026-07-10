<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

if($_SESSION['level']!="admin"){
    header("Location:../login.php");
    exit;
}

include "../config/koneksi.php";

/* ===============================
   TOTAL SALES
================================= */

$sales=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM users
WHERE level='sales'
"));

/* ===============================
   TOTAL RESTO
================================= */

$resto=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM resto
"));

/* ===============================
   TOTAL PIC
================================= */

$pic=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM pic
"));

/* ===============================
   TOTAL KUNJUNGAN
================================= */

$kunjungan=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM kunjungan
"));

/* ===============================
   KUNJUNGAN HARI INI
================================= */

$hariini=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM kunjungan
WHERE tanggal=CURDATE()
"));

?>
<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Dashboard Admin</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../assets/plugins/fontawesome-free/css/all.min.css">

<link rel="stylesheet" href="../assets/dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<?php include "menu.php"; ?>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<h2>

Dashboard Admin

</h2>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="row">

<div class="col-lg-3">

<div class="small-box bg-info">

<div class="inner">

<h3><?= $sales['total']; ?></h3>

<p>Total Sales</p>

</div>

<div class="icon">

<i class="fas fa-users"></i>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="small-box bg-success">

<div class="inner">

<h3><?= $resto['total']; ?></h3>

<p>Total Resto</p>

</div>

<div class="icon">

<i class="fas fa-store"></i>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="small-box bg-warning">

<div class="inner">

<h3><?= $pic['total']; ?></h3>

<p>Total PIC</p>

</div>

<div class="icon">

<i class="fas fa-user-tie"></i>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="small-box bg-danger">

<div class="inner">

<h3><?= $kunjungan['total']; ?></h3>

<p>Total Kunjungan</p>

</div>

<div class="icon">

<i class="fas fa-map-marker-alt"></i>

</div>

</div>

</div>

</div>

<div class="row">

<div class="col-lg-12">

<div class="small-box bg-primary">

<div class="inner">

<h3><?= $hariini['total']; ?></h3>

<p>Kunjungan Hari Ini</p>

</div>

<div class="icon">

<i class="fas fa-calendar-check"></i>

</div>

</div>

</div>

</div>

</div>

</section>

</div>

</div>

<script src="../assets/plugins/jquery/jquery.min.js"></script>

<script src="../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../assets/dist/js/adminlte.min.js"></script>

</body>

</html>