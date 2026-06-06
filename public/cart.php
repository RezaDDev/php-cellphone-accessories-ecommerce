<?php require_once("../resources/config.php"); ?>

<?php
if(isset($_GET['add'])){

    $id = escape_string($_GET['add']);

    $query = query("SELECT * FROM products WHERE product_id = {$id}");
    confirm($query);

    while($row = fetch_array($query)){

        if($row['product_quantity'] != $_SESSION['product_' . $id]){

            $_SESSION['product_' . $id] += 1;

            redirect("checkout.php");

        } else {

            set_message("ما فقط " . $row['product_quantity'] . " عدد از این محصول موجود داریم ");

            redirect("checkout.php");
        }
    }
}

if(isset($_GET['remove'])){
    $_SESSION['product_' . $_GET['remove']] --;

    if ($_SESSION['product_' .$_GET['remove']] <1) {

        unset($_SESSION['item_total']);
        unset($_SESSION['item_quantity']);
        redirect("checkout.php");
    } else {

        redirect("checkout.php");
    }
}

if (isset($_GET['delete'])){

    $_SESSION['product_' . $_GET['delete']] = '0' ;
    unset($_SESSION['item_total']);
    unset($_SESSION['item_quantity']);
    redirect("checkout.php");

}


function cart (){

    $total = 0;
    $item_quantity = 0;

    foreach ($_SESSION as $name =>$value){

        if($value > 0){

            if(substr($name,0, 8) == "product_"){

                $length = strlen($name);

                $id =substr($name , 8 , $length);
                $query = query("SELECT * FROM products WHERE product_id =" . escape_string($id) . " ");
                confirm($query);
                while ($row = fetch_array($query)){

                    $sub = $row['product_price']* $value;

                    $item_quantity += $value;

                    $product_image = display_image($row['product_image']);

                    $product = <<<DELIEMETER

            <tr>
                    <td><img width="50" src="../resources/{$product_image}"></td>
                    <td>{$row['product_title']}</td>
                    <td>{$row['product_price']} تومان </td>
                    <td>{$value}</td>
                    <td>{$sub} تومان</td>
                    <td class="d-flex gap-2">
    <!-- کم کردن -->                    
                        <a class="btn btn-warning btn-sm" href="cart.php?remove={$row['product_id']}">
                            <span class="bi bi-dash-lg">-</span>
                        </a>
                        
                          <!-- اضافه کردن -->
                        <a class="btn btn-success btn-sm" href="cart.php?add={$row['product_id']}">
                            <span class="bi bi-plus-lg">+</span>
                        </a>
                    
                        <!-- حذف کامل -->
                        <a class="btn btn-danger btn-sm" href="cart.php?delete={$row['product_id']}">
                            <span class="bi bi-trash">x</span>
                        </a>
                     </td>
            </tr>

DELIEMETER;

                    echo $product;
                }

                $_SESSION['item_total'] =$total += $sub;
                $_SESSION['item_quantity'] =$item_quantity;

            }
        }

    }
}

function buy_btn(){ ?>

    <div class="text-center mt-5">

        <?php if(!empty($_SESSION['item_quantity'])): ?>

            <a href="thank_you.php"
               class="btn btn-success btn-lg px-5 py-3 rounded-pill shadow">

                <i class="bi bi-bag-check-fill me-2"></i>
                ثبت نهایی سفارش

            </a>

        <?php else: ?>

            <a href="index.php"
               class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow">

                <i class="bi bi-house-door-fill me-2"></i>
                بازگشت به فروشگاه

            </a>

        <?php endif; ?>

    </div>

<?php }

function process_transaction (){

    $total = 0;
    $item_quantity = 0;

    foreach ($_SESSION as $name =>$value){

        if($value > 0){

            if(substr($name,0, 8) == "product_"){

                $length = strlen($name) - 8;

                $id =substr($name , 8 , $length);
                $query = query("SELECT * FROM products WHERE product_id =" . escape_string($id) . " ");
                confirm($query);
                while ($row = fetch_array($query)){

                    $product_price =$row['product_price'];
                    $product_title =$row['product_title'];
                    $sub = $row['product_price']* $value;
                    $item_quantity += $value;
                    $last_id = last_id();


                    $insert_report = query("INSERT INTO reports (product_id,order_id,product_title,product_price,product_quantity) VALUES ('{$id}','{$last_id}','{$product_title}','{$product_price}','{$value}')");
                    confirm($insert_report);

                }

                $total += $sub;


            }
        }

    }
}


?>
