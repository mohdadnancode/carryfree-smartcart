<?php
include '../../config.php';
$admin = new Admin();
$aid = $_SESSION['a_id'];
if (isset($_POST['insert_product'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
    $category = $_POST['category'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];
    $unit = $_POST['unit'];
    $picture = "uploads/products/" . basename($_FILES['picture']["name"]);
    move_uploaded_file($_FILES['picture']['tmp_name'], $picture);
    $st = $admin->ret("SELECT * FROM `products` WHERE `pd_title`='$name'");
    $no = $st->rowCount();
    if ($no > 0) {
        echo "<script>alert('Product already exists!');window.location='../add-product.php'</script>";
    } else {
        $stmt = $admin->cud("INSERT INTO `products`( `ct_id`, `pd_title`, `pd_caption`, `pd_picture`, `pd_price`, `pd_quantity`, `pd_unit_of_measure`, `pd_added_date`, `pd_status`) 
        VALUES ('$category','$name','$caption','$picture','$price','$qty','$unit',now(),'Active')", "saved");
        echo "<script>alert('New Product inserted successfully');window.location='../view-products.php'</script>";
    }
}
if (isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $caption = $_POST['caption'];
    $status = $_POST['status'];
    $pdid = $_POST['pdid'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $unit = $_POST['unit'];
    $qty = $_POST['qty'];
    $picture = "uploads/products/" . basename($_FILES['picture']["name"]);
    move_uploaded_file($_FILES['picture']['tmp_name'], $picture);

    if ($picture == "uploads/products/") {
        $st = $admin->cud("UPDATE `products` SET `ct_id`='$category', `pd_title`='$name',`pd_caption`='$caption',`pd_price`='$price',`pd_quantity`='$qty',`pd_unit_of_measure`='$unit',`pd_updated_date`=now(),`pd_status`='$status' WHERE `pd_id`='$pdid'", "saved");
        echo "<script>alert('Product information updated successfully');window.location='../view-products.php'</script>";
    } else {
        $st = $admin->cud("UPDATE `products` SET `ct_id`='$category', `pd_title`='$name',`pd_caption`='$caption',`pd_picture`='$picture',`pd_price`='$price',`pd_quantity`='$qty',`pd_unit_of_measure`='$unit',`pd_updated_date`=now(),`pd_status`='$status' WHERE `pd_id`='$pdid'", "saved");
        echo "<script>alert('Product information updated successfully');window.location='../view-products.php'</script>";
    }

}
?>