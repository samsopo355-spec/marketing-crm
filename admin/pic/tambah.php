<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:../../login.php");
    exit;
}

if($_SESSION['level']!="admin"){
    header("Location:../../login.php");
    exit;
}

include "../../config/koneksi.php";

$resto=mysqli_query($conn,"
SELECT
id_resto,
nama_resto
FROM resto
ORDER BY nama_resto ASC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Tambah PIC</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../../assets/plugins/fontawesome-free/css/all.min.css">

<link rel="stylesheet" href="../../assets/dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<h3>Tambah PIC</h3>

</div>

</section>

<section class="content">

<div class="container-fluid">

<div class="card">

<form
action="simpan.php"
method="POST"
enctype="multipart/form-data">

<div class="card-body">

<div class="form-group">

<label>Resto</label>

<select
name="id_resto"
class="form-control"
required>

<option value="">-- Pilih Resto --</option>

<?php
while($r=mysqli_fetch_assoc($resto)){
?>

<option value="<?= $r['id_resto'];?>">

<?= $r['nama_resto'];?>

</option>

<?php
}
?>

</select>

</div>

<div class="form-group">

<label>Nama PIC</label>

<input
type="text"
name="nama_pic"
class="form-control"
required>

</div>

<div class="form-group">

<label>Jabatan</label>

<select
name="jabatan"
class="form-control">

<option value="Owner">Owner</option>

<option value="Manager">Manager</option>

<option value="Chef">Chef</option>

<option value="Purchasing">Purchasing</option>

<option value="Supervisor">Supervisor</option>

<option value="Kasir">Kasir</option>

<option value="Lainnya">Lainnya</option>

</select>

</div>

<div class="form-group">

<label>Keterangan</label>

<textarea
name="keterangan"
class="form-control"
rows="3"></textarea>

</div>

<div class="form-group">

<label>Foto PIC</label>

<input
type="file"
name="foto"
id="foto"
class="form-control"
accept="image/*">

<br>

<img
id="preview"
width="180"
style="display:none;">

</div>

</div>

<div class="card-footer">

<button
class="btn btn-primary"
type="submit">

Simpan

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

preview.style.display="block";

}

}

</script>

</body>

</html>