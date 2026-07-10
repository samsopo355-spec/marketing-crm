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

$kode_resto  = antiInjection($_POST['kode_resto']);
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
SELECT *
FROM resto
WHERE nama_resto='$nama_resto'
");

if(mysqli_num_rows($cek)>0){

    echo "
    <script>
    alert('Nama resto sudah ada.');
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

        $foto="resto_".date("YmdHis").rand(1000,9999).".".$ext;

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            "../../uploads/resto/".$foto
        );

    }

}

$simpan=mysqli_query($conn,"
INSERT INTO resto
(
kode_resto,
nama_resto,
alamat,
kecamatan,
kota,
provinsi,
telepon,
email,
instagram,
facebook,
tiktok,
kategori,
jam_buka,
jam_tutup,
status,
sales_owner,
latitude,
longitude,
foto
)
VALUES
(
'$kode_resto',
'$nama_resto',
'$alamat',
'$kecamatan',
'$kota',
'$provinsi',
'$telepon',
'$email',
'$instagram',
'$facebook',
'$tiktok',
'$kategori',
'$jam_buka',
'$jam_tutup',
'$status',
'$sales_owner',
'$latitude',
'$longitude',
'$foto'
)
");

if($simpan){

    echo "
    <script>
    alert('Data resto berhasil disimpan');
    window.location='index.php';
    </script>
    ";

}else{

    echo "
    <script>
    alert('Data gagal disimpan');
    history.back();
    </script>
    ";

}
?>