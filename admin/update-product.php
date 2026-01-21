<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION["a_id"])) {
    header("Location: ./index.php");
}
$aid = $_SESSION['a_id'];
$st = $admin->ret("SELECT * FROM `admin` where `a_id` ='$aid'");
$row = $st->fetch(PDO::FETCH_ASSOC);
$pdid = $_GET['pd_id'];
$st2 = $admin->ret("SELECT * FROM `products` INNER JOIN `categories` ON categories.ct_id=products.ct_id  where `pd_id` ='$pdid'");
$product = $st2->fetch(PDO::FETCH_ASSOC);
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
                            <div class="col-lg-4 grid-margin grid-margin-lg-0 stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Product image</h4>
                                        <img style="width:100%;height:80%;object-fit:cover"
                                            src="./controller/<?php echo $product['pd_picture']; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 grid-margin grid-margin-lg-0 stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <form method="POST" action="./controller/product.php"
                                            enctype="multipart/form-data" class="forms-sample">
                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="form-group w-100">
                                                    <label for="exampleInputUsername1">Title</label>
                                                    <input value="<?php echo $product['pd_title']; ?>" name="name"
                                                        type="text" class="form-control" id="exampleInputTitle1"
                                                        placeholder="enter title here" />
                                                    <input value="<?php echo $product['pd_id']; ?>" name="pdid"
                                                        type="hidden" class="form-control" id="exampleInputTitle1"
                                                        placeholder="enter title here" />
                                                </div>
                                                <div class="form-group w-100">
                                                    <label for="exampleInputPassword">Picture</label>
                                                    <input value="<?php echo $product['pd_picture']; ?>" name="picture"
                                                        type="file" class="form-control" id="exampleInputPassword" />
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="form-group w-100">
                                                    <label for="exampleInputEmail1">Caption</label>
                                                    <textarea name="caption" class="form-control" id="exampleTextarea1"
                                                        rows="4"
                                                        placeholder="enter the caption here"><?php echo $product['pd_caption']; ?></textarea>
                                                </div>
                                                <div class="form-group w-100">
                                                    <label for="">Category</label>
                                                    <select class="form-control" name="category" required>
                                                        <option hidden value="<?php echo $product['ct_id']; ?>">
                                                            <?php echo $product['ct_title']; ?>
                                                        </option>
                                                        <?php
                                                        $stmt2 = $admin->ret("SELECT * FROM `categories` WHERE `ct_status`='Active'");
                                                        while ($subCategory = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                                                            ?>
                                                            <option value="<?php echo $subCategory['ct_id']; ?>">
                                                                <?php echo $subCategory['ct_title']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="form-group w-100">
                                                    <label for="exampleInputPassword">Price</label>
                                                    <input value="<?php echo $product['pd_price']; ?>" name="price"
                                                        type="number" placeholder="Price" class="form-control"
                                                        id="exampleInputPassword" />
                                                </div>
                                                <div class="form-group w-100">
                                                    <label for="exampleInputPassword">Unit of measure</label>
                                                    <select required class="form-control" name="unit">
                                                        <option hidden
                                                            value="<?php echo $product['pd_unit_of_measure']; ?>">
                                                            <?php echo $product['pd_unit_of_measure']; ?>
                                                        </option>
                                                        <option value="Kg">Kg</option>
                                                        <option value="Piece">Piece</option>
                                                        <option value="Pack">Pack</option>
                                                        <option value="Dozen">Dozen</option>
                                                        <option value="ML">ML</option>
                                                        <option value="Liter">Liter</option>
                                                        <option value="Gram">Gram</option>
                                                        <option value="Slice">Slice</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="form-group w-100">
                                                    <label for="exampleInputUsername1">Quantity</label>
                                                    <input value="<?php echo $product['pd_quantity']; ?>" name="qty"
                                                        type="number" class="form-control" id="exampleInputTitle1"
                                                        placeholder="Quantity" />
                                                </div>

                                                <div class="form-group w-100">
                                                    <label for="">Status</label>
                                                    <select class="form-control" name="status">
                                                        <option hidden value="<?php echo $product['pd_status']; ?>">
                                                            <?php echo $product['pd_status']; ?>
                                                        </option>
                                                        <option value="Active">Active</option>
                                                        <option value="Inactive">Inactive</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-center" style="gap:2%">
                                                <div class="w-100">
                                                    <button type="reset" class="btn w-100 btn-light">Cancel</button>
                                                </div>
                                                <div class="w-100"><button name="update_product" type="submit"
                                                        class="btn w-100 btn-primary mr-2">
                                                        Submit
                                                    </button></div>
                                            </div>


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
</body>

</html>