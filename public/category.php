<!-- header part-->
<?php require_once("../resources/config.php"); ?>
<?php include(TEMPLATE_FRONT . DS . "header.php");?>

<div class="container my-5">

    <!-- Hero Section -->
    <div class="p-5 mb-5 bg-light rounded-4 shadow-sm text-center">

        <h1 class="fw-bold mb-3">
            به فروشگاه ما خوش آمدید
        </h1>

        <p class="text-muted col-lg-8 mx-auto">

            لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ
            و با استفاده از طراحان گرافیک است. چاپگرها و متون بلکه
            روزنامه و مجله در ستون و سطرآنچنان که لازم است.

        </p>

        <a href="shop.php" class="btn btn-primary btn-lg rounded-pill mt-3">

            مشاهده محصولات

        </a>

    </div>


    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">
            محصولات این دسته
        </h3>

        <span class="text-muted">
            بهترین انتخاب‌ها
        </span>

    </div>


    <!-- Products -->
    <div class="row g-4">

        <?php get_products_in_cat_page(); ?>

    </div>

</div>

<?php include(TEMPLATE_FRONT . DS . "footer.php")?>
