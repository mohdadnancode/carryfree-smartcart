<section class="hero hero-normal">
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
                            <input class="w-100 form-control" value="<?php if (isset($_GET['search'])) {
                                echo $search = $_GET['search'];
                            } else {
                                echo "";
                            } ?>" name="search" type="text" placeholder="What do yo u need?">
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
                                <h5>
                                    <?php echo $customer['c_name']; ?>
                                </h5>
                                <!-- <span>support 24/7 time</span> -->
                            </div>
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

        </div>
    </div>
    </div>
</section>