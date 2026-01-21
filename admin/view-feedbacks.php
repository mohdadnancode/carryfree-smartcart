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
                            <!-- i need a tab to switch between messages and feedbacks -->


                            <div class="card p-4">
                                <div class="container mt-1">
                                    <ul class="nav nav-tabs d-flex" id="tabSwitch" style="background-color:#ece9f0;">
                                        <li class="nav-item w-50">
                                            <a style="color:#3b86d1" class="nav-link active" data-toggle="tab"
                                                href="#messages">Messages</a>
                                        </li>
                                        <li class="nav-item w-50">
                                            <a style="color:#3b86d1" class="nav-link" data-toggle="tab"
                                                href="#feedbacks">Feedbacks</a>
                                        </li>
                                    </ul>

                                    <div class="tab-content mt-2">
                                        <div class="tab-pane fade show active" id="messages">
                                            <!-- Messages Content -->
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4 class="card-title">Messages</h4>
                                                    <div class="table-responsive pt-3">
                                                        <table id="feedbackTable2" class="table table-striped project-orders-table">
                                                            <!-- Your Messages Table Content Here -->
                                                            <thead>
                                                                <tr>
                                                                    <th>Customer</th>
                                                                    <th>Email</th>
                                                                    <th>Message</th>
                                                                    <th>Date</th>
                                                                    <!-- <th>Actions</th> -->
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $getMessages = $admin->ret("SELECT * FROM `feedbacks` where `fb_type`='Message'");
                                                                $count = $getMessages->rowCount();
                                                                if ($count > 0) {
                                                                    while ($message = $getMessages->fetch(PDO::FETCH_ASSOC)) { ?>
                                                                        <tr>
                                                                            <td>
                                                                                <?php echo $message['fb_customer_name']; ?>
                                                                            </td>
                                                                            <td>
                                                                                <?php echo $message['fb_customer_email']; ?>
                                                                            </td>
                                                                            <td>
                                                                                <textarea name="" id="" cols="30" rows="2"
                                                                                    readonly
                                                                                    class="form-control"><?php echo $message['fb_message']; ?></textarea>
                                                                            </td>
                                                                            <td>
                                                                                <?php echo $message['fb_date']; ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php }
                                                                } else { ?>
                                                                    <tr>
                                                                        <td colspan="6" align="center">No messages found!
                                                                        </td>
                                                                    </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="feedbacks">
                                            <!-- Feedbacks Content -->
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4 class="card-title">Feedbacks</h4>
                                                    <div class="table-responsive pt-3">
                                                                <table id="feedbackTable1" class="table table-striped project-orders-table">
                                                            <!-- Your Messages Table Content Here -->
                                                            <thead>
                                                                <tr>
                                                                    <th>OrderId</th>
                                                                    <th>Customer</th>
                                                                    <th>Email</th>
                                                                    <th>Message</th>
                                                                    <th>Date</th>
                                                                    <!-- <th>Actions</th> -->
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $getMessages = $admin->ret("SELECT * FROM `feedbacks` inner join `customers` on customers.c_id=feedbacks.c_id where `fb_type`='Feedback'");
                                                                $count = $getMessages->rowCount();
                                                                if ($count > 0) {
                                                                    while ($message = $getMessages->fetch(PDO::FETCH_ASSOC)) { ?>
                                                                        <tr>
                                                                            <td>
                                                                                <a
                                                                                    href="./update-order.php?or_key=<?php echo $message['or_key']; ?>">
                                                                                    <?php echo $message['or_key']; ?>
                                                                                </a>
                                                                            </td>
                                                                            <td>
                                                                                <?php echo $message['c_name']; ?>
                                                                            </td>
                                                                            <td>
                                                                                <?php echo $message['c_email']; ?>
                                                                            </td>
                                                                            <td>
                                                                                <textarea name="" id="" cols="30" rows="2"
                                                                                    readonly
                                                                                    class="form-control"><?php echo $message['fb_message']; ?></textarea>
                                                                            </td>
                                                                            <td>
                                                                                <?php echo $message['fb_date']; ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php }
                                                                } else { ?>
                                                                    <tr>
                                                                        <td colspan="6" align="center">No feedbacks found!
                                                                        </td>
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
                    $('#feedbackTable1').DataTable({
                "columnDefs": [
                    { "orderable": false, "targets": [1, 4] } // Disable sort for image and actions
                ]
            });
        });
        $(document).ready(function () {
                    $('#feedbackTable2').DataTable({
                "columnDefs": [
                    { "orderable": false, "targets": [1, 3] } // Disable sort for image and actions
                ]
            });
        });
    </script>
</body>

</html>