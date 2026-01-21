<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['contact'])) {
    if (isset($_SESSION['c_id'])) {
        $cid = $_SESSION['c_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $message = $_POST['message'];
        $stmt = $admin->cud("INSERT INTO `feedbacks`(`fb_date`, `c_id`, `fb_customer_name`, `fb_customer_email`, `fb_message`, `fb_type`) VALUES 
        (now(),'$cid','$name','$email','$message','Message')", "saved");
        echo "<script>alert('Thank you for leaving a message to us');window.location='../contact.php'</script>";
    } else {
        echo "<script>alert('You are not logged in!Try after login...');window.location='../login.php'</script>";
    }
}
if (isset($_SESSION['c_id'])) {
    if (isset($_POST['feedback'])) {
        $cid = $_SESSION['c_id'];
        $orkey = $_POST['orkey'];
        $message = $_POST['message'];
        $stmt = $admin->cud("INSERT INTO `feedbacks`(`fb_date`,`or_key`, `c_id`, `fb_message`, `fb_type`) VALUES 
        (now(),'$orkey','$cid','$message','Feedback')", "saved");
        echo "<script>alert('Thank you for your feedback!');window.location='../view-orders.php'</script>";
    } else {
        echo "<script>alert('You are not logged in!Try after login...');window.location='../login.php'</script>";
    }
}
?>