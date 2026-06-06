<!-- Configuration-->
<?php require_once("../resources/config.php"); ?>

<!-- Header-->
<?php include(TEMPLATE_FRONT . "/header.php");?>

<!-- Contact Section -->

<div class="container my-5">

    <div class="row mb-4">
        <div class="col-12 text-center">

            <h2 class="fw-bold">با ما در تماس باشید!</h2>

            <div class="text-muted mt-3">
                <?php display_message(); ?>
            </div>

        </div>
    </div>

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <form id="contactForm" method="post">

                <?php send_message(); ?>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">اسم شما</label>
                        <input type="text" name="name" class="form-control" placeholder="اسم شما" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">ایمیل</label>
                        <input type="email" name="email" class="form-control" placeholder="ایمیل شما" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">شماره تماس</label>
                        <input type="text" name="subject" class="form-control" placeholder="شماره تماس">
                    </div>

                    <div class="col-12">
                        <label class="form-label">پیام شما</label>
                        <textarea name="message" class="form-control" rows="6" placeholder="پیام خود را بنویسید..." required></textarea>
                    </div>

                    <div class="col-12 text-center mt-3">
                        <button type="submit" name="submit" class="btn btn-primary px-4">
                            ارسال پیام
                        </button>
                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<?php include(TEMPLATE_FRONT . "/footer.php");?>
