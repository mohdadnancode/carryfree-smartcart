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
                        <div class="col-lg-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Payments</h4>
                                    <!-- <p class="card-description">
                                        Add class <code>.table</code>
                                    </p> -->
                                    <div class="table-responsive pt-3">
                                            <table id="paymentTable" class="table table-striped project-orders-table">
                                            <thead>
                                                <tr>
                                                    <th>Sl No</th>
                                                    <th>Profile</th>
                                                    <th>Customer</th>
                                                    <th>Amount</th>
                                                    <th>Payment Method</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                $stmt = $admin->ret("SELECT * FROM `payments` INNER JOIN `orders` ON orders.or_id=payments.or_id INNER JOIN `customers` ON customers.c_id=orders.c_id  group by payments.or_key order by py_id desc");
                                                $count = $stmt->rowCount();
                                                if ($count > 0) {
                                                    while ($payment = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                        $orkey = $payment['or_key'];
                                                        ?>
                                                        <tr>
                                                            <td>
                                                                <?php echo $i++; ?>
                                                            </td>
                                                            <td class="py-1">
                                                                <div class="d-flex align-items-center justify-content-between"
                                                                    style="gap:2%">
                                                                    <img src="../controller/<?php echo $payment['c_profile']; ?>"
                                                                        alt="product"
                                                                        style="width:60px;height:60px;object-fit:cover" />
                                                                </div>
                                                            </td>
                                                            <td>
                                                            <?php echo $payment['c_name']; ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                $total = 0;
                                                                $subStmt = $admin->ret("SELECT * FROM `orders` INNER JOIN `products` ON products.pd_id=orders.pd_id INNER JOIN `customers` ON customers.c_id=orders.c_id where `or_key`='$orkey'");
                                                                while ($or = $subStmt->fetch(PDO::FETCH_ASSOC)) {
                                                                    $total = $total + $or['or_amount'];
                                                                } ?>
                                                                ₹
                                                                <?php echo $total; ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $payment['py_method']; ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $payment['py_status']; ?>
                                                            </td>
                                                            <td>
                                                                <a href="./update-order.php?or_key=<?php echo $orkey; ?>"
                                                                    class="btn btn-success btn-sm btn-icon-text mr-3">
                                                                    <i class="typcn typcn-eye btn-icon-append"></i>
                                                                    View Order
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php }
                                                } else { ?>
                                                    <tr>
                                                        <td colspan="5" align="center">No payments found!</td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>

                                        </table>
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


    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
                $('#paymentTable').DataTable({
                "columnDefs": [
                    { "orderable": false, "targets": [1, 5] } // Disable sort for image and actions
                ]
            });
        });
    </script>
</body>

</html>