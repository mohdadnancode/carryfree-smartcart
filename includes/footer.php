<footer class="footer spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="footer__about">
                    <div class="footer__about__logo">
                        <a style="font-size: 34px;" href="./index.php" class="text-dark font-weight-bold">
                            CarryFree
                        </a>
                    </div>
                    <ul>
                        <li>Address: Udyawar, Manjeshwar, Kunjathur, Kerala</li>
                        <li>Phone: +91 97447 79877</li>
                        <li>Email: carryfreshudwr@gmail.com</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 offset-lg-1">
                <div class="footer__widget">
                    <h6>Useful Links</h6>
                    <ul>
                        <li><a href="./index.php">Home</a></li>
                        <li><a href="./all-products.php">Products</a></li>
                        <li><a href="./contact.php">Contact</a></li>
                        <?php
                        if (isset($_SESSION["c_id"])) { ?>
                                <li><a href="./view-profile.php">Profile</a></li>
                        <?php } ?>

                    </ul>
                    <?php
                    if (isset($_SESSION["c_id"])) { ?>
                            <ul>
                                <li><a href="./view-cart.php">Cart</a></li>
                                <li><a href="./view-orders.php">Orders</a></li>
                                <li><a href="./view-payments.php">Payments</a></li>
                            </ul>
                    <?php } ?>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="footer__copyright">
                    <div class="footer__copyright__text">
                        <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                            Copyright &copy;
                            CARRYFREESMARTCART<script>document.write(new Date().getFullYear());</script>. All rights reserved.
                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        </p>
                    </div>
                    <!-- <div class="footer__copyright__payment"><img src="img/payment-item.png" alt=""></div> -->
                </div>
            </div>
        </div>
    </div>
</footer>