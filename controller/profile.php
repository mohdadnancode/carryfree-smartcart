<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['update_profile'])) {
    if (isset($_SESSION['c_id'])) {
        $cid = $_SESSION['c_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $profile = "uploads/" . basename($_FILES['profile']["name"]);
        move_uploaded_file($_FILES['profile']['tmp_name'], $profile);
        $npass = $_POST['npass'];
        $cpass = $_POST['cpass'];
        if (empty($npass)) {
            if ($profile == "uploads/") {
                $st = $admin->cud("UPDATE `customers` SET `c_name`='$name',`c_phone`='$phone',`c_address`='$address' WHERE `c_id`='$cid'", "saved");
                echo "<script>alert('Profile updated successfully!');window.location='../view-profile.php'</script>";
            } else {
                $st = $admin->cud("UPDATE `customers` SET `c_name`='$name',`c_phone`='$phone',`c_address`='$address', `c_profile`='$profile' WHERE `c_id`='$cid'", "saved");
                echo "<script>alert('Profile updated successfully!');window.location='../view-profile.php'</script>";
            }
        } else {
            if ($npass == $cpass) {
                if ($profile == "uploads/") {
                    $st = $admin->cud("UPDATE `customers` SET `c_name`='$name',`c_phone`='$phone',`c_address`='$address', `c_password`='$cpass' WHERE `c_id`='$cid'", "saved");
                    echo "<script>alert('Profile updated successfully!');window.location='../view-profile.php'</script>";
                } else {
                    $st = $admin->cud("UPDATE `customers` SET `c_name`='$name',`c_phone`='$phone',`c_address`='$address', `c_password`='$cpass', `c_profile`='$profile' WHERE `c_id`='$cid'", "saved");
                    echo "<script>alert('Profile updated successfully!');window.location='../view-profile.php'</script>";
                }
            } else {
                echo "<script>alert('Password does not match!');window.location='../view-profile.php'</script>";
            }
        }
    }
}
?>