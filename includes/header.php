<div class="humberger__menu__overlay"></div>
<div class="humberger__menu__wrapper">
    <div class="humberger__menu__logo">
        <a>
            <!-- <img src="img/logo.png" alt=""> -->
            CarryFree
        </a>
    </div>
    <!-- <div class="humberger__menu__cart">
            <ul>
                <li><a href="#"><i class="fa fa-heart"></i> <span>1</span></a></li>
                <li><a href="#"><i class="fa fa-shopping-bag"></i> <span>3</span></a></li>
            </ul>
            <div class="header__cart__price">item: <span>$150.00</span></div>
        </div> -->
    <!-- <div class="humberger__menu__widget">
            <div class="header__top__right__language">
                <img src="img/language.png" alt="">
                <div>English</div>
                <span class="arrow_carrot-down"></span>
                <ul>
                    <li><a href="#">Spanis</a></li>
                    <li><a href="#">English</a></li>
                </ul>
            </div>
            <div class="header__top__right__auth">
                <a href="#"><i class="fa fa-user"></i> Login</a>
            </div>
        </div> -->
    <nav class="humberger__menu__nav mobile-menu">
        <ul>
            <li><a href="./index.php">Home</a></li>
            <li><a href="./all-products.php">Products</a></li>
            <li><a>Activities</a>
                <?php
                if (isset($_SESSION["c_id"])) {
                    ?>
                    <ul class="header__menu__dropdown">
                        <li><a href="./view-cart.php">Cart</a></li>
                        <li><a href="./view-orders.php">Orders</a></li>
                        <li><a href="./view-payments.php">Payments</a></li>
                        <li><a href="./view-profile.php">Profile</a></li>
                    </ul>
                <?php } else { ?>
                    <ul class="header__menu__dropdown">
                        <li><a href="./login.php">Cart</a></li>
                        <li><a href="./login.php">Orders</a></li>
                        <li><a href="./login.php">Payments</a></li>
                    </ul>
                <?php } ?>

            </li>
            <!-- <li><a href="./blog.html">Blog</a></li> -->
            <li><a href="./contact.php">Contact</a></li>
            <ul>
                <?php
                if (isset($_SESSION["c_id"])) {
                    $cid = $_SESSION["c_id"];
                    $st = $admin->ret("SELECT * FROM `cart` where `c_id` ='$cid'");
                    $cart = $st->fetch(PDO::FETCH_ASSOC);
                    $cartQty = $st->rowCount();
                    ?>
                    <li>
                        <a href="./view-cart.php"><i class="fa fa-shopping-bag fs-7"></i>
                            <span>
                                <?php echo $cartQty; ?>
                            </span>
                        </a>
                    </li>
                <?php } else { ?>
                    <li>
                        <a href="./login.php"><i class="fa fa-shopping-bag fs-7"></i>
                        </a>
                    </li>
                <?php } ?>

                <?php
                if (isset($_SESSION["c_id"])) { ?>
                    <li><a onclick="return confirm('Are you sure, want to logout?')" href="./controller/logout.php"
                            class="site-btn btn-danger text-center font-weight-bolder text-white">Logout</a></li>
                <?php } else { ?>
                    <li><a href="./login.php"
                            class="site-btn btn-danger text-center font-weight-bolder text-white">Login</a></li>
                <?php } ?>
            </ul>
        </ul>
    </nav>
    <div id="mobile-menu-wrap"></div>
    <!-- <div class="header__top__right__social">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-linkedin"></i></a>
            <a href="#"><i class="fa fa-pinterest-p"></i></a>
        </div>
        <div class="humberger__menu__contact">
            <ul>
                <li><i class="fa fa-envelope"></i> carryfreshudwr@gmail.com</li>
                <li>Free Shipping for all Order of $99</li>
            </ul>
        </div> -->
</div>
<!-- Humberger End -->

<!-- Header Section Begin -->
<header class="header">
    <!-- <div class="header__top">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="header__top__left">
                        <ul>
                            <li><i class="fa fa-envelope"></i> carryfreshudwr@gmail.com</li>
                            <li>Free Shipping for all Order of $99</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="header__top__right">
                        <div class="header__top__right__social">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-pinterest-p"></i></a>
                        </div>
                        <div class="header__top__right__language">
                            <img src="img/language.png" alt="">
                            <div>English</div>
                            <span class="arrow_carrot-down"></span>
                            <ul>
                                <li><a href="#">Spanis</a></li>
                                <li><a href="#">English</a></li>
                            </ul>
                        </div>
                        <div class="header__top__right__auth">
                            <a href="#"><i class="fa fa-user"></i> Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="header__logo">
                    <a style="font-size: 34px;" href="./index.php" class="text-dark font-weight-bold">
                        <!-- <img src="img/logo.png" alt=""> -->
                        CarryFree
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <nav class="header__menu">
                    <ul>
                        <li><a href="./index.php">Home</a></li>
                        <!-- <li><a href="./shop-grid.html">Shop</a></li> -->
                        <li><a href="./all-products.php">Products</a></li>
                        <li><a>Activities</a>
                            <?php
                            if (isset($_SESSION["c_id"])) {
                                ?>
                                <ul class="header__menu__dropdown">
                                    <li><a href="./view-cart.php">Cart</a></li>
                                    <li><a href="./view-orders.php">Orders</a></li>
                                    <li><a href="./view-payments.php">Payments</a></li>
                                    <li><a href="./view-profile.php">Profile</a></li>
                                </ul>
                            <?php } else { ?>
                                <ul class="header__menu__dropdown">
                                    <li><a href="./login.php">Cart</a></li>
                                    <li><a href="./login.php">Orders</a></li>
                                    <li><a href="./login.php">Payments</a></li>
                                </ul>
                            <?php } ?>

                        </li>
                        <!-- <li><a href="./blog.html">Blog</a></li> -->
                        <li><a href="./contact.php">Contact</a></li>

                    </ul>
                </nav>
            </div>
            <div class="col-lg-3">
                <div class="header__cart header__menu">
                    <ul>
                        <?php
                        if (isset($_SESSION["c_id"])) {
                            $cid = $_SESSION["c_id"];
                            $st = $admin->ret("SELECT * FROM `cart` where `c_id` ='$cid'");
                            $cart = $st->fetch(PDO::FETCH_ASSOC);
                            $cartQty = $st->rowCount();
                            ?>
                            <li>
                                <a href="./view-cart.php"><i class="fa fa-shopping-bag fs-7"></i>
                                    <span>
                                        <?php echo $cartQty; ?>
                                    </span>
                                </a>
                            </li>
                        <?php } else { ?>
                            <li>
                                <a href="./login.php"><i class="fa fa-shopping-bag fs-7"></i>
                                </a>
                            </li>
                        <?php } ?>

                        <?php
                        if (isset($_SESSION["c_id"])) { ?>
                            <li><a onclick="return confirm('Are you sure, want to logout?')" href="./controller/logout.php"
                                    class="site-btn btn-sm btn-danger text-center font-weight-bolder text-white p-1 btn-danger">Logout</a>
                            </li>
                        <?php } else { ?>
                            <li><a href="./login.php"
                                    class="site-btn btn-danger text-center font-weight-bolder text-white p-3">Login</a></li>
                        <?php } ?>
                    </ul>
                    <!-- <div class="header__cart__price">item: <span>$150.00</span></div> -->
                </div>
            </div>
        </div>
        <div class="humberger__open">
            <i class="fa fa-bars"></i>
        </div>
    </div>
</header>