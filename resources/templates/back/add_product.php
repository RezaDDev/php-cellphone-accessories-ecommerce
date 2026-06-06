<?php add_product(); ?>

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-muted">افزودن محصول جدید</h4>
        </div>
    </div>

    <form action="" method="post" enctype="multipart/form-data">

        <div class="row g-4">

            <!-- LEFT SIDE -->
            <div class="col-lg-8">

                <!-- Basic Info Card -->
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body p-4">

                        <h5 class="mb-3">اطلاعات اصلی</h5>

                        <div class="mb-3">
                            <label class="form-label">نام محصول</label>
                            <input type="text" name="product_title" class="form-control" placeholder="مثلاً: گوشی سامسونگ S23">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">توضیحات محصول</label>
                            <textarea name="product_description" rows="6" class="form-control"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">قیمت</label>
                                <input type="number" name="product_price" class="form-control" placeholder="تومان">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">توضیحات کوتاه</label>
                            <textarea name="short_desc" rows="3" class="form-control"></textarea>
                        </div>

                    </div>
                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="col-lg-4">

                <!-- Actions -->
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body">

                        <h6 class="mb-3">عملیات</h6>

                        <button type="submit" name="publish" class="btn btn-primary w-100 mb-2">
                            انتشار محصول
                        </button>

                        <button type="submit" name="draft" class="btn btn-warning w-100">
                            ذخیره پیش‌نویس
                        </button>

                    </div>
                </div>

                <!-- Category -->
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body">

                        <label class="form-label">دسته‌بندی</label>
                        <select name="product_category_id" class="form-select">
                            <?php show_categories_product_page() ?>
                        </select>

                    </div>
                </div>

                <!-- Quantity -->
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body">

                        <label class="form-label">تعداد موجودی</label>
                        <input type="number" name="product_quantity" class="form-control">

                    </div>
                </div>

                <!-- Image -->
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">

                        <label class="form-label">تصویر محصول</label>
                        <input type="file" name="file" class="form-control">

                    </div>
                </div>

            </div>

        </div>

    </form>

</div>