<?php
include '../../config.php';
$admin = new Admin();
// if (isset($_POST['signup'])) {
//     $name = $_POST['name'];
//     $phone = $_POST['phone'];
//     $email = $_POST['email'];
//     $password = $_POST['password'];
//     $location = $_POST['location'];
//     $address = $_POST['address'];
//     $profile = "uploads/" . basename($_FILES['profile']["name"]);
//     move_uploaded_file($_FILES['profile']['tmp_name'], $profile);
//     $id = "uploads/ids/" . basename($_FILES['id']["name"]);
//     move_uploaded_file($_FILES['id']['tmp_name'], $id);

//     $st = $admin->ret("SELECT * FROM `labours` WHERE `l_email`='$email' OR `l_phone`='$phone'");
//     $no = $st->rowCount();
//     if ($no > 0) {
//         echo "<script>alert('Contact information already exists!');window.location='../register.php'</script>";
//     } else {
//         $st = $admin->cud("INSERT INTO `labours`(`l_name`, `l_phone`, `l_email`, `l_address`, `l_wlocation`, `l_password`, `l_profile`, `l_id_proof`, `l_created_date`, `l_status`) VALUES
//          ('$name','$phone','$email','$address','$location','$password','$profile','$id',now(),'Registered')", "saved");
//         echo "<script>alert('Registration successful');window.location='../index.php'</script>";
//     }
// }
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $st = $admin->ret("SELECT * FROM `admin` WHERE `a_email`='$email' AND `a_password`='$password'");
    $ro = $st->fetch(PDO::FETCH_ASSOC);
    $no = $st->rowCount();
    if ($no > 0) {
        $aid = $ro['a_id'];
        $_SESSION["a_id"] = $aid;
        echo "<script>alert('Login Successful');window.location='../dashboard.php'</script>";
    } else {
        echo "<script>alert('Invalid Email or Password');window.location='../index.php'</script>";
    }
}
?>