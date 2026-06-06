<div class="container-fluid py-4">

    <!-- Header -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">مدیریت اسلایدرها</h3>
        <small class="text-muted">افزودن و مدیریت تصاویر اسلایدر سایت</small>
    </div>

    <div class="row g-4">

        <!-- ADD SLIDE -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <h5 class="mb-3">افزودن اسلاید جدید</h5>

                    <?php add_slides(); ?>

                    <?php if (function_exists('display_message')): ?>
                        <div class="alert alert-success py-2">
                            <?php display_message(); ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="post" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">تصویر اسلایدر</label>
                            <input type="file" name="file" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">عنوان اسلایدر</label>
                            <input type="text" name="slide_title" class="form-control" placeholder="مثلاً: تخفیف ویژه تابستان">
                        </div>

                        <button type="submit" name="add_slide" class="btn btn-primary w-100">
                            افزودن اسلایدر
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- CURRENT SLIDE -->
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">اسلاید فعال</h5>
                </div>

                <div class="card-body">
                    <?php get_current_slide_in_admin(); ?>
                </div>

            </div>

        </div>

    </div>

    <!-- ALL SLIDES -->
    <div class="mt-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">اسلایدرهای موجود</h4>
        </div>

        <div class="row g-4">
            <?php get_slide_thumbnails(); ?>
        </div>

    </div>

</div>