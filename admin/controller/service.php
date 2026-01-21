<?php
include '../../config.php';
$admin = new Admin();
$lid = $_SESSION['l_id'];
if (isset($_POST['insert_service'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
    $ctid = $_POST['ctid'];
    $charge = $_POST['charge'];
    $unit = $_POST['unit'];
    $picture = "uploads/posts/" . basename($_FILES['picture']["name"]);
    move_uploaded_file($_FILES['picture']['tmp_name'], $picture);
    $st = $admin->ret("SELECT * FROM `services` WHERE `sr_title`='$name'");
    $no = $st->rowCount();
    if ($no > 0) {
        echo "<script>alert($name+' service already exists!');window.location='../add-service.php'</script>";
    } else {
        $stmt = $admin->cud("INSERT INTO `services`( `sr_title`, `sr_caption`, `sr_picture`,`sr_charge`,`sr_charge_unit`,`ct_id`, `l_id`, `sr_added_date`, `sr_status`) VALUES
         ('$name','$caption','$picture','$charge','$unit','$ctid','$lid',now(),'Active')", "saved");
        echo "<script>alert('New service inserted successfully');window.location='../view-services.php'</script>";
    }
}
if (isset($_POST['update_service'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
    $status = $_POST['status'];
    $ctid = $_POST['ctid'];
    $srid = $_POST['srid'];
    $charge = $_POST['charge'];
    $unit = $_POST['unit'];
    $picture = "uploads/posts/" . basename($_FILES['picture']["name"]);
    move_uploaded_file($_FILES['picture']['tmp_name'], $picture);

    if ($picture == "uploads/posts/") {
        $st = $admin->cud("UPDATE `services` SET `sr_title`='$name',`sr_caption`='$caption',`ct_id`='$ctid',`sr_charge`='$charge',`sr_charge_unit`='$unit',`sr_updated_date`=now(),`sr_status`='$status' WHERE `sr_id`='$srid'", "saved");
        echo "<script>alert('service information updated successfully');window.location='../view-services.php'</script>";
    } else {
        $st = $admin->cud("UPDATE `services` SET `sr_title`='$name',`sr_caption`='$caption',`ct_id`='$ctid',`sr_charge`='$charge',`sr_charge_unit`='$unit',`sr_picture`='$picture',`sr_updated_date`=now(),`sr_status`='$status' WHERE `sr_id`='$srid'", "saved");
        echo "<script>alert('service information updated successfully');window.location='../view-services.php'</script>";
    }

}
?>