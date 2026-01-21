<?php
include '../../config.php';
$admin = new Admin();
if (isset($_GET["sr_id"])) {
    $id = $_GET["sr_id"];
    $stmt = $admin->cud("DELETE FROM `services` WHERE `sr_id`='$id'", "deleted");
    echo "<script>alert('service information deleted successfully');window.location='../view-services.php'</script>";
}
?>