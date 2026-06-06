<?php require_once("../resources/config.php"); ?>
<?php require_once ("cart.php");?>

<?php process_transaction();?>

<?php

$total = 0;
$currency = "تومان";
$status = "در حال انجام";


//calculate order

foreach ($_SESSION as $name => $value) {

    if ($value > 0 && substr($name,0,8) == "product_") {

        $length = strlen($name) - 8;
        $id = substr($name,8,$length);

        $query = query("SELECT * FROM products WHERE product_id = {$id}");
        confirm($query);

        while($row = fetch_array($query)){

            $sub = $row['product_price'] * $value;

            $total += $sub;

        }
    }
}


// order save

$insert_order = query("INSERT INTO orders
(order_amount, order_currency, order_status)

VALUES(

'{$total}',
'{$currency}',
'{$status}'

)");

confirm($insert_order);



?>


<?php include(TEMPLATE_FRONT . DS . "header.php"); ?>


<div class="container my-5">

    <!-- Success -->
    <div class="text-center mb-5">

        <i class="bi bi-check-circle-fill text-success"
           style="font-size:70px;"></i>

        <h2 class="mt-3">
            خرید شما با موفقیت ثبت شد
        </h2>

        <p class="text-muted">
            از خرید شما متشکریم
        </p>

    </div>


    <!-- Order Info -->
    <div class="row justify-content-center mb-4">

        <div class="col-md-6">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h5 class="mb-3">
                        اطلاعات سفارش
                    </h5>

                    <p class="mb-2">
                        <strong>وضعیت سفارش:</strong>

                        <span class="badge bg-warning text-dark">
                            <?php echo $status; ?>
                        </span>
                    </p>

                    <p class="mb-0">
                        <strong>مبلغ کل:</strong>

                        <span class="text-success fw-bold">
                            <?php echo $total; ?> تومان
                        </span>
                    </p>

                </div>

            </div>

        </div>

    </div>


    <!-- Products -->
    <div class="card shadow-sm">

        <div class="card-header bg-light">
            <strong>محصولات خریداری شده</strong>
        </div>

        <div class="card-body p-0">

            <table class="table table-striped align-middle mb-0">

                <thead class="table-light">

                <tr>

                    <th>محصول</th>
                    <th>قیمت</th>
                    <th>تعداد</th>
                    <th>جمع</th>

                </tr>

                </thead>

                <tbody>

                <?php

                foreach ($_SESSION as $name => $value) {

                    if ($value > 0 && substr($name,0,8) == "product_") {

                        $length = strlen($name) - 8;
                        $id = substr($name,8,$length);

                        $query = query("SELECT * FROM products WHERE product_id = {$id}");
                        confirm($query);

                        while($row = fetch_array($query)){

                            $sub = $row['product_price'] * $value;

                            echo "

                            <tr>

                                <td>{$row['product_title']}</td>

                                <td>{$row['product_price']} تومان</td>

                                <td>{$value}</td>

                                <td>{$sub} تومان</td>

                            </tr>

                            ";

                        }
                    }
                }

                ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- Back Button -->
    <div class="text-center mt-5">

        <a href="index.php" class="btn btn-primary btn-lg">

            <i class="bi bi-house-door me-2"></i>

            بازگشت به فروشگاه

        </a>

    </div>

</div>


<?php

//empty cart

foreach ($_SESSION as $name => $value) {

    if (substr($name, 0, 8) == "product_") {

        unset($_SESSION[$name]);

    }
}

?>


<?php include(TEMPLATE_FRONT . DS . "footer.php") ?>