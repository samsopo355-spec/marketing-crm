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
SELECT foto
FROM pic
WHERE id_pic='$id'
");

if(mysqli_num_rows($q)==0){

header("Location:index.php");
exit;

}

$d=mysqli_fetch_assoc($q);

if($d['foto']!=""){

if(file_exists("../../uploads/pic/".$d['foto'])){

unlink("../../uploads/pic/".$d['foto']);

}

}

$hapus=mysqli_query($conn,"
DELETE FROM pic
WHERE id_pic='$id'
");

if($hapus){

echo "
<script>
alert('Data PIC berhasil dihapus');
window.location='index.php';
</script>
";

}else{

echo "
<script>
alert('Data gagal dihapus');
window.location='index.php';
</script>
";

}
?>