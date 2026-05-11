<?php
// error_reporting(0);
 require_once 'config.php';
 if (isset($_COOKIE['customer'])) {
    $user_name = $_COOKIE['customer'];
 }else {
    $user_name = '';
 }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template</title>
    <link rel="stylesheet" href="assets/slick/slick.css">
    <link rel="stylesheet" href="assets/fontawesome/css/all.css">
    <link rel="stylesheet" href="assets/fontawesome/css/brands.css">
    <link rel="stylesheet" href="assets/fontawesome/css/solid.css">
    <link rel="stylesheet" href="assets/fontawesome/css/regular.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.css"
        integrity="sha512-UTNP5BXLIptsaj5WdKFrkFov94lDx+eBvbKyoe1YAfjeRPC+gT5kyZ10kOHCfNZqEui1sxmqvodNUx3KbuYI/A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
        integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .login_dropdown:hover .dropdown_content {
            opacity: 1 !important;
        }
    </style>
</head>

<body>
    <header>
        <nav class="nav-bar">
            <div class="container-main">
                <div class="row justify-content-between align-items-center">
                    <div class="col-2">
                        <a class="navbar-brand" href="index.php">
                            <img src="assets/images/logo.png" alt="img" class="img-fluid w-60">
                        </a>
                    </div>
                    <div class="col-8">
                        <div class="nav-links">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link  fs-nav" href="index.php">HOME</a>
                                </li>
                                <li class="nav-item position-relative">
                                    <a class="nav-link  fs-nav" href="shop.php">SHOP</a>
                                    <span class="position-absolute top-0 nav-badge">TREND</span>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-nav" href="index.php">FEATURED</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-nav" href="index.php">PAGES</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fs-nav" href="blogs.php">BLOGS</a>
                                </li>
                            </ul>
                        </div>

                    </div>
                    <div class="col-2">
                        <div class="nav-icon">
                            <ul class="navbar-nav d-flex">
                                <li class="nav-item">
                                    <a class="nav-link">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <div class="login_dropdown" style="position: relative;">
                                        <a href="log_in.php" class="nav-link">
                                            <i class="fa-regular fa-user"></i>
                                        </a>
                                        <div class="dropdown_content"
                                            style=" background-color: #f3f3f3; padding: 15px; position: absolute; z-index: 99; opacity: 0;">
                                            <a href="customer_dashboard.php" class="text-black fs-6">Dashboard</a>
                                            <a href="logout.php" class="text-black fs-6">Log out</a>
                                        </div>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link ">
                                        <i class="fa-regular fa-heart"></i>
                                    </a>
                                </li>
                                <li class="nav-item position-relative">
                                    <?php 
                                    $sql = "SELECT * FROM cart WHERE customer = '$user_name'";
                                    $result = mysqli_query($conn, $sql);
                                    $count_row = mysqli_num_rows($result);
                                    $count = $count_row;
                                    ?>
                                    <a class="nav-link" href="cart.php">
                                        <i class="fa-regular fa-clipboard"></i>
                                    </a>
                                    <span class="position-absolute nav-badge" style="top: -1px !important; border-radius: 10px;"><?php echo $count; ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>