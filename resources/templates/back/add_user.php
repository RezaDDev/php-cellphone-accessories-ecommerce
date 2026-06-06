<?php add_user(); ?>

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">افزودن کاربر جدید</h3>
        <small class="text-muted">اطلاعات کاربر را وارد کنید</small>
    </div>

    <form action="" method="post" enctype="multipart/form-data">

        <div class="row g-4">

            <!-- LEFT: Avatar Preview -->
            <div class="col-lg-4">

                <div class="card shadow-sm border-0 rounded-4 text-center p-4">

                    <div class="mb-3">
                        <div class="user-avatar mx-auto">
                            <span class="fa fa-user fa-4x text-secondary"></span>
                        </div>
                    </div>

                    <h6 class="mb-1">تصویر کاربر</h6>
                    <small class="text-muted">آپلود تصویر پروفایل</small>

                    <input type="file" name="file" class="form-control mt-3">

                </div>

            </div>

            <!-- RIGHT: Form -->
            <div class="col-lg-8">

                <div class="card shadow-sm border-0 rounded-4 p-4">

                    <h5 class="mb-4">اطلاعات کاربر</h5>

                    <div class="mb-3">
                        <label class="form-label">نام کاربری</label>
                        <input type="text" name="username" class="form-control" placeholder="مثلاً: admin">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ایمیل</label>
                        <input type="email" name="email" class="form-control" placeholder="example@gmail.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">رمز عبور</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" name="add_user" class="btn btn-primary px-4">
                            افزودن کاربر
                        </button>
                    </div>

                </div>

            </div>

        </div>

    </form>
</div>