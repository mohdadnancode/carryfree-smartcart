<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION["a_id"])) {
    header("Location: ./index.php");
}
$aid = $_SESSION['a_id'];
$st = $admin->ret("SELECT * FROM `admin` where `a_id` ='$aid'");
$row = $st->fetch(PDO::FETCH_ASSOC);
$orkey = $_GET['or_key'];
$st2 = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.pd_id=orders.pd_id INNER JOIN `customers` ON customers.c_id=orders.c_id where `or_key` ='$orkey'");
$order = $st2->fetch(PDO::FETCH_ASSOC);
$customerId = $order['c_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Carry Free Smart Cart</title>
    <!-- base:css -->
    <link rel="stylesheet" href="vendors/typicons/typicons.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="css/vertical-layout-light/style.css">
    <!-- endinject -->
    <link rel="shortcut icon" href="images/favicon.png" />
</head>

<body>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?php include './includes/header.php'; ?>
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <?php include './includes/settings.php'; ?>
            <!-- partial -->
            <!-- partial:partials/_sidebar.html -->
            <?php include './includes/sidebar.php'; ?>

            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-lg-12 grid-margin stretch-card">
                            <!-- <div class="col-lg-4 grid-margin grid-margin-lg-0 stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Customer Profile</h4>
                                        <img style="width:100%;height:80%;object-fit:cover"
                                            src="../controller/<?php echo $order['c_profile']; ?>" alt="">
                                    </div>
                                </div>
                            </div> -->
                            <div class="col-lg-12 grid-margin grid-margin-lg-0 stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <form method="POST" action="./controller/order.php"
                                            enctype="multipart/form-data" class="forms-sample">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <tr>
                                                        <th>Customer Info</th>
                                                    </tr>
                                                    <tr>
                                                        <th rowspan="3"><img
                                                                style="width:80%;height:50%;object-fit:cover"
                                                                src="../controller/<?php echo $order['c_profile']; ?>"
                                                                alt=""></th>

                                                        <th>Name </th>
                                                        <td>
                                                            <?php echo $order['or_customer_name'] ?>
                                                        </td>
                                                        <th>Phone </th>
                                                        <td>
                                                            <?php echo $order['or_customer_phone'] ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Email </th>
                                                        <td>
                                                            <?php echo $order['or_customer_email'] ?>
                                                        </td>
                                                        <th>Pin code </th>
                                                        <td>
                                                            <?php echo $order['or_zip'] ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Apartment/Building </th>
                                                        <td colspan="3">
                                                            <?php echo $order['or_apartment'] ?>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <table class="table">
                                                    <tr>
                                                        <th>Address </th>
                                                        <td colspan="4">
                                                            <textarea name="" id="" cols="30" rows="2"
                                                                class="form-control p-3"
                                                                readonly><?php echo $order['or_address'] ?></textarea>
                                                        </td>
                                                        <input name="orkey" type="hidden" value="<?php echo $orkey; ?>">
                                                        <th>Note </th>
                                                        <td colspan="4">
                                                            <textarea name="" id="" cols="30" rows="2"
                                                                class="form-control p-3"
                                                                readonly><?php echo $order['or_notes'] ?></textarea>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Orders </th>
                                                        <td colspan="8">
                                                            <div type="square"
                                                                class="d-flex justify-content-around flex-wrap">
                                                                <textarea name="" id="" cols="30" rows="2"
                                                                    class="form-control p-3"
                                                                    readonly><?php
                                                                    $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.pd_id=orders.pd_id INNER JOIN `customers` ON customers.c_id=orders.c_id where orders.or_key='$orkey'");
                                                                    while ($orders = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                                        ?><?php echo $orders['pd_title']; ?> -<?php echo $orders['or_quantity']; ?><?php echo $orders['pd_unit_of_measure']; ?>,<?php } ?></textarea>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    $checkPayMode = $admin->ret("SELECT * FROM `payments` INNER JOIN `orders` ON orders.or_id=payments.or_id where payments.or_key='$orkey'");
                                                    $getPayMode = $checkPayMode->fetch(PDO::FETCH_ASSOC);
                                                    $payMode = $getPayMode['py_method'];
                                                    ?>
                                                    <tr>
                                                        <th>Total Amount </th>
                                                        <td colspan="3">
                                                            <?php
                                                            $total = 0;
                                                            $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.pd_id=orders.pd_id INNER JOIN `customers` ON customers.c_id=orders.c_id where orders.or_key='$orkey'");
                                                            while ($or = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                                $total = $total + $or['or_amount'];
                                                            } ?>
                                                            ₹
                                                            <?php echo $total ?>
                                                        </td>
                                                        <th>Total Pay </th>
                                                        <td colspan="3">
                                                            <?php
                                                            $total = 0;
                                                            $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.pd_id=orders.pd_id INNER JOIN `customers` ON customers.c_id=orders.c_id where orders.or_key='$orkey' and `or_item_status`!='Cancelled'");
                                                            while ($or = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                                $total = $total + $or['or_amount'];
                                                            } ?>
                                                            ₹
                                                            <?php echo $total ?>
                                                        </td>
                                                        <th>Order Status</th>
                                                        <th>
                                                            <?php if ($order['or_status'] == 'Delivered') { ?>
                                                                <span class="alert text-success">
                                                                    <?php echo $order['or_status'] ?>
                                                                </span>
                                                            <?php } else { ?>
                                                                <span class="alert text-warning">
                                                                    <?php echo $order['or_status'] ?>
                                                                </span>
                                                            <?php } ?>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th>Payment Status</th>
                                                        <td colspan="4"><?php echo $getPayMode['py_status']; ?></td>
                                                        <th>Transaction ID</th>
                                                        <td colspan="4">
                                                            <?php echo empty($getPayMode['py_transaction_id']) ? 'not available' : $getPayMode['py_transaction_id']; ?>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <?php if ($order['or_status'] == "Cancelled" or $order['or_status'] == "Delivered") { ?>
                                                <!-- <p> n</p> -->
                                            <?php } else { ?>
                                                <div class="d-flex justify-content-center" style="gap:2%">
                                                    <div class="form-group w-100">
                                                        <label for="exampleInputPassword">Update Status</label>
                                                        <select id="select" onchange="Change()" class="form-control"
                                                            name="delivery_status" required>
                                                            <option hidden value="">
                                                                <?php echo $order['or_status'] ?>
                                                            </option>
                                                            <option value="Rejected">Rejected</option>
                                                            <option value="Packed">Packed</option>
                                                            <option value="On the way">On the way</option>
                                                            <option value="Delivered">Delivered</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php } ?>


                                            <div id="pay" class="justify-content-center" style="gap:2%;display:none">
                                                <div class="form-group w-100">
                                                    <small class='font-weight-bolder'>Make sure, you receive amount of
                                                        ₹
                                                        <?php echo $total ?> from the customer
                                                    </small><br />
                                                    <div class="d-flex w-25">
                                                        <div class="w-50">
                                                            <input required="false" id="yes" type="radio" value="yes"
                                                                name="payment" class="from-control">
                                                            <label for="yes">Yes, Received</label>
                                                            <input type="hidden" id="paymode"
                                                                value="<?php echo $payMode; ?>">
                                                        </div>
                                                        <!-- <div class="w-50"><input required="false" id="no" type="radio"
                                                                                                            value="no" name="payment" class="from-control">
                                                                                                        <label for="no">No, Didn't</label>
                                                                                                    </div> -->
                                                    </div>
                                                </div>
                                            </div>
                                            <?php if ($order['or_status'] == "Cancelled" or $order['or_status'] == "Delivered") { ?>
                                            <?php } else { ?>

                                                <div class="d-flex justify-content-center" style="gap:2%">
                                                    <div class="w-100">
                                                        <button type="reset" class="btn w-100 btn-light">Cancel</button>
                                                    </div>
                                                    <div class="w-100"><button name="update_order" type="submit"
                                                            class="btn w-100 btn-primary mr-2">
                                                            Submit
                                                        </button></div>
                                                </div>

                                            <?php } ?>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <?php include './includes/footer.php'; ?>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->

    <!-- base:js -->
    <script src="vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page-->
    <script src="vendors/chart.js/Chart.min.js"></script>
    <!-- End plugin js for this page-->
    <!-- inject:js -->
    <script src="js/off-canvas.js"></script>
    <script src="js/hoverable-collapse.js"></script>
    <script src="js/template.js"></script>
    <script src="js/settings.js"></script>
    <script src="js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="js/dashboard.js"></script>
    <!-- End custom js for this page-->
    <script>
        const Change = () => {
            var option = document.getElementById("select").value;
            var payMode = document.getElementById("paymode").value;
            var yesRadio = document.getElementById("yes");
            var noRadio = document.getElementById("no");

            if (payMode == "cash") {
                if (option == "Delivered") {
                    document.getElementById("pay").style.display = "flex";
                    yesRadio.required = true;
                    noRadio.required = true;
                } else {
                    document.getElementById("pay").style.display = "none";
                    yesRadio.required = false;
                    noRadio.required = false;
                }
            } else {
                document.getElementById("pay").style.display = "none";
                yesRadio.required = false;
                noRadio.required = false;
            }
        }
    </script>
</body>

</html>