<?php

if (isset($_GET['id'])){

    $query = query("SELECT * FROM products WHERE product_id = " . escape_string($_GET['id']));
    confirm($query);

    while($row = fetch_array($query)){

        $product_title       = escape_string($row['product_title']);
        $product_category_id = escape_string($row['product_category_id']);
        $product_price       = escape_string($row['product_price']);
        $product_description = escape_string($row['product_description']);
        $short_desc          = escape_string($row['short_desc']);
        $product_quantity    = escape_string($row['product_quantity']);
        $product_image       = display_image($row['product_image']);
    }
}

update_product();

?>

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1 text-muted">ویرایش محصول</h3>
    </div>

    <form action="" method="post" enctype="multipart/form-data">

        <div class="row g-4">

            <!-- LEFT -->
            <div class="col-lg-8">

                <!-- BASIC INFO -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">

                        <h5 class="mb-3">اطلاعات اصلی</h5>

                        <div class="mb-3">
                            <label class="form-label">نام محصول</label>
                            <input type="text" name="product_title" class="form-control"
                                   value="<?php echo $product_title ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">توضیحات محصول</label>
                            <textarea name="product_description" rows="6"
                                      class="form-control"><?php echo $product_description ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">قیمت</label>
                                <input type="number" name="product_price" class="form-control"
                                       value="<?php echo $product_price ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">توضیحات کوتاه</label>
                            <textarea name="short_desc" rows="3"
                                      class="form-control"><?php echo $short_desc ?></textarea>
                        </div>

                    </div>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="col-lg-4">

                <!-- ACTIONS -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body">

                        <h6 class="mb-3">عملیات</h6>

                        <button type="submit" name="update" class="btn btn-primary w-100">
                            ذخیره تغییرات
                        </button>

                    </div>
                </div>

                <!-- CATEGORY -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body">

                        <label class="form-label">دسته‌بندی</label>

                        <select name="product_category_id" class="form-select">
                            <option value="<?php echo $product_category_id; ?>">
                                <?php echo show_product_category_title($product_category_id); ?>
                            </option>

                            <?php show_categories_product_page(); ?>
                        </select>

                    </div>
                </div>

                <!-- QUANTITY -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body">

                        <label class="form-label">موجودی</label>
                        <input type="number" name="product_quantity" class="form-control"
                               value="<?php echo $product_quantity ?>">

                    </div>
                </div>

                <!-- IMAGE -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center">

                        <h6 class="mb-3">تصویر محصول</h6>

                        <img src="../../resources/<?php echo $product_image ?>"
                             class="img-fluid rounded-3 mb-3"
                             style="max-height:180px; object-fit:cover;">

                        <input type="file" name="file" class="form-control">

                    </div>
                </div>

            </div>

        </div>

    </form>
</div>