<!-- header part-->
<?php require_once("../resources/config.php"); ?>
<?php include(TEMPLATE_FRONT . DS . "header.php");?>

<!-- Page Content -->
<div class="container my-5">

    <header class="text-center mb-4">
        <h1 class="fw-bold">ورود</h1>
        <div class="mt-3">
            <?php display_message(); ?>
        </div>
    </header>

    <div class="row justify-content-center">
        <div class="col-md-4">

            <form action="" method="post">

                <?php login_user(); ?>

                <div class="mb-3">
                    <label class="form-label">اسم کاربری</label>
                    <input type="text" name="username" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">رمز</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="d-grid">
                    <input type="submit" name="submit" class="btn btn-primary" value="ورود">
                </div>

            </form>

        </div>
    </div>

</div>

<?php include(TEMPLATE_FRONT . DS . "footer.php")?>
