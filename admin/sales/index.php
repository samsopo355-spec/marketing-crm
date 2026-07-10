<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

if ($_SESSION['level'] != "admin") {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";

$query = mysqli_query($conn,"
SELECT *
FROM users
WHERE level='sales'
ORDER BY kode_sales ASC
");
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Sales</title>

<link rel="stylesheet" href="../../assets/plugins/fontawesome-free/css/all.min.css">

<link rel="stylesheet" href="../../assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

<link rel="stylesheet" href="../../assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

<link rel="stylesheet" href="../../assets/dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

<ul class="navbar-nav">

<li class="nav-item">
<a class="nav-link" data-widget="pushmenu" href="#">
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

<li class="nav-item">

<a href="../../logout.php" class="nav-link text-danger">

Logout

</a>

</li>

</ul>

</nav>

<aside class="main-sidebar sidebar-dark-primary elevation-4">

<a href="../dashboard.php" class="brand-link">

<span class="brand-text font-weight-light">

Marketing CRM

</span>

</a>

<div class="sidebar">

<nav class="mt-2">

<ul class="nav nav-pills nav-sidebar flex-column">

<li class="nav-item">

<a href="../dashboard.php" class="nav-link">

<i class="nav-icon fas fa-home"></i>

<p>Dashboard</p>

</a>

</li>

<li class="nav-item">

<a href="index.php" class="nav-link active">

<i class="nav-icon fas fa-users"></i>

<p>Data Sales</p>

</a>

</li>

<li class="nav-item">

<a href="../resto/index.php" class="nav-link">

<i class="nav-icon fas fa-store"></i>

<p>Data Resto</p>

</a>

</li>

<li class="nav-item">

<a href="../pic/index.php" class="nav-link">

<i class="nav-icon fas fa-id-card"></i>

<p>Data PIC</p>

</a>

</li>

<li class="nav-item">

<a href="../kunjungan/index.php" class="nav-link">

<i class="nav-icon fas fa-map-marker-alt"></i>

<p>Kunjungan</p>

</a>

</li>

<li class="nav-item">

<a href="../../logout.php" class="nav-link">

<i class="nav-icon fas fa-sign-out-alt"></i>

<p>Logout</p>

</a>

</li>

</ul>

</nav>

</div>

</aside>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="row mb-2">

<div class="col-sm-6">

<h1>Data Sales</h1>

</div>

<div class="col-sm-6 text-right">

<a href="tambah.php" class="btn btn-primary">

<i class="fas fa-plus"></i>

Tambah Sales

</a>

</div>

</div>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<div class="card-header">

<h3 class="card-title">

Daftar Sales Marketing

</h3>

</div>

<div class="card-body">

<table id="example1" class="table table-bordered table-striped">

<thead>

<tr>

<th width="5%">No</th>

<th>Foto</th>

<th>Kode</th>

<th>Nama</th>

<th>Email</th>

<th>No HP</th>

<th>Wilayah</th>

<th>Status</th>

<th width="15%">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($d=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td align="center">

<?php

if($d['foto']==""){

?>

<img src="../../assets/img/user.png"

width="60">

<?php

}else{

?>

<img src="../../uploads/sales/<?= $d['foto'];?>"

width="60"

class="img-circle">

<?php

}

?>

</td>

<td><?= $d['kode_sales']; ?></td>

<td><?= $d['nama']; ?></td>

<td><?= $d['email']; ?></td>

<td><?= $d['no_hp']; ?></td>

<td><?= $d['wilayah']; ?></td>

<td>

<?php

if($d['status']=="Aktif"){

echo "<span class='badge badge-success'>Aktif</span>";

}else{

echo "<span class='badge badge-danger'>Nonaktif</span>";

}

?>

</td>

<td align="center">

<a

href="edit.php?id=<?= $d['id_user'];?>"

class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<a

href="hapus.php?id=<?= $d['id_user'];?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Hapus data ini ?')">

<i class="fas fa-trash"></i>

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

<footer class="main-footer">

<strong>Marketing CRM</strong>

</footer>

</div>

<script src="../../assets/plugins/jquery/jquery.min.js"></script>

<script src="../../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../../assets/plugins/datatables/jquery.dataTables.min.js"></script>

<script src="../../assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script src="../../assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>

<script src="../../assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<script src="../../assets/dist/js/adminlte.min.js"></script>

<script>

$(function(){

$("#example1").DataTable({

responsive:true,

autoWidth:false,

lengthChange:true,

pageLength:10

});

});

</script>

</body>

</html>