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

$id=intval($_GET['id']);

$q=mysqli_query($conn,"
SELECT *
FROM pic
WHERE id_pic='$id'
");

if(mysqli_num_rows($q)==0){

header("Location:index.php");
exit;

}

$data=mysqli_fetch_assoc($q);

$resto=mysqli_query($conn,"
SELECT
id_resto,
nama_resto
FROM resto
ORDER BY nama_resto
");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Edit PIC</title>

<link rel="stylesheet" href="../../assets/dist/css/adminlte.min.css">

</head>

<body>

<div class="container mt-3">

<div class="card">

<div class="card-header">

<h3>Edit PIC</h3>

</div>

<form
action="update.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="id_pic"
value="<?= $data['id_pic'];?>">

<input
type="hidden"
name="foto_lama"
value="<?= $data['foto'];?>">

<div class="card-body">

<label>Resto</label>

<select
name="id_resto"
class="form-control">

<?php

while($r=mysqli_fetch_assoc($resto)){

?>

<option

value="<?= $r['id_resto'];?>"

<?=($data['id_resto']==$r['id_resto'])?'selected':'';?>>

<?= $r['nama_resto'];?>

</option>

<?php

}

?>

</select>

<br>

<label>Nama PIC</label>

<input

type="text"

name="nama_pic"

class="form-control"

value="<?= $data['nama_pic'];?>">

<br>

<label>Jabatan</label>

<input

type="text"

name="jabatan"

class="form-control"

value="<?= $data['jabatan'];?>">

<br>

<label>Keterangan</label>

<textarea

name="keterangan"

class="form-control"

rows="4"><?= $data['keterangan'];?></textarea>

<br>

<?php

if($data['foto']!=""){

?>

<img

src="../../uploads/pic/<?= $data['foto'];?>"

width="180"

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

class="btn btn-primary">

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

<script>

foto.onchange=evt=>{

const[file]=foto.files;

if(file){

preview.src=URL.createObjectURL(file);

}

}

</script>

</body>

</html>