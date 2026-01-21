<?php
include '../../config.php';
$admin = new Admin();
if (isset($_GET["sq_id"])) {
    $sqid = $_GET["sq_id"];
    $status = $_GET["status"];
    if ($status == "Rejected") {
        $stmt = $admin->cud("UPDATE `service_requests` SET `sq_updated_date`=now(),`sq_status`='$status' WHERE `sq_id`='$sqid'", "updated");
        echo "<script>alert('Request updated successfully');window.location='../view-requests.php'</script>";
    }
}
if (isset($_POST["update_request"])) {
    $sqid = $_POST["sqid"];
    $response = $_POST["response"];
    $charge = $_POST["charge"];
    $status = "Accepted";
    $stmt = $admin->cud("UPDATE `service_requests` SET `sq_charge`='$charge',`sq_response`='$response', `sq_updated_date`=now(),`sq_status`='$status' WHERE `sq_id`='$sqid'", "updated");
    echo "<script>alert('Request updated successfully');window.location='../view-requests.php'</script>";

}
?>