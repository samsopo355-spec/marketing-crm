<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:../../login.php");
    exit;
}

if($_SESSION['level']!="sales"){
    header("Location:../../login.php");
    exit;
}

include "../../config/koneksi.php";

$id_sales=$_SESSION['id_user'];

$resto=mysqli_query($conn,"
SELECT
id_resto,
nama_resto
FROM resto
WHERE sales_owner='$id_sales'
ORDER BY nama_resto
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Kunjungan Baru</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../../assets/plugins/fontawesome-free/css/all.min.css">

<link rel="stylesheet" href="../../assets/dist/css/adminlte.min.css">

<script src="../../assets/plugins/jquery/jquery.min.js"></script>

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<h3>Kunjungan Baru</h3>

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

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="<?=date('Y-m-d');?>"
required>

</div>

<div class="form-group">

<label>Jam</label>

<input
type="time"
name="jam"
class="form-control"
value="<?=date('H:i');?>"
required>

</div>

<div class="form-group">

<label>Resto</label>

<select
name="id_resto"
id="id_resto"
class="form-control"
required>

<option value="">Pilih Resto</option>

<?php
while($r=mysqli_fetch_assoc($resto)){
?>

<option value="<?=$r['id_resto'];?>">

<?=$r['nama_resto'];?>

</option>

<?php
}
?>

</select>

</div>

<div class="form-group">

<label>PIC</label>

<select
name="id_pic"
id="id_pic"
class="form-control">

<option value="">Pilih PIC</option>

</select>

</div>

<div class="form-group">

<label>Status Kunjungan</label>

<select
name="status"
class="form-control">

<option value="Prospek">Prospek</option>

<option value="Follow Up">Follow Up</option>

<option value="Closing">Closing</option>

<option value="Tidak Berminat">Tidak Berminat</option>

</select>

</div>

<div class="form-group">

<label>Catatan</label>

<textarea
name="catatan"
rows="5"
class="form-control"></textarea>

</div>

<div class="row">

<div class="col-md-6">

<label>Latitude</label>

<input
type="text"
id="latitude"
name="latitude"
class="form-control"
readonly>

</div>

<div class="col-md-6">

<label>Longitude</label>

<input
type="text"
id="longitude"
name="longitude"
class="form-control"
readonly>

</div>

</div>

<br>

<button
type="button"
class="btn btn-success"
onclick="ambilGPS()">

Ambil Lokasi

</button>

<hr>

<div class="form-group">

<label>Foto Resto</label>

<input
type="file"
name="foto_resto"
id="foto_resto"
class="form-control"
accept="image/*">

<br>

<img
id="preview1"
width="220"
style="display:none;">

</div>

<div class="form-group">

<label>Selfie Bersama PIC</label>

<input
type="file"
name="foto_selfie"
id="foto_selfie"
class="form-control"
accept="image/*">

<br>

<img
id="preview2"
width="220"
style="display:none;">

</div>

</div>

<div class="card-footer">

<button
class="btn btn-primary">

Simpan Kunjungan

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

</div>

<script>

$("#id_resto").change(function(){

var id=$(this).val();

$.ajax({

url:"get_pic.php",

method:"POST",

data:{id_resto:id},

success:function(data){

$("#id_pic").html(data);

}

});

});

function ambilGPS(){

navigator.geolocation.getCurrentPosition(function(pos){

latitude.value=pos.coords.latitude;

longitude.value=pos.coords.longitude;

});

}

foto_resto.onchange=evt=>{

const[file]=foto_resto.files;

if(file){

preview1.src=URL.createObjectURL(file);

preview1.style.display="block";

}

}

foto_selfie.onchange=evt=>{

const[file]=foto_selfie.files;

if(file){

preview2.src=URL.createObjectURL(file);

preview2.style.display="block";

}

}

</script>

</body>

</html>