<?php

function antiInjection($data)
{
    global $conn;

    return mysqli_real_escape_string(
        $conn,
        htmlspecialchars(trim($data))
    );
}

function kodeSales($conn)
{
    $query = mysqli_query($conn,"
        SELECT MAX(kode_sales) AS kode
        FROM users
        WHERE level='sales'
    ");

    $data = mysqli_fetch_assoc($query);

    if(empty($data['kode'])){
        return "SLS0001";
    }

    $no = (int) substr($data['kode'],3);
    $no++;

    return "SLS".sprintf("%04d",$no);
}

function kodeResto($conn)
{
    $query = mysqli_query($conn,"
        SELECT MAX(kode_resto) AS kode
        FROM resto
    ");

    $data = mysqli_fetch_assoc($query);

    if(empty($data['kode'])){
        return "RST0001";
    }

    $no = (int) substr($data['kode'],3);
    $no++;

    return "RST".sprintf("%04d",$no);
}

function uploadFoto($folder,$file)
{

    $nama = $_FILES[$file]['name'];

    $tmp  = $_FILES[$file]['tmp_name'];

    if($nama==""){
        return "";
    }

    $ext = strtolower(pathinfo($nama,PATHINFO_EXTENSION));

    $boleh = array(
        "jpg",
        "jpeg",
        "png",
        "webp"
    );

    if(!in_array($ext,$boleh)){
        return "";
    }

    $baru = date("YmdHis").rand(1000,9999).".".$ext;

    move_uploaded_file(
        $tmp,
        "../uploads/".$folder."/".$baru
    );

    return $baru;

}

function rupiah($angka)
{
    return number_format($angka,0,",",".");
}

function tanggal($tgl)
{
    return date("d-m-Y",strtotime($tgl));
}
?>