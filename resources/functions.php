<?php

$uploads_directory = "uploads";


//فانکشن های کمکی


function last_id(){
    global $connection;
    return mysqli_insert_id($connection);
}

function set_message($msg){


    if(!empty($msg)){
        $_SESSION['message'] = $msg;

    } else {

        $msg ="";
    }

}

function display_message(){

    if(isset($_SESSION['message'])){

        echo $_SESSION['message'];
        unset($_SESSION['message']);
    }
}

 function redirect($location){

 header("Location:$location");
 exit;
 }

 function query($sql){
    global $connection;
    return mysqli_query($connection,$sql);
 }

 function confirm($result){
    global $connection;
    if(!$result){
        die("QUERY FAILED". mysqli_error($connection));
    }
 }

 function escape_string($string){
    global $connection;

    return mysqli_real_escape_string($connection,$string);
 }

 function fetch_array($result){

    return mysqli_fetch_array($result, MYSQLI_ASSOC);
 }

 function count_all_records($table){

     return mysqli_num_rows(query('SELECT * FROM '.$table));

 }

 function count_all_records_in_stock(){

     return mysqli_num_rows(query('SELECT * FROM products WHERE product_quantity >= 1'));

 }

/*************** front end functions ************/
 //دریافت محصوات
function get_products_with_pagination($perPage = 6)
{
    $perPage = (int)$perPage;
    $rows = count_all_records_in_stock();

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    $lastPage = max(1, ceil($rows / $perPage));

    $page = max(1, min($page, $lastPage));

    $limitStart = ($page - 1) * $perPage;

    $query2 = query("SELECT * FROM products WHERE product_quantity >= 1 LIMIT $limitStart, $perPage");
    confirm($query2);

    // =========================
    // PRODUCTS
    // =========================
    while ($row = fetch_array($query2)) {

        $product_image = display_image($row['product_image']);

        echo "
        <div class='col-md-6 col-lg-4'>
            <div class='card h-100 border-0 shadow-sm product-card'>

                <a href='item.php?id={$row['product_id']}'>
                    <img src='../resources/{$product_image}' class='card-img-top'>
                </a>

                <div class='card-body d-flex flex-column text-center'>

                    <h5>
                        <a class='text-dark text-decoration-none' href='item.php?id={$row['product_id']}'>
                            {$row['product_title']}
                        </a>
                    </h5>

                    <p class='text-muted small'>
                        {$row['short_desc']}
                    </p>

                    <div class='mt-auto'>

                        <h5 class='text-success fw-bold mb-3'>
                            {$row['product_price']} تومان
                        </h5>

                        <div class='d-grid gap-2'>
                            <a class='btn btn-primary rounded-pill' href='cart.php?add={$row['product_id']}'>
                                افزودن به سبد
                            </a>

                            <a class='btn btn-outline-dark rounded-pill' href='item.php?id={$row['product_id']}'>
                                مشاهده
                            </a>
                        </div>

                    </div>

                </div>

            </div>
        </div>";
    }

    // =========================
    // PAGINATION
    // =========================
    $pagination = '';

    if ($lastPage > 1) {

        $pagination .= '<ul class="pagination justify-content-center mt-4">';

        // Prev
        if ($page > 1) {
            $prev = $page - 1;
            $pagination .= "<li class='page-item'>
                <a class='page-link' href='?page={$prev}'>قبلی</a>
            </li>";
        }

        // Pages
        for ($i = 1; $i <= $lastPage; $i++) {

            $active = ($i == $page) ? "active" : "";

            $pagination .= "<li class='page-item {$active}'>
                <a class='page-link' href='?page={$i}'>{$i}</a>
            </li>";
        }

        // Next
        if ($page < $lastPage) {
            $next = $page + 1;
            $pagination .= "<li class='page-item'>
                <a class='page-link' href='?page={$next}'>بعدی</a>
            </li>";
        }

        $pagination .= '</ul>';
    }

    echo "<div class='clear-both'></div>";
    echo $pagination;
}

