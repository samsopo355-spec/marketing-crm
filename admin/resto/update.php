<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

if ($_SESSION['level'] != "admin") {
    header("Location: ../../login.php");
    exit;
}

include "../../config/koneksi.php";
include "../../config/function.php";

$id_resto    = intval($_POST['id_resto']);
$foto_lama   = $_POST['foto_lama'];

$nama_resto  = antiInjection($_POST['nama_resto']);
$alamat      = antiInjection($_POST['alamat']);
$kecamatan   = antiInjection($_POST['kecamatan']);
$kota        = antiInjection($_POST['kota']);
$provinsi    = antiInjection($_POST['provinsi']);
$telepon     = antiInjection($_POST['telepon']);
$email       = antiInjection($_POST['email']);
$instagram   = antiInjection($_POST['instagram']);
$facebook    = antiInjection($_POST['facebook']);
$tiktok      = antiInjection($_POST['tiktok']);
$kategori    = antiInjection($_POST['kategori']);
$jam_buka    = antiInjection($_POST['jam_buka']);
$jam_tutup   = antiInjection($_POST['jam_tutup']);
$status      = antiInjection($_POST['status']);
$sales_owner = intval($_POST['sales_owner']);
$latitude    = antiInjection($_POST['latitude']);
$longitude   = antiInjection($_POST['longitude']);

$cek = mysqli_query($conn,"
SELECT id_resto
FROM resto
WHERE nama_resto='$nama_resto'
AND id_resto<>'$id_resto'
");

if(mysqli_num_rows($cek)>0){

    echo "
    <script>
    alert('Nama resto sudah ada');
    window.location='edit.php?id=$id_resto';
    </script>
    ";

    exit;
}

$foto = $foto_lama;

if($_FILES['foto']['name']!=""){

    $ext = strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));

    $allow = array("jpg","jpeg","png","webp");

    if(in_array($ext,$allow)){

        $foto = "resto_".date("YmdHis").rand(1000,9999).".".$ext;

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            "../../uploads/resto/".$foto
        );

        if($foto_lama!=""){

            if(file_exists("../../uploads/resto/".$foto_lama)){

                unlink("../../uploads/resto/".$foto_lama);

            }

        }

    }

}

$update=mysqli_query($conn,"
UPDATE resto SET

nama_resto='$nama_resto',
alamat='$alamat',
kecamatan='$kecamatan',
kota='$kota',
provinsi='$provinsi',
telepon='$telepon',
email='$email',
instagram='$instagram',
facebook='$facebook',
tiktok='$tiktok',
kategori='$kategori',
jam_buka='$jam_buka',
jam_tutup='$jam_tutup',
status='$status',
sales_owner='$sales_owner',
latitude='$latitude',
longitude='$longitude',
foto='$foto'

WHERE id_resto='$id_resto'
");

if($update){

    echo "
    <script>
    alert('Data berhasil diupdate');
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