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

$id_pic      = intval($_POST['id_pic']);
$id_resto    = intval($_POST['id_resto']);
$nama_pic    = antiInjection($_POST['nama_pic']);
$jabatan     = antiInjection($_POST['jabatan']);
$keterangan  = antiInjection($_POST['keterangan']);
$foto_lama   = $_POST['foto_lama'];

$cek=mysqli_query($conn,"
SELECT *
FROM pic
WHERE id_resto='$id_resto'
AND nama_pic='$nama_pic'
AND id_pic<>'$id_pic'
");

if(mysqli_num_rows($cek)>0){

echo "
<script>
alert('Nama PIC sudah ada.');
history.back();
</script>
";

exit;

}

$foto=$foto_lama;

if($_FILES['foto']['name']!=""){

$ext=strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));

$allow=array("jpg","jpeg","png","webp");

if(in_array($ext,$allow)){

$foto="PIC_".date("YmdHis").rand(1000,9999).".".$ext;

move_uploaded_file(
$_FILES['foto']['tmp_name'],
"../../uploads/pic/".$foto
);

if($foto_lama!=""){

if(file_exists("../../uploads/pic/".$foto_lama)){

unlink("../../uploads/pic/".$foto_lama);

}

}

}

}

$update=mysqli_query($conn,"
UPDATE pic SET

id_resto='$id_resto',
nama_pic='$nama_pic',
jabatan='$jabatan',
foto='$foto',
keterangan='$keterangan'

WHERE id_pic='$id_pic'
");

if($update){

echo "
<script>
alert('Data PIC berhasil diupdate');
window.location='index.php';
</script>
";

}else{

echo "
<script>
alert('Data gagal diupdate');
history.back();
</script>
";

}
?>