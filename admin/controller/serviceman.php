<?php
include '../../config.php';
$admin = new Admin();
$aid = $_SESSION['a_id'];
if (isset($_POST['update_serviceman'])) {
    $status = $_POST['status'];
    $smid = $_POST['smid'];
    $st = $admin->cud("UPDATE `serviceman` SET `sm_status`='$status',`sm_updated_date`=now() WHERE `sm_id`='$smid'", "saved");
    echo "<script>alert('Service provider status updated successfully');window.location='../view-service-providers.php'</script>";

}
?>