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

$id = intval($_GET['id']);

$q = mysqli_query($conn,"
SELECT *
FROM resto
WHERE id_resto='$id'
");

if(mysqli_num_rows($q)==0){

    header("Location:index.php");
    exit;

}

$d = mysqli_fetch_assoc($q);

$sales = mysqli_query($conn,"
SELECT
id_user,
nama
FROM users
WHERE level='sales'
AND status='Aktif'
ORDER BY nama
");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Edit Resto</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../../assets/plugins/fontawesome-free/css/all.min.css">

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

<li>

<a class="nav-link">

<?= $_SESSION['nama'];?>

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

<a href="index.php"

class="nav-link active">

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

<h3>Edit Data Resto</h3>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<form action="update.php"

method="POST"

enctype="multipart/form-data">

<input

type="hidden"

name="id_resto"

value="<?= $d['id_resto'];?>">

<input

type="hidden"

name="foto_lama"

value="<?= $d['foto'];?>">

<div class="card-body">

<div class="form-group">

<label>Kode</label>

<input

type="text"

class="form-control"

value="<?= $d['kode_resto'];?>"

readonly>

</div>

<div class="form-group">

<label>Nama Resto</label>

<input

type="text"

name="nama_resto"

class="form-control"

value="<?= $d['nama_resto'];?>"

required>

</div>

<div class="form-group">

<label>Alamat</label>

<textarea

name="alamat"

class="form-control"

rows="3"><?= $d['alamat'];?></textarea>

</div>

<div class="row">

<div class="col-md-4">

<input

type="text"

name="kecamatan"

class="form-control"

placeholder="Kecamatan"

value="<?= $d['kecamatan'];?>">

</div>

<div class="col-md-4">

<input

type="text"

name="kota"

class="form-control"

placeholder="Kota"

value="<?= $d['kota'];?>">

</div>

<div class="col-md-4">

<input

type="text"

name="provinsi"

class="form-control"

placeholder="Provinsi"

value="<?= $d['provinsi'];?>">

</div>

</div>

<br>

<div class="form-group">

<label>Telepon</label>

<input

type="text"

name="telepon"

class="form-control"

value="<?= $d['telepon'];?>">

</div>

<div class="form-group">

<label>Email</label>

<input

type="email"

name="email"

class="form-control"

value="<?= $d['email'];?>">

</div>

<div class="form-group">

<label>Sales Owner</label>

<select

name="sales_owner"

class="form-control">

<?php

while($s=mysqli_fetch_assoc($sales)){

?>

<option

value="<?= $s['id_user'];?>"

<?=($d['sales_owner']==$s['id_user'])?'selected':'';?>>

<?= $s['nama'];?>

</option>

<?php

}

?>

</select>

</div>

<div class="form-group">

<label>Status</label>

<select

name="status"

class="form-control">

<option

<?=($d['status']=="Prospek")?'selected':'';?>

>Prospek</option>

<option

<?=($d['status']=="Customer")?'selected':'';?>

>Customer</option>

<option

<?=($d['status']=="Blacklist")?'selected':'';?>

>Blacklist</option>

</select>

</div>

<div class="row">

<div class="col-md-6">

<label>Latitude</label>

<input

id="latitude"

type="text"

name="latitude"

class="form-control"

value="<?= $d['latitude'];?>">

</div>

<div class="col-md-6">

<label>Longitude</label>

<input

id="longitude"

type="text"

name="longitude"

class="form-control"

value="<?= $d['longitude'];?>">

</div>

</div>

<br>

<button

type="button"

class="btn btn-success"

onclick="gps()">

Ambil GPS

</button>

<hr>

<?php

if($d['foto']!=""){

?>

<img

src="../../uploads/resto/<?= $d['foto'];?>"

width="250"

id="preview">

<?php

}

?>

<input

type="file"

name="foto"

id="foto"

class="form-control">

</div>

<div class="card-footer">

<button

class="btn btn-primary"

type="submit">

Update

</button>

<a

href="index.php"

class="btn btn-secondary">

Kembali

</a>

</div>

</form>

</div>

</div>

</section>

</div>

<script>

foto.onchange=evt=>{

const[file]=foto.files;

if(file){

preview.src=URL.createObjectURL(file);

}

}

function gps(){

navigator.geolocation.getCurrentPosition(function(pos){

latitude.value=pos.coords.latitude;

longitude.value=pos.coords.longitude;

});

}

</script>

</body>

</html>