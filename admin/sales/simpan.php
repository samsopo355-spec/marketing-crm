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

$kode_sales = antiInjection($_POST['kode_sales']);
$nama       = antiInjection($_POST['nama']);
$email      = antiInjection($_POST['email']);
$jk         = antiInjection($_POST['jk']);
$no_hp      = antiInjection($_POST['no_hp']);
$wilayah    = antiInjection($_POST['wilayah']);
$alamat     = antiInjection($_POST['alamat']);
$username   = antiInjection($_POST['username']);
$password   = md5($_POST['password']);
$status     = antiInjection($_POST['status']);

$cek = mysqli_query($conn,"
SELECT *
FROM users
WHERE username='$username'
");

if(mysqli_num_rows($cek)>0){

    echo "
    <script>
        alert('Username sudah digunakan');
        window.location='tambah.php';
    </script>
    ";
    exit;

}

$foto="";

if($_FILES['foto']['name']!=""){

    $ext = strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));

    $namaFoto = "sales_".date("YmdHis").rand(1000,9999).".".$ext;

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        "../../uploads/sales/".$namaFoto
    );

    $foto=$namaFoto;

}

$simpan=mysqli_query($conn,"
INSERT INTO users
(
kode_sales,
nama,
email,
jk,
username,
password,
no_hp,
wilayah,
alamat,
foto,
level,
status
)
VALUES
(
'$kode_sales',
'$nama',
'$email',
'$jk',
'$username',
'$password',
'$no_hp',
'$wilayah',
'$alamat',
'$foto',
'sales',
'$status'
)
");

if($simpan){

    echo "
    <script>
        alert('Data Sales berhasil disimpan');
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