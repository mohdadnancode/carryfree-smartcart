<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['insert_deliveryman'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $location = $_POST['location'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $profile = "uploads/delivery/" . basename($_FILES['profile']["name"]);
    move_uploaded_file($_FILES['profile']['tmp_name'], $profile);

    $st = $admin->ret("SELECT * FROM `deliveryman` WHERE `dl_email`='$email' OR `dl_phone`='$phone'");
    $no = $st->rowCount();
    if ($no > 0) {
        echo "<script>alert('Contact information already exists!');window.location='../add-delivery.php'</script>";
    } else {
        $st = $admin->cud("INSERT INTO `deliveryman`(`dl_name`, `dl_phone`, `dl_email`,  `dl_location`,`dl_city`, `dl_address`,`dl_password`, `dl_created_date`, `dl_status`) VALUES
         ('$name','$phone','$email','$location','$city','$address','$password',now(),'Active')", "saved");
        echo "<script>alert('New Delivery person information inserted successfully');window.location='../view-deliveries.php'</script>";
    }
}
if (isset($_POST['update_delivery'])) {
    $dlid = $_POST['dlid'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $location = $_POST['location'];
    $city = $_POST['city'];
    $address = $_POST['address'];
    $status = $_POST['status'];
    $profile = "uploads/delivery/" . basename($_FILES['profile']["name"]);
    move_uploaded_file($_FILES['profile']['tmp_name'], $profile);
    if ($profile == "uploads/delivery/") {
        $st = $admin->cud("UPDATE `deliveryman` SET `dl_name`='$name',`dl_phone`='$phone',`dl_email`='$email',`dl_location`='$location',`dl_city`='$city',`dl_address`='$address',`dl_updated_date`=now(),`dl_status`='$status' WHERE `dl_id`='$dlid'", "saved");
        echo "<script>alert('Delivery person information updated successfully!');window.location='../view-deliveries.php'</script>";
    } else {
        $st = $admin->cud("UPDATE `deliveryman` SET `dl_name`='$name',`dl_phone`='$phone',`dl_email`='$email',`dl_location`='$location',`dl_city`='$city',`dl_address`='$address',`dl_updated_date`=now(),`dl_status`='$status' WHERE `dl_id`='$dlid'", "saved");
        echo "<script>alert('Delivery person information updated successfully!');window.location='../view-deliveries.php'</script>";
    }
}
?>