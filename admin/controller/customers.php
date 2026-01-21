<?php
include '../../config.php';
$admin = new Admin();
if (isset($_GET["c_id"])) {
    $id = $_GET["c_id"];
    $status = $_GET["status"];
    $stmt = $admin->cud("UPDATE `customers` SET `c_status`='$status',`c_updated_date`=now() where `c_id`='$id'", "deleted");
    echo "<script>alert('customer status successfully');window.location='../view-customers.php'</script>";
}
?>