function get_categories(){

    $query = query("SELECT * FROM categories");
    confirm($query);

    $current = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    while($row = fetch_array($query)){

        $cat_id = (int)$row['cat_id'];
        $title  = htmlspecialchars($row['cat_title'], ENT_QUOTES, 'UTF-8');

        $active = ($current === $cat_id) ? "active" : "";

        echo "
            <a href='category.php?id={$cat_id}'
               class='list-group-item list-group-item-action d-flex justify-content-between align-items-center {$active}'>
            
                <span>{$title}</span>
            
                <i class='bi bi-chevron-left'></i>
            
            </a>";
    }
}
function get_products_in_cat_page(){

    $cat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $query = query("SELECT * FROM products WHERE product_category_id = {$cat_id}");
    confirm($query);

    if (mysqli_num_rows($query) == 0) {
        echo "<div class='alert alert-warning text-center'>محصولی در این دسته وجود ندارد</div>";
        return;
    }

    while ($row = fetch_array($query)) {

        $product_image = display_image($row['product_image']);

        $title = htmlspecialchars($row['product_title'], ENT_QUOTES, 'UTF-8');
        $desc  = htmlspecialchars($row['short_desc'], ENT_QUOTES, 'UTF-8');

        echo "
        <div class='col-md-4 col-sm-6 mb-4'>
            <div class='card h-100 border-0 shadow-sm product-card'>

                <a href='item.php?id={$row['product_id']}'>
                    <img src='../resources/{$product_image}'
                         class='card-img-top'
                         alt='{$title}'>
                </a>

                <div class='card-body d-flex flex-column'>

                    <h6 class='fw-bold'>
                        {$title}
                    </h6>

                    <p class='text-muted small'>
                        {$desc}
                    </p>

                    <div class='mt-auto text-center'>

                        <a href='cart.php?add={$row['product_id']}'
                           class='btn btn-primary btn-sm rounded-pill w-100 mb-2'>
                            الان بخر
                        </a>

                        <a href='item.php?id={$row['product_id']}'
                           class='btn btn-outline-dark btn-sm rounded-pill w-100'>
                            اطلاعات بیشتر
                        </a>

                    </div>

                </div>

            </div>
        </div>";
    }
}


function login_user(){

     if(isset($_POST['submit'])){
         $username = escape_string($_POST['username']);
         $password = escape_string($_POST['password']);

         $query = query("SELECT * FROM users WHERE username ='{$username}' AND password = '{$password}'");

         confirm($query);

         if(mysqli_num_rows($query) == 0){
             set_message("اسم کاربری یا رمزتان اشتباه است لطفا دوباره امتحان کنین!");
             redirect("login.php");
         } else {

             $_SESSION ['username'] =$username;
             redirect("admin");
         }
     }
}


function send_message(){

    if(isset($_POST['submit'])){

        $name    = trim($_POST['name']);
        $email   = trim($_POST['email']);
        $subject = trim($_POST['subject']);
        $message = trim($_POST['message']);

        // ✅ validation ساده
        if(empty($name) || empty($email) || empty($message)){
            set_message("لطفا همه فیلدها را پر کنید");
            redirect("contact.php");
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            set_message("ایمیل نامعتبر است");
            redirect("contact.php");
        }

        // ✅ جلوگیری از header injection
        $email = str_replace(["\r", "\n"], '', $email);
        $name  = str_replace(["\r", "\n"], '', $name);

        $to = "reza22.deh@gmail.com";

        $safe_subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
        $safe_message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

        $headers  = "From: {$name} <{$email}>\r\n";
        $headers .= "Reply-To: {$email}\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        $body = "Name: {$name}\n";
        $body .= "Email: {$email}\n\n";
        $body .= "Message:\n{$safe_message}\n";

        $result = mail($to, $safe_subject, $body, $headers);

        if(!$result){
            set_message("ارسال پیام با مشکل مواجه شد");
        } else {
            set_message("پیام شما با موفقیت ارسال شد");
        }

        redirect("contact.php");
    }
}

/*************** back end functions ************/

/*********************** Admin orders ***************/
function display_orders(){

    $query = query("SELECT * FROM orders ORDER BY order_id DESC");
    confirm($query);

    if(mysqli_num_rows($query) == 0){
        echo "<tr><td colspan='5' class='text-center text-muted'>هیچ سفارشی وجود ندارد</td></tr>";
        return;
    }

    while ($row = fetch_array($query)) {

        $order_id     = (int)$row['order_id'];
        $amount       = number_format($row['order_amount']);
        $currency     = htmlspecialchars($row['order_currency']);
        $status       = htmlspecialchars($row['order_status']);

        // status badge UI
        $badge = "secondary";

        if($status == "پرداخت شده"){
            $badge = "success";
        } elseif($status == "در انتظار"){
            $badge = "warning";
        } elseif($status == "لغو شده"){
            $badge = "danger";
        }

        echo "
        <tr>
            <td>{$order_id}</td>
            <td>{$amount}</td>
            <td>{$currency}</td>
            <td>
                <span class='badge bg-{$badge}'>
                    {$status}
                </span>
            </td>
            <td>
                <a class='btn btn-sm btn-danger'
                   onclick=\"return confirm('حذف شود؟')\"
                   href='../../resources/templates/back/delete_order.php?id={$order_id}'>
                   حذف
                </a>
            </td>
        </tr>";
    }
}

