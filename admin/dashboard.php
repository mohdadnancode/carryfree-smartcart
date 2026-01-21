<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION["a_id"])) {
  header("Location: ./index.php");
}
$aid = $_SESSION['a_id'];
$st = $admin->ret("SELECT * FROM `admin` where `a_id` ='$aid'");
$row = $st->fetch(PDO::FETCH_ASSOC);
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
                        <div class="col-md-4 grid-margin stretch-card">
                            <div class="card" style="cursor: pointer;" onclick="return window.location='./view-categories.php'">
                                <div class="card-body">
                                    <div
                                        class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                                        <div>
                                            <p class="mb-2 text-md-center text-lg-left">Total Products [ Categories ]
                                            </p>
                                            <?php
                      $stmt = $admin->ret("SELECT * FROM `products` WHERE `pd_status`='Active'");
                      $number = $stmt->rowCount();
                      $stmt2 = $admin->ret("SELECT * FROM `categories` WHERE `ct_status`='Active'");
                      $number2 = $stmt2->rowCount();
                      ?>
                                            <h1 class="mb-0">
                                                <?php echo $number; ?>
                                                <span style="font-size:20px">[
                                                    <?php echo $number2; ?> ]
                                                </span>
                                            </h1>
                                        </div>
                                        <i class="typcn typcn-briefcase icon-xl text-secondary"></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 grid-margin stretch-card">
                            <div class="card" style="cursor: pointer;" onclick="return window.location='./view-orders.php'">
                                <div class="card-body">
                                    <div
                                        class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                                        <div>
                                            <p class="mb-2 text-md-center text-lg-left">Total Orders</p>
                                            <?php
                      $orders = $admin->ret("SELECT * FROM `orders` WHERE `or_status`!='Cancelled' group by or_key");
                      $numberOfOrders = $orders->rowCount();
                      ?>
                                            <h1 class="mb-0">
                                                <?php echo $numberOfOrders; ?>
                                            </h1>
                                        </div>
                                        <i class="typcn typcn-shopping-cart icon-xl text-secondary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 grid-margin stretch-card">
                            <div class="card" style="cursor: pointer;" onclick="return window.location='./view-payments.php'">
                                <div class="card-body">
                                    <div
                                        class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                                        <div>
                                            <p class="mb-2 text-md-center text-lg-left">Total Transactions</p>
                                            <?php
                      $totalAmount = 0;
                      $payments = $admin->ret("SELECT * FROM `payments` WHERE `py_status`='Paid'");
                      while ($paymentsAmount = $payments->fetch(PDO::FETCH_ASSOC)) {
                        $totalAmount = $totalAmount + $paymentsAmount['py_amount'];
                      }
                      ?>
                                            <h1 class="mb-0">₹
                                                <?php echo $totalAmount; ?>
                                            </h1>
                                        </div>
                                        <i class="typcn typcn-clipboard icon-xl text-secondary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <p class="mb-2 text-md-center text-lg-left">Latest Orders</p>
                            <div class="card">
                                <div class="table-responsive pt-3">
                                    <table class="table table-striped project-orders-table">
                                        <thead>
                                            <tr>
                                                <th class="ml-5">Date</th>
                                                <th>Customer</th>
                                                <th>Address</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                      $getOrders = $admin->ret("SELECT * FROM `orders` inner join `customers` on customers.c_id=orders.c_id WHERE `or_status`!='Cancelled' GROUP BY `or_key` ORDER BY `or_id` DESC LIMIT 5");
                      $count = $getOrders->rowCount();
                      if ($count > 0) {
                        while ($order = $getOrders->fetch(PDO::FETCH_ASSOC)) {
                          $orkey = $order['or_key'];
                          ?>
                                            <tr>
                                                <td>
                                                    <?php echo $order['or_created_date']; ?>
                                                </td>
                                                <td>
                                                    <?php echo $order['c_name']; ?>
                                                </td>
                                                <td>
                                                    <?php echo $order['or_city']; ?>
                                                </td>
                                                <td>
                                                    <?php
                              $total = 0;
                              $stmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.pd_id=orders.pd_id INNER JOIN `customers` ON customers.c_id=orders.c_id where `or_key`='$orkey'");
                              while ($or = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                $total = $total + $or['or_amount'];
                              }
                              ?>
                                                    <span>₹
                                                        <?php echo $total ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php echo $order['or_status']; ?>
                                                </td>
                                            </tr>
                                            <?php }
                      } else { ?>
                                            <tr>
                                                <td colspan="6" align="center">No orders found!</td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <?php include './includes/footer.php'; ?>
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
</body>

</html>