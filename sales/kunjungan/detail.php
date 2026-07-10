<?php
session_start();

include "../../config/koneksi.php";

$id=intval($_GET['id']);

$q=mysqli_query($conn,"
SELECT

kunjungan.*,

resto.nama_resto,

pic.nama_pic

FROM kunjungan

JOIN resto
ON resto.id_resto=kunjungan.id_resto

LEFT JOIN pic
ON pic.id_pic=kunjungan.id_pic

WHERE id_kunjungan='$id'
");

$data=mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Detail Kunjungan</title>

<link rel="stylesheet" href="../../assets/dist/css/adminlte.min.css">

</head>

<body>

<div class="container mt-3">

<div class="card">

<div class="card-header">

<h3>Detail Kunjungan</h3>

</div>

<div class="card-body">

<table class="table">

<tr>

<th width="220">Tanggal</th>

<td><?=$data['tanggal'];?> <?=$data['jam'];?></td>

</tr>

<tr>

<th>Resto</th>

<td><?=$data['nama_resto'];?></td>

</tr>

<tr>

<th>PIC</th>

<td><?=$data['nama_pic'];?></td>

</tr>

<tr>

<th>Status</th>

<td><?=$data['status'];?></td>

</tr>

<tr>

<th>Catatan</th>

<td><?=$data['catatan'];?></td>

</tr>

<tr>

<th>Latitude</th>

<td><?=$data['latitude'];?></td>

</tr>

<tr>

<th>Longitude</th>

<td><?=$data['longitude'];?></td>

</tr>

<tr>

<th>Foto Resto</th>

<td>

<?php

if($data['foto_resto']!=""){

?>

<img

src="../../uploads/kunjungan/<?=$data['foto_resto'];?>"

width="300">

<?php

}

?>

</td>

</tr>

<tr>

<th>Foto Selfie</th>

<td>

<?php

if($data['foto_selfie']!=""){

?>

<img

src="../../uploads/kunjungan/<?=$data['foto_selfie'];?>"

width="300">

<?php

}

?>

</td>

</tr>

</table>

</div>

<div class="card-footer">

<a

href="index.php"

class="btn btn-secondary">

Kembali

</a>

</div>

</div>

</div>

</body>

</html>