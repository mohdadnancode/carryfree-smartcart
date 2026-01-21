<?php
include '../../config.php';
$admin = new Admin();
if (isset($_SESSION["a_id"])) {
    // echo $_SESSION["a_id"];
    session_destroy();
    unset($_SESSION['a_id']);
    header('Location:../index.php');
}
?>