<!-- header part -->
<?php require_once("../resources/config.php"); ?>
<?php include(TEMPLATE_FRONT . DS . "header.php"); ?>


<!-- Page Content -->
<div class="container my-4">

    <div class="row">

        <!-- Side Navigation -->
        <?php include(TEMPLATE_FRONT . DS . "side_nav.php"); ?>

        <div class="col-md-9">


            <!-- Products -->
            <div class="row g-4">
                <?php get_products_with_pagination(); ?>
            </div>

        </div>

    </div>

</div>
<?php include(TEMPLATE_FRONT . DS . "footer.php")?>
