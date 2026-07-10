<?php
include "../../config/koneksi.php";

$id_resto = intval($_POST['id_resto']);

$q = mysqli_query($conn,"
SELECT
id_pic,
nama_pic
FROM pic
WHERE id_resto='$id_resto'
ORDER BY nama_pic
");

echo "<option value=''>Pilih PIC</option>";

while($d=mysqli_fetch_assoc($q)){

echo "<option value='".$d['id_pic']."'>".$d['nama_pic']."</option>";

}
?>