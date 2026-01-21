<?php
include '../config.php';
$admin = new Admin();
if (isset($_SESSION["c_id"])) {
    // echo $_SESSION["c_id"];
    session_destroy();
    unset($_SESSION['c_id']);
    header('Location:../index.php');
}
?>