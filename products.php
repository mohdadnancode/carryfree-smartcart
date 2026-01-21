<?php
include './config.php';
$admin = new Admin();
if (isset($_SESSION["c_id"])) {
    $cid = $_SESSION['c_id'];
    $st = $admin->ret("SELECT * FROM `customers` where `c_id` ='$cid'");
    $customer = $st->fetch(PDO::FETCH_ASSOC);
}
if (isset($_GET['ct_id'])) {

    $scid = $_GET['ct_id'];
    $st2 = $admin->ret("SELECT * FROM `categories` WHERE `ct_id`='$scid'");
    $row2 = $st2->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ogani Template">
    <meta name="keywords" content="Ogani, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Carry Free Smart Cart</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>

<body>
    <!-- Page Preloder -->
    <!-- <div id="preloder">
        <div class="loader"></div>
    </div> -->

    <!-- Humberger Begin -->
    <?php include './includes/header.php'; ?>
    <!-- Header Section End -->

    <!-- Hero Section Begin -->
    <!-- Hero Section Begin -->
    <?php include './includes/sub-header.php'; ?>
    <!-- Hero Section End -->

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg" data-setbg="img/breadcrumb.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text text-white">
                        <?php
                        if (isset($_GET['ct_id'])) {
                            echo $row2['ct_title'];
                        } else {
                            ?>
                            <h2>
                                Products
                            </h2>
                        <?php } ?>
                        <div class="breadcrumb__option">
                            <a href="./index.php">Home</a>
                            <?php
                            if (isset($_GET['ct_id'])) {
                                echo $row2['ct_title'];
                            } else {
                                ?>
                                <span>
                                    Products
                                </span>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Blog Section Begin -->
    <section class="product spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-5">
                    <div class="sidebar">
                        <div class="sidebar__item">
                            <h4>Categories</h4>
                            <ul>
                                <li><a href="./products.php">
                                        All Products
                                    </a></li>
                                <?php
                                $stmt = $admin->ret("SELECT * FROM `categories`");
                                while ($subCategory = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    ?>
                                    <li><a href="./products.php?ct_id=<?php echo $subCategory['ct_id']; ?>">
                                            <?php echo $subCategory['ct_title']; ?>
                                        </a></li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class=" col-lg-9 col-md-7">
                    <div class="product__discount">
                        <div class="section-title product__discount__title">
                            <h2>Sale Off</h2>
                            <div class="filter__item">
                                <?php
                                if (isset($_GET['ct_id'])) {
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                        INNER JOIN `categories` ON categories.ct_id = products.ct_id 
                                        WHERE `pd_status` = 'Active' AND products.ct_id='$scid'");
                                } else if (isset($_GET['search'])) {
                                    $search = $_GET['search'];
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                    INNER JOIN `categories` ON categories.ct_id = products.ct_id 
                                    WHERE `pd_status` = 'Active' AND pd_title LIKE '%$search%'");
                                } else {
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                        INNER JOIN `categories` ON categories.ct_id = products.ct_id 
                                        WHERE `pd_status` = 'Active' ");
                                }
                                $numberOfProducts = $stmt->rowCount();
                                ?>
                                <div class="row">
                                    <div class="col-lg-4 col-md-5">
                                        <!-- <div class="filter__sort">
                                            <span>Sort By</span>
                                            <select>
                                                <option value="0">Default</option>
                                                <option value="0">Default</option>
                                            </select>
                                        </div> -->
                                    </div>
                                    <div class="col-lg-4 col-md-4">
                                        <div class="filter__found">
                                            <h6><span>
                                                    <?php echo $numberOfProducts; ?>
                                                </span> Products found</h6>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-3">
                                        <!-- <div class="filter__option">
                                            <span class="icon_grid-2x2"></span>
                                            <span class="icon_ul"></span>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <?php
                                if (isset($_GET['ct_id'])) {
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                        INNER JOIN `categories` ON categories.ct_id = products.ct_id 
                                        WHERE `pd_status` = 'Active' AND products.ct_id='$scid'");
                                } else if (isset($_GET['search'])) {
                                    $search = $_GET['search'];
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                    INNER JOIN `categories` ON categories.ct_id = products.ct_id 
                                    WHERE `pd_status` = 'Active' AND pd_title LIKE '%$search%'");
                                } else {
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                        INNER JOIN `categories` ON categories.ct_id = products.ct_id 
                                        WHERE `pd_status` = 'Active'");
                                }

                                while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    ?>
                                    <div class="col-lg-4 col-md-6 col-sm-6">
                                        <div class="product__item">
                                            <div class="product__item__pic set-bg"
                                                data-setbg="./admin/controller/<?php echo $product['pd_picture']; ?>">
                                                <ul class=" product__item__pic__hover">
                                                    <!-- <li>
                                                        <a href="#"><i class="fa fa-heart"></i></a>
                                                    </li> -->
                                                    <li>
                                                        <a
                                                            href="./view-products.php?pd_id=<?php echo $product['pd_id']; ?>"><i
                                                                class=" fa fa-retweet"></i></a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="./controller/cart.php?pd_id=<?php echo $product['pd_id']; ?>"><i
                                                                class=" fa fa-shopping-cart"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="product__item__text">
                                                <h6><a href="#">
                                                        <?php echo $product['pd_title']; ?>
                                                    </a></h6>
                                                <h5>₹
                                                    <?php echo $product['pd_price']; ?> per
                                                    <?php echo $product['pd_unit_of_measure']; ?>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>

                                <?php } ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="product__discount__slider owl-carousel">
                                <?php
                                if (isset($_GET['ct_id'])) {
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                        INNER JOIN `categories` ON categories.ct_id = products.ct_id 
                                        WHERE `pd_status` = 'Active' AND products.ct_id!='$scid'  ORDER BY `pd_id` DESC");
                                } else {
                                    $stmt = $admin->ret("SELECT * FROM `products` 
                                        INNER JOIN `categories` ON categories.ct_id = products.ct_id 
                                        WHERE `pd_status` = 'Active'  ORDER BY `pd_id` DESC");
                                }
                                while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    ?>
                                    <div class="col-lg-4">
                                        <div class="product__discount__item">
                                            <div class="product__discount__item__pic set-bg"
                                                data-setbg="./admin/controller/<?php echo $product['pd_picture']; ?>">
                                                <div class="product__discount__percent">-20%</div>
                                                <ul class="product__item__pic__hover">
                                                    <!-- <li>
                                                        <a href="#"><i class="fa fa-heart"></i></a>
                                                    </li> -->
                                                    <li>
                                                        <a
                                                            href="./view-products.php?pd_id=<?php echo $product['pd_id']; ?>"><i
                                                                class="fa fa-retweet"></i></a>
                                                    </li>
                                                    <li>
                                                        <a
                                                            href="./controller/cart.php?pd_id=<?php echo $product['pd_id']; ?>"><i
                                                                class="fa fa-shopping-cart"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="product__discount__item__text">
                                                <span>
                                                    <?php echo $product['ct_title']; ?>
                                                </span>
                                                <h5><a href="#">
                                                        <?php echo $product['pd_title']; ?>
                                                    </a></h5>
                                                <div class="product__item__price">
                                                    ₹
                                                    <?php echo $product['pd_price']; ?> per
                                                    <?php echo $product['pd_unit_of_measure']; ?>
                                                    <span>
                                                        <?php echo $product['pd_price'] * 1.2; ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <!-- Blog Section End -->
    <!-- Blog Section End -->

    <!-- Footer Section Begin -->
    <?php include './includes/footer.php'; ?>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery-ui.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>



</body>

</html>