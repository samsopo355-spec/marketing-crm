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

pic.*,

resto.nama_resto

FROM pic

JOIN resto

ON resto.id_resto=pic.id_resto

ORDER BY resto.nama_resto,nama_pic
");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Data PIC</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../../assets/plugins/fontawesome-free/css/all.min.css">

<link rel="stylesheet" href="../../assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

<link rel="stylesheet" href="../../assets/dist/css/adminlte.min.css">

</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<div class="content-wrapper">

<section class="content-header">

<div class="container-fluid">

<div class="row">

<div class="col-md-6">

<h3>Data PIC Resto</h3>

</div>

<div class="col-md-6 text-right">

<a

href="tambah.php"

class="btn btn-primary">

Tambah PIC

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

<th>Resto</th>

<th>Nama PIC</th>

<th>Jabatan</th>

<th>Whatsapp</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($d=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++;?></td>

<td>

<?php

if($d['foto']==""){

echo "-";

}else{

?>

<img

src="../../uploads/pic/<?= $d['foto'];?>"

width="70">

<?php

}

?>

</td>

<td><?= $d['nama_resto'];?></td>

<td><?= $d['nama_pic'];?></td>

<td><?= $d['jabatan'];?></td>

<td><?= $d['whatsapp'];?></td>

<td>

<a

href="edit.php?id=<?= $d['id_pic'];?>"

class="btn btn-warning btn-sm">

Edit

</a>

<a

href="hapus.php?id=<?= $d['id_pic'];?>"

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

<script src="../../assets/plugins/datatables/jquery.dataTables.min.js"></script>

<script src="../../assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script>

$("#example1").DataTable();

</script>

</body>

</html>