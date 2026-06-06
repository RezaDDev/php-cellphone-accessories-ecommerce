<?php require_once("../resources/config.php"); ?>
<?php include(TEMPLATE_FRONT . DS . "header.php");?>

<!-- Page Content -->



<div class="container my-4">

    <!-- Slider -->
    <div class="row mb-4">
        <div class="col-12">
            <?php include(TEMPLATE_FRONT . DS . "slider.php"); ?>
        </div>
    </div>

    <!-- Products -->
    <div class="row g-4 text-center">

        <?php get_products_with_pagination(3); ?>

    </div>

</div>


<?php include(TEMPLATE_FRONT . DS . "footer.php")?>
