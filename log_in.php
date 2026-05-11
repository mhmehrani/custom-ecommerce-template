<?php require_once 'header.php'; ?>
<section class="log_in">
    <div class="container-main">
        <div class="row justify-content-between">
            <?php
            if (!isset($_COOKIE['is_login'])) {
              require 'log-register-form.php';
            } else {
            ?>
                <div class="col-6 mx-auto py-5">
                    <div class="alert alert-success" role="alert">
                        <h4 class="alert-heading text-center">Well Come!</h4>
                        <p class="text-center">Aww yeah, you successfully read this important alert message. This example text is going to run a bit longer so that you can see how spacing within an alert works with this kind of content.</p>
                        <hr>
                        <p class="mb-0 text-center">Whenever you need to, be sure to use margin utilities to keep things nice and tidy.</p>
                        <p class="text-center mt-3">
                            <a href="index.php" class=" link-success link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Go to Home</a> or
                            <a href="logout.php" class="link-success link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Logout</a>
                        </p>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>
<?php require_once 'footer.php'; ?>