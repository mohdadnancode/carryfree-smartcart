<?php
include '../../config.php';
$admin = new Admin();
$aid = $_SESSION['a_id'];
if (isset ($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $profile = "uploads/" . basename($_FILES['profile']["name"]);
    move_uploaded_file($_FILES['profile']['tmp_name'], $profile);
    $npass = $_POST['npass'];
    $cpass = $_POST['cpass'];
    if ($npass == $cpass) {
        if ($npass == "") {
            if ($profile == "uploads/") {
                $st = $admin->cud("UPDATE `admin` SET `a_name`='$name',`a_email`='$email' WHERE `a_id`='$aid'", "saved");
                echo "<script>alert('Profile updated successful');window.location='../admin-profile.php'</script>";
            } else {
                $st = $admin->cud("UPDATE `admin` SET `a_name`='$name',`a_email`='$email',`a_profile`='$profile' WHERE `a_id`='$aid'", "saved");
                echo "<script>alert('Profile updated successful');window.location='../admin-profile.php'</script>";
            }
        } else {
            if ($profile == "uploads/") {
                $st = $admin->cud("UPDATE `admin` SET `a_name`='$name',`a_email`='$email',`a_password`='$cpass' WHERE `a_id`='$aid'", "saved");
                echo "<script>alert('Profile updated successful');window.location='../admin-profile.php'</script>";
            } else {
                $st = $admin->cud("UPDATE `admin` SET `a_name`='$name',`a_email`='$email',`a_password`='$cpass',`a_profile`='$profile' WHERE `a_id`='$aid'", "saved");
                echo "<script>alert('Profile updated successful');window.location='../admin-profile.php'</script>";
            }
        }

    } else {
        echo "<script>alert('Password does not match!');window.location='../admin-profile.php'</script>";
    }

}

?>