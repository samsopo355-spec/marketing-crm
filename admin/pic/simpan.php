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
include "../../config/function.php";

$id_resto   = antiInjection($_POST['id_resto']);
$nama_pic   = antiInjection($_POST['nama_pic']);
$jabatan    = antiInjection($_POST['jabatan']);
$keterangan = antiInjection($_POST['keterangan']);

$cek=mysqli_query($conn,"
SELECT *
FROM pic
WHERE id_resto='$id_resto'
AND nama_pic='$nama_pic'
");

if(mysqli_num_rows($cek)>0){

echo"
<script>
alert('PIC sudah ada.');
window.location='tambah.php';
</script>
";

exit;

}

$foto="";

if($_FILES['foto']['name']!=""){

$ext=strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));

$allow=array("jpg","jpeg","png","webp");

if(in_array($ext,$allow)){

$foto="PIC_".date("YmdHis").rand(1000,9999).".".$ext;

move_uploaded_file(

$_FILES['foto']['tmp_name'],

"../../uploads/pic/".$foto

);

}

}

$simpan=mysqli_query($conn,"
INSERT INTO pic
(
id_resto,
nama_pic,
jabatan,
foto,
keterangan
)
VALUES
(
'$id_resto',
'$nama_pic',
'$jabatan',
'$foto',
'$keterangan'
)
");

if($simpan){

echo"
<script>
alert('PIC berhasil disimpan');
window.location='index.php';
</script>
";

}else{

echo"
<script>
alert('Gagal menyimpan data');
history.back();
</script>
";

}

?>