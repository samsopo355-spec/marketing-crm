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
include "../../config/function.php";

$id_sales  = $_SESSION['id_user'];

$tanggal   = $_POST['tanggal'];
$jam       = $_POST['jam'];
$id_resto  = intval($_POST['id_resto']);
$id_pic    = intval($_POST['id_pic']);
$status    = antiInjection($_POST['status']);
$catatan   = antiInjection($_POST['catatan']);
$latitude  = $_POST['latitude'];
$longitude = $_POST['longitude'];

/*
VALIDASI RESTO MILIK SALES
*/

$cek=mysqli_query($conn,"
SELECT sales_owner
FROM resto
WHERE id_resto='$id_resto'
");

if(mysqli_num_rows($cek)==0){

echo"
<script>
alert('Resto tidak ditemukan');
history.back();
</script>
";

exit;

}

$data=mysqli_fetch_assoc($cek);

if($data['sales_owner']!=$id_sales){

echo"
<script>
alert('Resto bukan milik Anda');
history.back();
</script>
";

exit;

}

$foto_resto="";
$foto_selfie="";

if($_FILES['foto_resto']['name']!=""){

$ext=strtolower(pathinfo($_FILES['foto_resto']['name'],PATHINFO_EXTENSION));

$nama="RESTO_".date("YmdHis").rand(1000,9999).".".$ext;

move_uploaded_file(
$_FILES['foto_resto']['tmp_name'],
"../../uploads/kunjungan/".$nama
);

$foto_resto=$nama;

}

if($_FILES['foto_selfie']['name']!=""){

$ext=strtolower(pathinfo($_FILES['foto_selfie']['name'],PATHINFO_EXTENSION));

$nama="SELFIE_".date("YmdHis").rand(1000,9999).".".$ext;

move_uploaded_file(
$_FILES['foto_selfie']['tmp_name'],
"../../uploads/kunjungan/".$nama
);

$foto_selfie=$nama;

}

$simpan=mysqli_query($conn,"
INSERT INTO kunjungan
(
id_sales,
id_resto,
id_pic,
tanggal,
jam,
status,
catatan,
latitude,
longitude,
foto_resto,
foto_selfie
)
VALUES
(
'$id_sales',
'$id_resto',
'$id_pic',
'$tanggal',
'$jam',
'$status',
'$catatan',
'$latitude',
'$longitude',
'$foto_resto',
'$foto_selfie'
)
");

if($simpan){

echo"
<script>
alert('Kunjungan berhasil disimpan');
window.location='index.php';
</script>
";

}else{

echo"
<script>
alert('Gagal menyimpan');
history.back();
</script>
";

}
?>