/*********************** Admin products page ***************/

function display_image($picture){
    global $uploads_directory;

    return $uploads_directory .DS. $picture;
}

function get_products_in_admin(){

    $query = query("
        SELECT p.*, c.cat_title
        FROM products p
        LEFT JOIN categories c
        ON p.product_category_id = c.cat_id
        ORDER BY p.product_id DESC
    ");

    confirm($query);

    if(mysqli_num_rows($query) == 0){
        echo "<tr><td colspan='7' class='text-center text-muted'>محصولی وجود ندارد</td></tr>";
        return;
    }

    while($row = fetch_array($query)){

        $product_id = (int)$row['product_id'];

        $title = htmlspecialchars($row['product_title'], ENT_QUOTES, 'UTF-8');
        $category = htmlspecialchars($row['cat_title'] ?? 'بدون دسته');
        $price = number_format($row['product_price']);
        $qty = (int)$row['product_quantity'];

        $product_image = display_image($row['product_image']);

        echo "
        <tr>

            <td>{$product_id}</td>

            <td>
                <a href='index.php?edit_product&id={$product_id}'>
                    <img width='50'
                         class='rounded'
                         src='../../resources/{$product_image}'
                         alt='{$title}'>
                </a>
            </td>

            <td class='fw-semibold'>
                {$title}
            </td>

            <td>
                <span class='badge bg-secondary'>
                    {$category}
                </span>
            </td>

            <td class='text-success fw-bold'>
                {$price} تومان
            </td>

            <td>
                <span class='badge bg-info'>
                    {$qty}
                </span>
            </td>

            <td>
                <a class='btn btn-sm btn-danger'
                   onclick=\"return confirm('حذف محصول؟')\"
                   href='../../resources/templates/back/delete_product.php?id={$product_id}'>
                    حذف
                </a>
            </td>

        </tr>";
    }
}

function show_product_category_title($product_category_id){

    $product_category_id = (int)$product_category_id;

    $category_query = query("
        SELECT cat_title
        FROM categories
        WHERE cat_id = {$product_category_id}
        LIMIT 1
    ");

    confirm($category_query);

    if($row = fetch_array($category_query)){
        return $row['cat_title'];
    }

    return "بدون دسته";
}


/****************** add products admin ***************/

function add_product(){

    if(isset ($_POST['publish'])){

        //save from database to variables
        $product_title       =escape_string($_POST['product_title']);
        $product_category_id =escape_string($_POST['product_category_id']);
        $product_price       =escape_string($_POST['product_price']);
        $product_description =escape_string($_POST['product_description']);
        $short_desc          =escape_string($_POST['short_desc']);
        $product_quantity    =escape_string($_POST['product_quantity']);
        $product_image       =$_FILES['file']['name'];
        $image_temp_location =$_FILES['file']['tmp_name'];

        //save product img
        move_uploaded_file($image_temp_location,UPLOAD_DIRECTORY .DS. $product_image);



        $query = query("INSERT INTO products(product_title,product_category_id,product_price,product_quantity,product_description,short_desc,product_image) VALUES('{$product_title}','{$product_category_id}','{$product_price}','{$product_quantity}','{$product_description}','{$short_desc}','{$product_image}') ");
        $last_id =last_id();
        confirm($query);
        set_message("محصول جدید اضافه شد");

        redirect("index.php?products");
    }
}

//shows categories in edit or add product page
function show_categories_product_page(){

    $query = query("SELECT * FROM categories ORDER BY cat_title ASC");
    confirm($query);

    if(mysqli_num_rows($query) == 0){
        echo "<option value=''>هیچ دسته‌ای وجود ندارد</option>";
        return;
    }

    while($row = fetch_array($query)){

        $cat_id = (int)$row['cat_id'];
        $cat_title = htmlspecialchars($row['cat_title'], ENT_QUOTES, 'UTF-8');

        echo "
            <option value='{$cat_id}'>{$cat_title}</option>
        ";
    }
}
/************ update product *************/

function update_product(){

    if(isset ($_POST['update'])){

        //save from database to variables
        $product_title       =escape_string($_POST['product_title']);
        $product_category_id =escape_string($_POST['product_category_id']);
        $product_price       =escape_string($_POST['product_price']);
        $product_description =escape_string($_POST['product_description']);
        $short_desc          =escape_string($_POST['short_desc']);
        $product_quantity    =escape_string($_POST['product_quantity']);
        $product_image       =escape_string($_FILES['file']['name']);
        $image_temp_location =escape_string($_FILES['file']['tmp_name']);


        //if its empty find pic wherever it is
        if(empty($product_image)){

            $get_pic =query("SELECT product_image From products WHERE product_id=" .escape_string($_GET['id']) . " ");
            confirm($get_pic);

            while ($pic =fetch_array($get_pic)){
                $product_image = $pic['product_image'];
            }
        }

        //save product img
        move_uploaded_file($image_temp_location,UPLOAD_DIRECTORY .DS. $product_image);



        $query = "UPDATE products SET ";
        $query .= "product_title       = '{$product_title}'         ,";
        $query .= "product_category_id = '{$product_category_id}'   ,";
        $query .= "product_price       = '{$product_price}'         ,";
        $query .= "product_description = '{$product_description}'   ,";
        $query .= "short_desc          = '{$short_desc}'            ,";
        $query .= "product_quantity    = '{$product_quantity}'      ,";
        $query .= "product_image       = '{$product_image}'          ";
        $query .= "WHERE product_id=".escape_string($_GET['id']);


        $send_update_query = query($query);
        confirm($send_update_query);
        set_message("{$product_title} آپدیت شد!");
        redirect("index.php?products");
    }
}

/************************admin categories **************/

function show_categories_in_admin (){

    $category_query = query("SELECT * FROM categories ORDER BY cat_id DESC");
    confirm($category_query);

    if(mysqli_num_rows($category_query) == 0){
        echo "<tr><td colspan='3' class='text-center text-muted'>هیچ دسته‌ای وجود ندارد</td></tr>";
        return;
    }

    while ($row = fetch_array($category_query)){

        $cat_id = (int)$row['cat_id'];
        $cat_title = htmlspecialchars($row['cat_title'], ENT_QUOTES, 'UTF-8');

        echo "
            <tr>
                <td>{$cat_id}</td>
                <td class='fw-semibold'>{$cat_title}</td>
                <td>
                    <a class='btn btn-sm btn-danger'
                       onclick=\"return confirm('حذف دسته‌بندی؟')\"
                       href='../../resources/templates/back/delete_category.php?id={$cat_id}'>
                        حذف
                    </a>
                </td>
            </tr>
        ";
    }
}

function add_category(){

    if(isset($_POST['add_category'])){

        $cat_title = trim($_POST['cat_title']);

        if(empty($cat_title)){
            set_message("عنوان دسته بندی نمی‌تواند خالی باشد");
            redirect("index.php?categories");
            return;
        }

        $cat_title = escape_string($cat_title);

        $insert_cat = query("INSERT INTO categories(cat_title) VALUES ('{$cat_title}')");
        confirm($insert_cat);

        set_message("دسته بندی ایجاد شد!");
        redirect("index.php?categories");
    }
}


/************************ admin products *****************/

function show_users_in_admin()
{
    $users_query = query("SELECT user_id, username, email FROM users");
    confirm($users_query);

    while ($row = fetch_array($users_query)) {

        $user_id = $row['user_id'];
        $username = htmlspecialchars($row['username']);
        $email = htmlspecialchars($row['email']);

        echo "
        <tr>
            <td>{$user_id}</td>
            <td>{$username}</td>
            <td>{$email}</td>
            <td>
                <a class='btn btn-danger'
                   href='../../resources/templates/back/delete_user.php?id={$user_id}'>x</a>
            </td>
        </tr>";
    }
}
function add_user(){

    if (isset($_POST['add_user'])){

        $username = trim($_POST['username']);
        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);

        if(empty($username) || empty($email) || empty($password)){
            set_message("همه فیلدها الزامی هستند");
            redirect("index.php?users");
            return;
        }

        $username = escape_string($username);
        $email    = escape_string($email);

        // 🔐 امنیت مهم: هش کردن پسورد
        $password = password_hash($password, PASSWORD_BCRYPT);

        $query = query("INSERT INTO users(username,email,password) 
                        VALUES ('{$username}','{$email}','{$password}')");

        confirm($query);

        set_message("کاربر با موفقیت ایجاد شد!");
        redirect("index.php?users");
    }
}

/********************** reports ***************/

function get_reports(){

    $query = query("SELECT * FROM reports");
    confirm($query);

    if(mysqli_num_rows($query) === 0){
        echo "<tr><td colspan='6' class='text-center'>هیچ گزارشی وجود ندارد</td></tr>";
        return;
    }

    while($row = fetch_array($query)){

        $report_id = $row['report_id'];
        $product_id = $row['product_id'];
        $order_id = $row['order_id'];
        $product_price = $row['product_price'];
        $product_quantity = $row['product_quantity'];

        // امنیت برای متن
        $product_title = htmlspecialchars($row['product_title'], ENT_QUOTES, 'UTF-8');

        echo <<<HTML
<tr>
    <td>{$report_id}</td>
    <td>{$product_id}</td>
    <td>{$order_id}</td>
    <td>{$product_price}</td>
    <td>{$product_title}</td>
    <td>{$product_quantity}</td>
</tr>
HTML;
    }
}

/******************* get slides function *************/

function add_slides(){

    if(isset($_POST['add_slide'])){

        $slide_title = trim($_POST['slide_title']);

        $slide_image = $_FILES['file']['name'] ?? '';
        $slide_image_loc = $_FILES['file']['tmp_name'] ?? '';

        if(empty($slide_title) || empty($slide_image)){
            echo "<p class='bg-danger'>این فیلد نباید خالی باشد</p>";
            return;
        }

        $slide_title = escape_string($slide_title);

        // گرفتن پسوند فایل
        $ext = strtolower(pathinfo($slide_image, PATHINFO_EXTENSION));

        // فقط تصاویر مجاز
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if(!in_array($ext, $allowed)){
            echo "<p class='bg-danger'>فقط فایل تصویری مجاز است</p>";
            return;
        }

        // آپلود
        move_uploaded_file($slide_image_loc, UPLOAD_DIRECTORY . DS . $slide_image);

        $query = query("INSERT INTO slides(slide_title, slide_image)
                        VALUES ('{$slide_title}','{$slide_image}')");

        confirm($query);

        set_message("اسلایدر اضافه شد");
        redirect("index.php?slides");
    }
}
function get_current_slide_in_admin(){

    $query = query("SELECT * FROM slides ORDER BY slide_id DESC LIMIT 1");
    confirm($query);

    if(mysqli_num_rows($query) === 0){
        echo "<p class='text-muted'>اسلایدی وجود ندارد</p>";
        return;
    }

    $row = fetch_array($query);

    $slide_image = htmlspecialchars($row['slide_image'], ENT_QUOTES, 'UTF-8');

    echo <<<HTML
<img src="../../resources/uploads/{$slide_image}"
     class="img-responsive"
     alt="slide">
HTML;
}

function get_active_slide(){

    $query = query("SELECT * FROM slides ORDER BY slide_id DESC");
    confirm($query);

    $active = true;

    while($row = fetch_array($query)){

        $image = htmlspecialchars($row['slide_image']);

        $class = $active ? 'active' : '';
        $active = false;

        echo <<<HTML
<div class="carousel-item {$class}">
    <img src="../resources/uploads/{$image}"
         class="d-block w-100"
         alt="slide">
</div>
HTML;
    }
}
function get_slides(){

$query =query("SELECT * FROM slides");
confirm($query);


while ($row = fetch_array($query)){

    $slider_image =display_image($row['slide_image']);
    $slides = <<<DELIMETER

        <div class="carousel-item">
            <img src="../resources/{$slider_image}" class="d-block w-100" alt="">
        </div>
 
DELIMETER;


    echo $slides;
}

}

function get_slide_thumbnails(){

    $query = query("SELECT * FROM slides ORDER BY slide_id ASC");
    confirm($query);

    while ($row = fetch_array($query)) {

        $image = htmlspecialchars($row['slide_image']);

        echo <<<HTML
<div class="col-6 col-md-3 image_container mb-3">

    <a href="index.php?delete_slide_id={$row['slide_id']}">

        <img width="200" height="100"
             class="img-fluid rounded shadow-sm"
             src="../../resources/uploads/{$image}"
             alt="slide">

    </a>

    <div class="mt-2 text-center">
        <small>{$row['slide_title']}</small>
    </div>

</div>
HTML;

    }
}

?>