<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['update_order'])) {
    $orkey = $_POST['orkey'];
    if (isset($_POST['payment'])) {
        $payment = $_POST['payment'];
    }
    $delivery_status = $_POST['delivery_status'];
    if ($payment == "yes") {
        $st = $admin->cud("UPDATE `orders` SET `or_updated_date`=now(),`or_status`='$delivery_status' WHERE `or_key`='$orkey'", "saved");
        $updatePayment = $admin->cud("UPDATE `payments` SET `py_updated_date`=now(),`py_status`='Paid' where `or_key`='$orkey'", "saved");
        echo "<script>alert('Order status updated successfully!');window.location='../view-orders.php'</script>";
    } else {
        $st = $admin->cud("UPDATE `orders` SET `or_updated_date`=now(),`or_status`='$delivery_status' WHERE `or_key`='$orkey'", "saved");
        echo "<script>alert('Order status updated successfully!');window.location='../view-orders.php'</script>";
    }
}
?>