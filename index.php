<?php
session_start();

if(isset($_SESSION['login'])){

    if($_SESSION['level']=="admin"){

        header("Location: admin/dashboard.php");

    }else{

        header("Location: sales/dashboard.php");

    }

}else{

    header("Location: login.php");

}
?>