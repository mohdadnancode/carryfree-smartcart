<?php
include '../config.php';
$admin = new Admin();
if (isset($_SESSION["c_id"])) {
    if (isset($_GET['pd_id'])) {
        $productId = $_GET['pd_id'];
        $cid = $_SESSION["c_id"];
        $s = $admin->ret("SELECT * FROM `products` WHERE `pd_id`='$productId'");
        $pr = $s->fetch(PDO::FETCH_ASSOC);
        $ctid = $pr['ct_id'];
        $productQuantity = $pr['pd_quantity'];
        $st = $admin->ret("SELECT * FROM `cart` WHERE `pd_id`='$productId' AND `c_id`='$cid'");
        $no = $st->rowCount();
        if ($productQuantity > 0) {
            if ($no > 0) {
                $userCart = $st->fetch(PDO::FETCH_ASSOC);
                $cartQuantity = $userCart['cr_quantity'];
                $updatedCartQuantity = $cartQuantity + 1;
                $updateUserCart = $admin->cud("UPDATE `cart` SET `cr_quantity`='$updatedCartQuantity',`cr_updated_date`=now() WHERE `pd_id`='$productId' AND `c_id`='$cid'", "saved");
                echo "<script>window.location='../view-cart.php';</script>";
                // echo "<script>window.location='../products.php?ct_id=$ctid';</script>";
            } else {
                $addToCart = $admin->cud("INSERT INTO `cart`(`pd_id`, `c_id`, `cr_quantity`, `cr_added_date` ) 
            VALUES ('$productId','$cid','1',now())", "saved");
                echo "<script>window.location='../view-cart.php';</script>";
                // echo "<script>window.location='../products.php?ct_id=$ctid';</script>";
            }
        } else {
            echo "<script>alert('Product outStock!');window.location='../view-cart.php'</script>";
            // echo "<script>alert('Product outStock!');window.location='../products.php?ct_id=$ctid'</script>";
        }
    }
} else {
    echo "<script>window.location='../login.php'</script>";
}

?>