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

$id_user    = intval($_POST['id_user']);
$nama       = antiInjection($_POST['nama']);
$email      = antiInjection($_POST['email']);
$jk         = antiInjection($_POST['jk']);
$no_hp      = antiInjection($_POST['no_hp']);
$wilayah    = antiInjection($_POST['wilayah']);
$alamat     = antiInjection($_POST['alamat']);
$username   = antiInjection($_POST['username']);
$status     = antiInjection($_POST['status']);
$password   = $_POST['password'];
$foto_lama  = $_POST['foto_lama'];

$cek = mysqli_query($conn,"
SELECT *
FROM users
WHERE username='$username'
AND id_user<>'$id_user'
");

if(mysqli_num_rows($cek)>0){

    echo "
    <script>
    alert('Username sudah digunakan!');
    window.location='edit.php?id=$id_user';
    </script>
    ";

    exit;
}

$foto = $foto_lama;

if($_FILES['foto']['name']!=""){

    $ext = strtolower(pathinfo($_FILES['foto']['name'],PATHINFO_EXTENSION));

    $boleh = array("jpg","jpeg","png","webp");

    if(in_array($ext,$boleh)){

        $foto = "sales_".date("YmdHis").rand(1000,9999).".".$ext;

        move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            "../../uploads/sales/".$foto
        );

        if($foto_lama!=""){

            if(file_exists("../../uploads/sales/".$foto_lama)){

                unlink("../../uploads/sales/".$foto_lama);

            }

        }

    }

}

if($password==""){

    $sql = "
    UPDATE users SET

    nama='$nama',
    email='$email',
    jk='$jk',
    no_hp='$no_hp',
    wilayah='$wilayah',
    alamat='$alamat',
    username='$username',
    status='$status',
    foto='$foto'

    WHERE id_user='$id_user'
    ";

}else{

    $password = md5($password);

    $sql = "
    UPDATE users SET

    nama='$nama',
    email='$email',
    jk='$jk',
    no_hp='$no_hp',
    wilayah='$wilayah',
    alamat='$alamat',
    username='$username',
    password='$password',
    status='$status',
    foto='$foto'

    WHERE id_user='$id_user'
    ";

}

$update = mysqli_query($conn,$sql);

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