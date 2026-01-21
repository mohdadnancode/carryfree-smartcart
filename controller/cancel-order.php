<?php
include '../config.php';
$admin = new Admin();
if (isset($_SESSION["c_id"])) {
    if (isset($_GET["or_id"])) {
        $orderId = $_GET['or_id'];
        $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.pd_id=orders.pd_id WHERE `or_id`='$orderId'");
        // 1. Get order details by order
        $orderDetails = $stmt->fetch(PDO::FETCH_ASSOC);
        $orkey = $orderDetails['or_key'];
        $productId = $orderDetails['pd_id'];
        $oldProductQuantity = $orderDetails['pd_quantity'];
        $productQuantityFromOrder = $orderDetails['or_quantity'];
        $updatedProductQuantity = $oldProductQuantity + $productQuantityFromOrder;

        $checkForCancelledOrder = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.pd_id=orders.pd_id WHERE `or_item_status`='Confirmed' AND `or_key`='$orkey'");
        $numberOfConfirmedOrders = $checkForCancelledOrder->rowCount();
        if ($numberOfConfirmedOrders == 1) {
            $cancelItem = $admin->cud("UPDATE `orders` SET `or_status`='Cancelled',`or_item_status`='Cancelled' WHERE `or_id`='$orderId'", "saved");
            $cancelItemFromPayment = $admin->cud("UPDATE `payments` SET `py_status`='Cancelled' WHERE `or_key`='$orkey'", "saved");
            $updateStatus = $admin->cud("UPDATE `products` SET `pd_quantity`='$updatedProductQuantity' WHERE `pd_id`='$productId'", "saved");
            echo "<script>window.location='../view-order-details.php?or_key=$orkey';</script>";
        } else {
            // 2. Update product quantity
            $cancelItem = $admin->cud("UPDATE `orders` SET `or_item_status`='Cancelled' WHERE `or_id`='$orderId'", "saved");
            $updateStatus = $admin->cud("UPDATE `products` SET `pd_quantity`='$updatedProductQuantity' WHERE `pd_id`='$productId'", "saved");
            echo "<script>window.location='../view-order-details.php?or_key=$orkey';</script>";
        }

    }
}
if (isset($_SESSION["c_id"])) {
    if (isset($_GET["or_key"])) {
        echo $orkey = $_GET['or_key'];
        $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.pd_id=orders.pd_id WHERE `or_key`='$orkey'");
        // 1. Get order details by order
        while ($orderDetails = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $orderId = $orderDetails['or_id'];
            $productId = $orderDetails['pd_id'];
            $oldProductQuantity = $orderDetails['pd_quantity'];
            $productQuantityFromOrder = $orderDetails['or_quantity'];
            $updatedProductQuantity = $oldProductQuantity + $productQuantityFromOrder;
            // 2. Update product quantity
            $cancelItem = $admin->cud("UPDATE `orders` SET `or_status`='Cancelled',`or_item_status`='Cancelled' WHERE `or_key`='$orkey'", "saved");
            $cancelItem = $admin->cud("UPDATE `payments` SET `py_status`='Cancelled' WHERE `or_key`='$orkey'", "saved");
            $updateStatus = $admin->cud("UPDATE `products` SET `pd_quantity`='$updatedProductQuantity' WHERE `pd_id`='$productId'", "saved");
        }
        echo "<script>window.location='../view-order-details.php?or_key=$orkey';</script>";
    }
}
?>