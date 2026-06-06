
<div class="col-lg-12">


    <h1 class="page-header">
        کاربران

    </h1>
    <p class="bg-success">
    </p>

    <a href="index.php?add_user" class="btn btn-primary">افزودن کاربر</a>


    <div class="col-md-12">

        <table class="table table-hover">
            <thead>
            <tr>
                <th>آیدی کاربر</th>
                <th>نام کاربری</th>
                <th>ایمیل</th>
                <th>حذف</th>
            </tr>
            </thead>
            <tbody>

            <tr>
                <?php show_users_in_admin () ?>
            </tr>

            </tbody>
        </table> <!--End of Table-->


    </div>
</div>