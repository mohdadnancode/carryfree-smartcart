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
                                    <h4 class="card-title">Customers</h4>
                                    <!-- <p class="card-description">
                                        Add class <code>.table</code>
                                    </p> -->
                                    <div class="table-responsive pt-3">
                                            <table id="customerTable" class="table table-striped project-orders-table">
                                            <thead>
                                                <tr>
                                                    <!-- <th class="ml-5">Sl No</th> -->
                                                    <th>Customer</th>
                                                    <th>Phone</th>
                                                    <th>Email</th>
                                                    <th>Address</th>
                                                    <!-- <th>Registered on</th> -->
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                $stmt = $admin->ret("SELECT * FROM `customers`");
                                                $count = $stmt->rowCount();
                                                if ($count > 0) {
                                                    while ($customer = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                        ?>
                                                        <tr>
                                                            <!-- <td>
                                                            <?php echo $i++; ?>
                                                        </td> -->
                                                            <td class="py-1">
                                                                <div class="d-flex align-items-center justify-content-between"
                                                                    style="gap:2%">
                                                                    <img src="../controller/<?php echo $customer['c_profile']; ?>"
                                                                        alt="profile picture"
                                                                        style="width:60px;height:60px;object-fit:cover" />
                                                                    <span>
                                                                        <?php echo $customer['c_name']; ?>
                                                                    </span>
                                                                </div>
                                                                <small>Registered on :
                                                                    <?php echo $customer['c_created_date']; ?></small>
                                                            </td>
                                                            <td>
                                                                <?php echo $customer['c_phone']; ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $customer['c_email']; ?>
                                                            </td>
                                                            <td>
                                                                <textarea name="" id="" cols="30" rows="2" class="form-control"
                                                                    readonly><?php echo $customer['c_address']; ?></textarea>
                                                            </td>
                                                            <td>
                                                                <?php echo $customer['c_status']; ?>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <!-- <a href="./update-category.php?c_id=<?php echo $customer['c_id']; ?>"
                                                                    class="btn btn-success btn-sm btn-icon-text mr-3">
                                                                    Edit
                                                                    <i class="typcn typcn-edit btn-icon-append"></i>
                                                                </a> -->
                                                                    <?php
                                                                    if ($customer['c_status'] == "Active") {
                                                                        ?>
                                                                        <a type="button" class="btn btn-danger fw-bold m-1"
                                                                            href="./controller/customers.php?c_id=<?php echo $customer['c_id']; ?>&status=Block">Block</a>
                                                                    <?php } else { ?>
                                                                        <a type="button"
                                                                            class="btn btn-warning text-white fw-bold m-1"
                                                                            href="./controller/customers.php?c_id=<?php echo $customer['c_id']; ?>&status=Active">Unblock</a>
                                                                    <?php } ?>
                                                                    <!-- <a class="btn btn-danger btn-sm btn-icon-text">
                                                                    Delete
                                                                    <i
                                                                        class="typcn typcn-delete-outline btn-icon-append"></i>
                                                                </a> -->
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php }
                                                } else { ?>
                                                    <tr>
                                                        <td colspan="6" align="center">No customers found!</td>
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
                $('#customerTable').DataTable({
                "columnDefs": [
                    { "orderable": false, "targets": [1, 5] } // Disable sort for image and actions
                ]
            });
        });
    </script>
</body>

</html>