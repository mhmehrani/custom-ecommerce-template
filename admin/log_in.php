<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin</title>
  <link rel="stylesheet" href="../assets/slick/slick.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/all.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/brands.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/solid.css">
  <link rel="stylesheet" href="../assets/fontawesome/css/regular.css">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <section class="log_in">
    <div class="container-main">
        <div class="row justify-content-between">
            <?php
            if (!isset($_COOKIE['is_login'])) {
                ?>
                <div class="col-5 mx-auto">
                    <form action="" method="post" class="form-padding">
                        <div class="form_head text-center">
                            <span class="fw-semibold">LOGIN</span>
                        </div>
                        <div class="form_input d-flex mb-3 align-items-baseline">
                            <label for="" class="form-label fw-medium w-50">Email Address</label>
                            <input type="text" class="border-bottom" placeholder="Email Address" name="email">
                        </div>
                        <div class="form_input d-flex mb-5 align-items-baseline ">
                            <label for="" class="form-label fw-medium w-50">Password</label>
                            <input type="password" class="border-bottom" placeholder="Password" name="password">
                        </div>
                        <div class="form_head text-center">
                            <button type="submit" class="fw-semibold form_btn" name="login">LOG IN</button>
                        </div>
                        <div class="form_head text-center form_link">
                            <a href="index.html" class="text-black pe-3">Return to Store</a>
                            <a href="index.html" class="text-black">Forgot your Password?</a>
                        </div>
                    </form>
                </div>
                <?php
            } else {
                header('Location: index.php');
            }
            ?>
        </div>
    </div>
</section>  
</body>

</html>
