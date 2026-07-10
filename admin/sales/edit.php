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

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = intval($_GET['id']);

$query = mysqli_query($conn,"
SELECT *
FROM users
WHERE id_user='$id'
AND level='sales'
");

if(mysqli_num_rows($query)==0){
    header("Location:index.php");
    exit;
}

$data=mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Sales</title>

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

</ul>

</nav>

</div>

</aside>

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="row">

<div class="col-sm-6">

<h1>Edit Sales</h1>

</div>

<div class="col-sm-6 text-right">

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

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id_user" value="<?= $data['id_user']; ?>">

<input type="hidden" name="foto_lama" value="<?= $data['foto']; ?>">

<div class="card-body">

<div class="form-group">

<label>Kode Sales</label>

<input type="text"

class="form-control"

value="<?= $data['kode_sales']; ?>"

readonly>

</div>

<div class="form-group">

<label>Nama Sales</label>

<input type="text"

name="nama"

class="form-control"

value="<?= $data['nama']; ?>"

required>

</div>

<div class="form-group">

<label>Email</label>

<input type="email"

name="email"

class="form-control"

value="<?= $data['email']; ?>">

</div>

<div class="form-group">

<label>Jenis Kelamin</label>

<select name="jk"

class="form-control">

<option value="Laki-laki"

<?=($data['jk']=="Laki-laki")?"selected":"";?>>

Laki-laki

</option>

<option value="Perempuan"

<?=($data['jk']=="Perempuan")?"selected":"";?>>

Perempuan

</option>

</select>

</div>

<div class="form-group">

<label>No HP</label>

<input type="text"

name="no_hp"

class="form-control"

value="<?= $data['no_hp']; ?>">

</div>

<div class="form-group">

<label>Wilayah</label>

<input type="text"

name="wilayah"

class="form-control"

value="<?= $data['wilayah']; ?>">

</div>

<div class="form-group">

<label>Alamat</label>

<textarea

name="alamat"

class="form-control"

rows="3"><?= $data['alamat']; ?></textarea>

</div>

<div class="form-group">

<label>Username</label>

<input type="text"

name="username"

class="form-control"

value="<?= $data['username']; ?>"

required>

</div>

<div class="form-group">

<label>Password Baru</label>

<input type="password"

name="password"

class="form-control">

<small class="text-danger">

Kosongkan jika tidak diganti

</small>

</div>

<div class="form-group">

<label>Status</label>

<select

name="status"

class="form-control">

<option value="Aktif"

<?=($data['status']=="Aktif")?"selected":"";?>>

Aktif

</option>

<option value="Nonaktif"

<?=($data['status']=="Nonaktif")?"selected":"";?>>

Nonaktif

</option>

</select>

</div>

<div class="form-group">

<label>Foto Lama</label>

<br>

<?php

if($data['foto']==""){

?>

<img

src="../../assets/img/user.png"

width="120">

<?php

}else{

?>

<img

src="../../uploads/sales/<?= $data['foto'];?>"

width="120"

id="preview">

<?php

}

?>

</div>

<div class="form-group">

<label>Ganti Foto</label>

<input

type="file"

name="foto"

id="foto"

class="form-control"

accept="image/*">

</div>

</div>

<div class="card-footer">

<button

type="submit"

class="btn btn-primary">

<i class="fas fa-save"></i>

Update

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

<footer class="main-footer">

Marketing CRM

</footer>

</div>

<script src="../../assets/plugins/jquery/jquery.min.js"></script>

<script src="../../assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../../assets/dist/js/adminlte.min.js"></script>

<script>

document.getElementById("foto").onchange=function(e){

const file=e.target.files[0];

if(file){

document.getElementById("preview").src=URL.createObjectURL(file);

}

}

</script>

</body>

</html>