<?php
include '../../config.php';
$admin = new Admin();
$aid = $_SESSION['a_id'];
if (isset($_POST['insert_category'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
    $picture = "uploads/sub-categories/" . basename($_FILES['picture']["name"]);
    move_uploaded_file($_FILES['picture']['tmp_name'], $picture);
    $st = $admin->ret("SELECT * FROM `categories` WHERE `ct_title`='$name'");
    $no = $st->rowCount();
    if ($no > 0) {
        echo "<script>alert('Category already exists!');window.location='../add-categories.php'</script>";
    } else {
        $stmt = $admin->cud("INSERT INTO `categories`( `ct_title`, `ct_caption`, `ct_picture`, `ct_added_date`, `ct_status`) VALUES
         ('$name','$caption','$picture',now(),'Active')", "saved");
        echo "<script>alert('New Category inserted successfully');window.location='../view-categories.php'</script>";
    }
}
if (isset($_POST['update_category'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
    $status = $_POST['status'];
    $ctid = $_POST['ctid'];
    $picture = "uploads/sub-categories/" . basename($_FILES['picture']["name"]);
    move_uploaded_file($_FILES['picture']['tmp_name'], $picture);

    if ($picture == "uploads/sub-categories/") {
        $st = $admin->cud("UPDATE `categories` SET `ct_title`='$name',`ct_caption`='$caption',`ct_updated_date`=now(),`ct_status`='$status' WHERE `ct_id`='$ctid'", "saved");
        echo "<script>alert('Category information updated successfully');window.location='../view-categories.php'</script>";
    } else {
        $st = $admin->cud("UPDATE `categories` SET `ct_title`='$name',`ct_caption`='$caption',`ct_picture`='$picture',`ct_updated_date`=now(),`ct_status`='$status' WHERE `ct_id`='$ctid'", "saved");
        echo "<script>alert('Category information updated successfully');window.location='../view-categories.php'</script>";
    }

}
?>