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

$id = intval($_GET['id']);

$q = mysqli_query($conn,"
SELECT foto
FROM resto
WHERE id_resto='$id'
");

if(mysqli_num_rows($q)==0){

    header("Location:index.php");
    exit;

}

$d = mysqli_fetch_assoc($q);

if($d['foto']!=""){

    if(file_exists("../../uploads/resto/".$d['foto'])){

        unlink("../../uploads/resto/".$d['foto']);

    }

}

/*
Hapus seluruh PIC milik resto
*/
mysqli_query($conn,"
DELETE FROM pic
WHERE id_resto='$id'
");

/*
Hapus seluruh kunjungan resto
*/
mysqli_query($conn,"
DELETE FROM kunjungan
WHERE id_resto='$id'
");

/*
Hapus data resto
*/
$hapus=mysqli_query($conn,"
DELETE FROM resto
WHERE id_resto='$id'
");

if($hapus){

    echo "
    <script>
    alert('Data berhasil dihapus');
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