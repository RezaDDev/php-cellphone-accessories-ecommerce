<?php add_category(); ?>

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">مدیریت دسته‌بندی محصولات</h3>
        <small class="text-muted">افزودن و مدیریت دسته‌بندی‌ها</small>
    </div>

    <div class="row g-4">

        <!-- ADD CATEGORY FORM -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <h5 class="mb-3">افزودن دسته‌بندی</h5>

                    <?php if (function_exists('display_message')): ?>
                        <div class="mb-3">
                            <div class="alert alert-success py-2">
                                <?php display_message(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="" method="post">

                        <div class="mb-3">
                            <label class="form-label">عنوان دسته‌بندی</label>
                            <input name="cat_title" type="text" class="form-control" placeholder="مثلاً: موبایل">
                        </div>

                        <button name="add_category" type="submit" class="btn btn-primary w-100">
                            افزودن دسته‌بندی
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- CATEGORY TABLE -->
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">لیست دسته‌بندی‌ها</h5>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                            <tr>
                                <th>آیدی</th>
                                <th>عنوان</th>
                                <th></th>
                            </tr>
                            </thead>

                            <tbody>
                            <?php show_categories_in_admin(); ?>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>