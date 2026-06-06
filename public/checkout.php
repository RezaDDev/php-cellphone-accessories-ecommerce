<?php require_once("../resources/config.php"); ?>
<?php require_once("cart.php"); ?>
<?php include(TEMPLATE_FRONT . DS . "header.php");?>


<!-- Page Content -->
<div class="container my-5">

    <div class="row">

        <div class="col-12">

            <h4 ><?php display_message();?></h4>
            <h1 class="mb-4">تسویه حساب</h1>

            <form action="thank_you.php" method="post">

                <table class="table table-striped align-middle">

                    <thead class="table-light">
                    <tr>
                        <th>تصویر</th>
                        <th>محصولات</th>
                        <th>قیمت</th>
                        <th>تعداد</th>
                        <th>مقدار کل</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php cart(); ?>
                    </tbody>

                </table>

                <?php buy_btn(); ?>

            </form>


        </div>

    </div>


    <div class="row justify-content-end">

        <!-- CART TOTALS -->
        <div class="col-md-4">

            <h4 class="mb-3">کل سبد خرید</h4>

            <table class="table table-bordered">

                <tr class="cart-subtotal">
                    <th>تعداد محصولات :</th>
                    <td><span class="amount">
                            <?php echo isset($_SESSION['item_quantity']) ? $_SESSION['item_quantity'] : $_SESSION['item_quantity'] = "0";
                            ?>
                        </span></td>
                </tr>

                <tr class="shipping">
                    <th>حمل و نقل :</th>
                    <td>رایگان</td>
                </tr>

                <tr class="order-total">
                    <th>هزینه کل</th>
                    <td><strong><span class="amount">
                                <?php echo isset($_SESSION['item_total']) ? $_SESSION['item_total'] : $_SESSION['item_total'] = "0";
                                ?> تومان
                            </span></strong></td>
                </tr>

            </table>

        </div>
        <!-- CART TOTALS -->

    </div>

</div>

<?php include(TEMPLATE_FRONT . DS . "footer.php")?>
