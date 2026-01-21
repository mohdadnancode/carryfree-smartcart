<?php
include './config.php';
$admin = new Admin();
if (isset($_SESSION["c_id"])) {
    $cid = $_SESSION['c_id'];
    $stt = $admin->ret("SELECT * FROM `customers` where `c_id` ='$cid'");
    $customer = $stt->fetch(PDO::FETCH_ASSOC);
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
    <section class="hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="hero__categories">
                        <div class="hero__categories__all">
                            <i class="fa fa-bars"></i>
                            <span>All Categories</span>
                        </div>
                        <ul>
                            <li><a href="./products.php">
                                    All Products
                                </a></li>
                            <?php
                            $stmt = $admin->ret("SELECT * FROM `categories`");
                            while ($category = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                ?>
                                <li><a href="./products.php?ct_id=<?php echo $category['ct_id']; ?>">
                                        <?php echo $category['ct_title']; ?>
                                    </a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="hero__search">
                        <div class="hero__search__form">
                            <form action="./products.php?">
                                <!-- <div class="hero__search__categories">
                                    All Categories
                                    <span class="arrow_carrot-down"></span>
                                </div> -->
                                <input class="w-100 form-control" name="search" type="text"
                                    placeholder="What do yo u need?">
                                <button type="submit" class="site-btn">SEARCH</button>
                            </form>
                        </div>

                        <?php
                        if (isset($_SESSION["c_id"])) { ?>
                            <div class="hero__search__phone">
                                <div class="hero__search__phone__icon">
                                    <img src="./controller/<?php echo $customer['c_profile']; ?>"
                                        style="width:50px;height:50px;object-fit:cover;border-radius:50%" alt="">
                                </div>
                                <div class="hero__search__phone__text" style="margin-top:15px">
                                    <h5>Hy,
                                        <?php echo $customer['c_name']; ?>
                                    </h5>
                                    <!-- <span>support 24/7 time</span> -->
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="hero__search__phone">
                                <div class="hero__search__phone__icon">
                                    <i class="fa fa-phone"></i>
                                </div>
                                <div class="hero__search__phone__text">
                                    <h5>+91 97447 79877</h5>
                                    <span>support 24/7 time</span>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="hero__item set-bg" data-setbg="img/hero/banner.jpg">
                        <div class="hero__text">
                            <span>FRUIT FRESH</span>
                            <h2>Vegetable <br />100% Organic</h2>
                            <p>Free Pickup and Delivery Available</p>
                            <a href="all-products.php" class="primary-btn">SHOP NOW</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->

    <!-- Categories Section Begin -->
    <section class="categories">
        <div class="container">
            <div class="row">
                <div class="categories__slider owl-carousel">
                    <?php
                    $stmt = $admin->ret("SELECT * FROM `categories`");
                    while ($subCategory = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <div class="col-lg-3">
                            <div class="categories__item set-bg"
                                data-setbg="./admin/controller/<?php echo $subCategory['ct_picture']; ?>">
                                <h5><a href="./products.php?ct_id=<?php echo $subCategory['ct_id']; ?>">
                                        <?php echo $subCategory['ct_title']; ?>
                                    </a></h5>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
    <!-- Categories Section End -->

    <!-- Featured Section Begin -->
    <section class="featured spad">

    </section>
    <!-- Featured Section End -->

    <!-- Banner Begin -->
    <div class="banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="banner__pic">
                        <img src="img/banner/banner-1.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6">
                    <div class="banner__pic">
                        <img src="img/banner/banner-2.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner End -->


    <!-- Blog Section Begin -->
    <section class="from-blog spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title from-blog__title">
                        <h2>Major Categories</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                $stmt = $admin->ret("SELECT * FROM `categories` where `ct_status`='Active' ORDER BY `ct_id` ASC LIMIT 3");
                while ($category = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="blog__item">
                            <div class="blog__item__pic">
                                <img style="object-fit:cover;width:100%;height:300px"
                                    src="./admin/controller/<?php echo $category['ct_picture']; ?>" alt="">
                            </div>
                            <div class="blog__item__text">
                                <!-- <ul>
                                    <li><i class="fa fa-calendar-o"></i> May 4,2019</li>
                                    <li><i class="fa fa-comment-o"></i> 5</li>
                                </ul> -->
                                <h5><a href="./products.php?ct_id=<?php echo $category['ct_id']; ?>">
                                        <?php echo $category['ct_title']; ?>
                                    </a></h5>
                                <p>
                                    <?php echo $category['ct_caption']; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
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