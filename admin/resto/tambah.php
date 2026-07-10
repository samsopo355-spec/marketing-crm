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
include "../../config/function.php";

$kode = kodeResto($conn);

$sales = mysqli_query($conn,"
SELECT id_user,nama
FROM users
WHERE level='sales'
AND status='Aktif'
ORDER BY nama ASC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tambah Resto</title>

<link rel="stylesheet" href="../../assets/plugins/fontawesome-free/css/all.min.css">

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

<span class="brand-text">

Marketing CRM

</span>

</a>

<div class="sidebar">

<nav>

<ul class="nav nav-pills nav-sidebar flex-column">

<li class="nav-item">

<a href="../dashboard.php" class="nav-link">

Dashboard

</a>

</li>

<li class="nav-item">

<a href="index.php" class="nav-link active">

Data Resto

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

<h3>Tambah Data Resto</h3>

</div>

<div class="col-md-6 text-right">

<a href="index.php" class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<form action="simpan.php" method="POST" enctype="multipart/form-data">

<div class="card-body">

<div class="form-group">

<label>Kode Resto</label>

<input
type="text"
name="kode_resto"
class="form-control"
value="<?= $kode;?>"
readonly>

</div>

<div class="form-group">

<label>Nama Resto</label>

<input
type="text"
name="nama_resto"
class="form-control"
required>

</div>

<div class="form-group">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"
rows="3"
required></textarea>

</div>

<div class="row">

<div class="col-md-4">

<div class="form-group">

<label>Kecamatan</label>

<input
type="text"
name="kecamatan"
class="form-control">

</div>

</div>

<div class="col-md-4">

<div class="form-group">

<label>Kota</label>

<input
type="text"
name="kota"
class="form-control">

</div>

</div>

<div class="col-md-4">

<div class="form-group">

<label>Provinsi</label>

<input
type="text"
name="provinsi"
class="form-control">

</div>

</div>

</div>

<div class="form-group">

<label>No Telepon</label>

<input
type="text"
name="telepon"
class="form-control">

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
name="email"
class="form-control">

</div>

<div class="form-group">

<label>Instagram</label>

<input
type="text"
name="instagram"
class="form-control">

</div>

<div class="form-group">

<label>Facebook</label>

<input
type="text"
name="facebook"
class="form-control">

</div>

<div class="form-group">

<label>Tiktok</label>

<input
type="text"
name="tiktok"
class="form-control">

</div>

<div class="row">

<div class="col-md-6">

<div class="form-group">

<label>Jam Buka</label>

<input
type="time"
name="jam_buka"
class="form-control">

</div>

</div>

<div class="col-md-6">

<div class="form-group">

<label>Jam Tutup</label>

<input
type="time"
name="jam_tutup"
class="form-control">

</div>

</div>

</div>

<div class="form-group">

<label>Kategori</label>

<select
name="kategori"
class="form-control">

<option value="">Pilih</option>

<option>Restaurant</option>

<option>Cafe</option>

<option>Hotel</option>

<option>Katering</option>

<option>Lainnya</option>

</select>

</div>

<div class="form-group">

<label>Sales Owner</label>

<select
name="sales_owner"
class="form-control"
required>

<option value="">Pilih Sales</option>

<?php
while($s=mysqli_fetch_assoc($sales)){
?>

<option value="<?= $s['id_user'];?>">

<?= $s['nama'];?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Prospek">Prospek</option>

<option value="Customer">Customer</option>

<option value="Blacklist">Blacklist</option>

</select>

</div>

<div class="row">

<div class="col-md-6">

<div class="form-group">

<label>Latitude</label>

<input
type="text"
id="latitude"
name="latitude"
class="form-control"
readonly>

</div>

</div>

<div class="col-md-6">

<div class="form-group">

<label>Longitude</label>

<input
type="text"
id="longitude"
name="longitude"
class="form-control"
readonly>

</div>

</div>

</div>

<div class="form-group">

<button
type="button"
class="btn btn-success"
onclick="getLocation()">

Ambil Lokasi GPS

</button>

</div>

<div class="form-group">

<label>Foto Resto</label>

<input
type="file"
name="foto"
id="foto"
class="form-control"
accept="image/*">

<br>

<img
id="preview"
width="220"
style="display:none;">

</div>

</div>

<div class="card-footer">

<button
type="submit"
class="btn btn-primary">

Simpan

</button>

<a
href="index.php"
class="btn btn-secondary">

Batal

</a>

</div>

</form>

</div>

</div>

</section>

</div>

<script src="../../assets/plugins/jquery/jquery.min.js"></script>

<script src="../../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../../assets/dist/js/adminlte.min.js"></script>

<script>

document.getElementById("foto").onchange=function(e){

const file=e.target.files[0];

if(file){

preview.src=URL.createObjectURL(file);

preview.style.display="block";

}

}

function getLocation(){

if(navigator.geolocation){

navigator.geolocation.getCurrentPosition(function(position){

document.getElementById("latitude").value=position.coords.latitude;

document.getElementById("longitude").value=position.coords.longitude;

});

}else{

alert("Browser tidak mendukung GPS");

}

}

</script>

</body>

</html>