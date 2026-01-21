<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $profile = "uploads/" . basename($_FILES['profile']["name"]);
    move_uploaded_file($_FILES['profile']['tmp_name'], $profile);
    $st = $admin->ret("SELECT * FROM `customers` WHERE `c_email`='$email' OR `c_phone`='$phone'");
    $no = $st->rowCount();
    if ($no > 0) {
        echo "<script>alert('Contact information already exists!');window.location='../register.php'</script>";
    } else {
        $st = $admin->cud("INSERT INTO `customers`(`c_name`, `c_phone`, `c_email`, `c_address`, `c_password`, `c_profile`, `c_created_date`, `c_status`) VALUES
         ('$name','$phone','$email','$address','$password','$profile',now(),'Registered')", "saved");
        echo "<script>alert('Registration successful');window.location='../login.php'</script>";
    }
}
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $st = $admin->ret("SELECT * FROM `customers` WHERE `c_email`='$email' AND `c_password`='$password'");
    $ro = $st->fetch(PDO::FETCH_ASSOC);
    $no = $st->rowCount();
    if ($no > 0) {
        $cid = $ro["c_id"];
        $_SESSION["c_id"] = $cid;
        echo "<script>alert('Login Successful');window.location='../index.php'</script>";
    } else {
        echo "<script>alert('Invalid Email or Password');window.location='../login.php'</script>";
    }
}
?>