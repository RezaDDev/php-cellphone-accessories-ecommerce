<?php require_once("../resources/config.php"); ?>
<?php include(TEMPLATE_FRONT . DS . "header.php"); ?>

<div class="container my-5">

    <div class="row">

        <?php include(TEMPLATE_FRONT . DS . "side_nav.php"); ?>

        <?php

        if(isset($_GET['id'])){

            $query = query("SELECT * FROM products WHERE product_id = " . escape_string($_GET['id']));
            confirm($query);

            while($row = fetch_array($query)):

                ?>

                <div class="col-lg-9">

                    <div class="row g-4">

                        <!-- تصویر محصول -->

                        <div class="col-md-7">

                            <div class="card border-0 shadow-sm">

                                <img class="img-fluid rounded"
                                     src="../resources/<?php echo display_image($row['product_image']); ?>"
                                     alt="<?php echo $row['product_title']; ?>">

                            </div>

                        </div>


                        <!-- اطلاعات محصول -->

                        <div class="col-md-5">

                            <div class="card shadow-sm border-0 h-100">

                                <div class="card-body d-flex flex-column">

                                    <h3 class="card-title mb-3">
                                        <?php echo $row['product_title']; ?>
                                    </h3>

                                    <h4 class="text-success mb-3">
                                        <?php echo number_format($row['product_price']); ?> تومان
                                    </h4>

                                    <div class="mb-3 text-warning fs-5">
                                        ★★★★☆
                                        <span class="text-muted fs-6 ms-2">
                                    4.0 امتیاز
                                </span>
                                    </div>

                                    <p class="text-muted">
                                        <?php echo $row['short_desc']; ?>
                                    </p>

                                    <div class="mt-auto d-grid">

                                        <a href="cart.php?add=<?php echo $row['product_id']; ?>"
                                           class="btn btn-primary btn-lg">

                                            <i class="bi bi-cart-plus me-2"></i>
                                            افزودن به سبد خرید

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- تب ها -->

                    <div class="mt-5">

                        <ul class="nav nav-tabs" id="productTab" role="tablist">

                            <li class="nav-item" role="presentation">

                                <button class="nav-link active"
                                        data-bs-toggle="tab"
                                        data-bs-target="#desc"
                                        type="button">

                                    توضیحات

                                </button>

                            </li>

                            <li class="nav-item" role="presentation">

                                <button class="nav-link"
                                        data-bs-toggle="tab"
                                        data-bs-target="#reviews"
                                        type="button">

                                    نظرات

                                </button>

                            </li>

                        </ul>


                        <div class="tab-content border border-top-0 p-4 bg-white shadow-sm">

                            <!-- توضیحات -->

                            <div class="tab-pane fade show active" id="desc">

                                <p class="mb-0">
                                    <?php echo $row['product_description']; ?>
                                </p>

                            </div>


                            <!-- نظرات -->

                            <div class="tab-pane fade" id="reviews">

                                <div class="row g-5">

                                    <!-- لیست نظرات -->

                                    <div class="col-md-6">

                                        <h4 class="mb-4">نظرات کاربران</h4>

                                        <div class="mb-4">

                                            <div class="d-flex justify-content-between">

                                                <strong>Anonymous</strong>

                                                <small class="text-muted">10 days ago</small>

                                            </div>

                                            <div class="text-warning mb-2">
                                                ★★★★☆
                                            </div>

                                            <p class="text-muted">
                                                product was great in terms of quality.
                                            </p>

                                        </div>

                                        <hr>

                                        <div class="mb-4">

                                            <div class="d-flex justify-content-between">

                                                <strong>Anonymous</strong>

                                                <small class="text-muted">12 days ago</small>

                                            </div>

                                            <div class="text-warning mb-2">
                                                ★★★★☆
                                            </div>

                                            <p class="text-muted">
                                                I've already ordered another one!
                                            </p>

                                        </div>

                                    </div>


                                    <!-- فرم نظر -->

                                    <div class="col-md-6">

                                        <h4 class="mb-4">افزودن نظر</h4>

                                        <form>

                                            <div class="mb-3">

                                                <label class="form-label">
                                                    نام
                                                </label>

                                                <input type="text"
                                                       class="form-control">

                                            </div>

                                            <div class="mb-3">

                                                <label class="form-label">
                                                    ایمیل
                                                </label>

                                                <input type="email"
                                                       class="form-control">

                                            </div>

                                            <div class="mb-3">

                                                <label class="form-label">
                                                    نظر شما
                                                </label>

                                                <textarea class="form-control"
                                                          rows="5"></textarea>

                                            </div>

                                            <button class="btn btn-primary">

                                                <i class="bi bi-send me-2"></i>
                                                ارسال نظر

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php
            endwhile;
        }
        ?>

    </div>

</div>

<?php include(TEMPLATE_FRONT . DS . "footer.php"); ?>
