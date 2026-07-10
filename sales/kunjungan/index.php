<?php
session_start();

if(!isset($_SESSION['login'])){
header("Location:../../login.php");
exit;
}

include "../../config/koneksi.php";

$id_sales=$_SESSION['id_user'];

$query=mysqli_query($conn,"
SELECT

kunjungan.*,

resto.nama_resto,

pic.nama_pic

FROM kunjungan

JOIN resto
ON resto.id_resto=kunjungan.id_resto

LEFT JOIN pic
ON pic.id_pic=kunjungan.id_pic

WHERE kunjungan.id_sales='$id_sales'

ORDER BY tanggal DESC,jam DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Riwayat Kunjungan</title>

<link rel="stylesheet" href="../../assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">

<link rel="stylesheet" href="../../assets/dist/css/adminlte.min.css">

</head>

<body>

<div class="container mt-3">

<h3>Riwayat Kunjungan</h3>

<a href="tambah.php" class="btn btn-primary mb-3">

Tambah Kunjungan

</a>

<table id="example1" class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Resto</th>

<th>PIC</th>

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

<td><?=$no++;?></td>

<td><?=$d['tanggal'];?> <?=$d['jam'];?></td>

<td><?=$d['nama_resto'];?></td>

<td><?=$d['nama_pic'];?></td>

<td><?=$d['status'];?></td>

<td>

<a

href="detail.php?id=<?=$d['id_kunjungan'];?>"

class="btn btn-info btn-sm">

Detail

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

<script src="../../assets/plugins/jquery/jquery.min.js"></script>

<script src="../../assets/plugins/datatables/jquery.dataTables.min.js"></script>

<script src="../../assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

<script>

$("#example1").DataTable();

</script>

</body>

</html>