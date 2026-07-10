<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../login.php");
    exit;
}

if($_SESSION['level']!="admin"){
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

$query=mysqli_query($conn,"
SELECT

resto.*,

users.nama AS sales

FROM resto

LEFT JOIN users

ON users.id_user=resto.sales_owner

ORDER BY nama_resto ASC
");
?>
<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Data Resto</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../../assets/plugins/fontawesome-free/css/all.min.css">

<link rel="stylesheet" href="../../assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

<link rel="stylesheet" href="../../assets/dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

<ul class="navbar-nav">

<li class="nav-item">

<a class="nav-link" data-widget="pushmenu">

<i class="fas fa-bars"></i>

</a>

</li>

</ul>

<ul class="navbar-nav ml-auto">

<li class="nav-item">

<a class="nav-link">

<?= $_SESSION['nama']; ?>

</a>

</li>

<li>

<a href="../../logout.php"

class="nav-link text-danger">

Logout

</a>

</li>

</ul>

</nav>

<aside class="main-sidebar sidebar-dark-primary">

<a href="../dashboard.php"

class="brand-link">

<span class="brand-text">

Marketing CRM

</span>

</a>

<div class="sidebar">

<nav>

<ul class="nav nav-pills nav-sidebar flex-column">

<li class="nav-item">

<a href="../dashboard.php"

class="nav-link">

Dashboard

</a>

</li>

<li class="nav-item">

<a href="../sales/index.php"

class="nav-link">

Data Sales

</a>

</li>

<li class="nav-item">

<a href="index.php"

class="nav-link active">

Data Resto

</a>

</li>

<li class="nav-item">

<a href="../pic/index.php"

class="nav-link">

Data PIC

</a>

</li>

<li class="nav-item">

<a href="../kunjungan/index.php"

class="nav-link">

Kunjungan

</a>

</li>

</ul>

</nav>

</div>

</aside>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="row">

<div class="col-md-6">

<h3>Data Resto</h3>

</div>

<div class="col-md-6 text-right">

<a

href="tambah.php"

class="btn btn-primary">

Tambah Resto

</a>

</div>

</div>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-body">

<table

id="example1"

class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>

<th>Foto</th>

<th>Kode</th>

<th>Nama</th>

<th>Kota</th>

<th>Sales</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($d=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td>

<?php

if($d['foto']==""){

echo "-";

}else{

?>

<img

src="../../uploads/resto/<?= $d['foto'];?>"

width="80">

<?php

}

?>

</td>

<td><?= $d['kode_resto']; ?></td>

<td><?= $d['nama_resto']; ?></td>

<td><?= $d['kota']; ?></td>

<td><?= $d['sales']; ?></td>

<td><?= $d['status']; ?></td>

<td>

<a

href="edit.php?id=<?= $d['id_resto'];?>"

class="btn btn-warning btn-sm">

Edit

</a>

<a

href="hapus.php?id=<?= $d['id_resto'];?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Hapus data?')">

Hapus

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

</section>

</div>

<script src="../../assets/plugins/jquery/jquery.min.js"></script>

<script src="../../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../../assets/plugins/datatables/jquery.dataTables.min.js"></script>

<script src="../../assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script src="../../assets/dist/js/adminlte.min.js"></script>

<script>

$("#example1").DataTable();

</script>

</body>

</html>