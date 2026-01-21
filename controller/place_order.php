<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['place'])) {
    if (isset($_SESSION['c_id'])) {
        $cid = $_SESSION['c_id'];
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $apart = $_POST['apart'];
        $city = $_POST['city'];
        $zip = $_POST['zip'];
        $note = $_POST['note'];
        $paymentMethod = $_POST['paymentMethod'];
        $trans_id = $_POST['trans_id'];
        $stmt = $admin->ret("SELECT * FROM `cart` inner join `products` on products.pd_id=cart.pd_id where `c_id`='$cid'");
        $grandtotal = 0;
        $total = 0;
        $num = 0;
        $unid = uniqid();
        $num = $stmt->rowCount();
        while ($cart = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $qty = $cart['cr_quantity'];
            $pdqty = $cart['pd_quantity'];
            $finalQty = $pdqty - $qty;
            $price = $cart['pd_price'];
            $pid = $cart['pd_id'];
            $total = $qty * $price;
            $updateProductQuantity = $admin->cud("UPDATE `products` SET `pd_quantity`='$finalQty' WHERE `pd_id`='$pid'", "saved");
            $insertOrder = $admin->Rcud("INSERT INTO `orders`(`or_key`, `c_id`, `or_customer_name`, `or_customer_phone`, `or_customer_email`, `or_address`, `or_apartment`, `or_city`, `or_zip`, `or_notes`, `pd_id`, `or_quantity`, `or_amount`, `or_created_date`, `or_status`,`or_item_status`) 
            VALUES ('$unid','$cid','$name','$phone','$email','$address','$apart','$city','$zip','$note','$pid','$qty','$total',now(),'Placed','Confirmed')");
            if ($paymentMethod == 'cash') {
                $insertPayment = $admin->cud("INSERT INTO `payments`(`or_key`,`py_date`, `or_id`, `py_method`, `py_amount`, `py_status`) 
                VALUES ('$unid',now(),'$insertOrder','$paymentMethod','$total','Pending')", "saved");
            } else {
                $insertPayment = $admin->cud("INSERT INTO `payments`(`or_key`,`py_date`, `or_id`, `py_method`, `py_amount`, `py_transaction_id`, `py_status`) 
                VALUES ('$unid',now(),'$insertOrder','$paymentMethod','$total','$trans_id','Paid')", "saved");
            }
        }
        $stmt = $admin->cud("DELETE FROM `cart` WHERE `c_id`= '$cid'", "saved");
        echo "<script>alert('Your order has been placed successfully!');window.location='../view-orders.php'</script>";
        // $st = $admin->ret("SELECT * FROM `products` WHERE `pd_title`='$name'");
        // $no = $st->rowCount();
        // if ($no > 0) {
        //     echo "<script>alert('Product already exists!');window.location='../add-product.php'</script>";
        // } else {
        //     $stmt = $admin->cud("INSERT INTO `products`( `sc_id`, `pd_title`, `pd_caption`, `pd_picture`, `pd_price`, `pd_quantity`, `pd_unit_of_measure`, `pd_added_date`, `pd_status`) 
        // VALUES ('$category','$name','$caption','$picture','$price','$qty','$unit',now(),'Active')", "saved");
        //     echo "<script>alert('New Product inserted successfully');window.location='../view-products.php'</script>";
        // }
    }
}
?>