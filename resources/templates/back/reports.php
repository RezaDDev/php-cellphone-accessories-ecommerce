<div class="container-fluid py-4">

    <!-- Header -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">گزارشات فروش</h3>
        <small class="text-muted">نمایش جزئیات سفارشات و محصولات فروخته شده</small>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-4">

        <!-- Top Tools (future ready) -->
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">

            <h5 class="mb-0">لیست گزارشات</h5>

            <div class="d-flex gap-2">

                <input type="text" class="form-control form-control-sm" placeholder="جستجو...">

                <button class="btn btn-sm btn-outline-secondary">
                    Export
                </button>

            </div>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                    <tr>
                        <th>آیدی</th>
                        <th>آیدی محصول</th>
                        <th>آیدی سفارش</th>
                        <th>قیمت</th>
                        <th>نام محصول</th>
                        <th>تعداد</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php get_reports(); ?>
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>