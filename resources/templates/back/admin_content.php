<!-- DASHBOARD -->

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">داشبورد مدیریت</h3>
        <small class="text-muted">خلاصه وضعیت فروشگاه</small>
    </div>

    <!-- STATS CARDS -->
    <div class="row g-4 mb-4">

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">سفارشات</h6>
                        <h3 class="fw-bold mb-0">
                            <?php echo count_all_records('orders') ?>
                        </h3>
                    </div>
                    <div class="icon-box bg-warning-subtle text-warning">
                        <i class="fa fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">محصولات</h6>
                        <h3 class="fw-bold mb-0">
                            <?php echo count_all_records('products') ?>
                        </h3>
                    </div>
                    <div class="icon-box bg-danger-subtle text-danger">
                        <i class="fa fa-box"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted">دسته‌بندی‌ها</h6>
                        <h3 class="fw-bold mb-0">
                            <?php echo count_all_records('categories') ?>
                        </h3>
                    </div>
                    <div class="icon-box bg-success-subtle text-success">
                        <i class="fa fa-tags"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- TABLE SECTION -->
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">آخرین تراکنشها</h5>
            <a href="index.php?orders" class="btn btn-sm btn-outline-primary">
                مشاهده همه
            </a>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>سفارش</th>
                        <th>تاریخ</th>
                        <th>زمان</th>
                        <th>قیمت</th>
                        <th></th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php display_orders(); ?>
                    </tbody>
                </table>

            </div>

        </div>
    </div>

</div>