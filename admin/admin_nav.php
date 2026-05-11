<?php 
  require 'config.php';

  if (!isset($_COOKIE["is_login"])) {
    header("location:log_in.php");
  }
  if (!isset($_COOKIE["is_admin"])) {
    header("location:../index.php");
  }
?>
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
<section class="dashboard-sidebar" style="height: 100vh !important;">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6 col-lg-2 col-10 ps-3" style="background-color: #113f67;">
          <div class="side-bar-heading py-3 px-2">
            <span class="text-white fs-5">Menu</span>
          </div>

          <div class="side-bar-links">
            <ul>
              <li class="py-3 px-2">
                <a href="index.php" class="text-light"><i class="fa-solid fa-gauge"></i>&nbsp;&nbsp; Dashboard</a>
              </li>
              <li class="py-3 px-2">
                <a href="product.php" class="text-light"><i class="fa-solid fa-cart-shopping"></i>&nbsp;&nbsp; Products</a>
              </li>
              <li class="py-3 px-2">
                <a href="customer.php" class="text-light"><i class="fa-regular fa-address-card"></i>&nbsp;&nbsp; Customers</a>
              </li>
              <li class="py-3 px-2">
                <a href="order.php" class="text-light"><i class="fa-brands fa-wpforms"></i>&nbsp;&nbsp; Orders</a>
              </li>
              <li class="py-3 px-2">
                <a href="category.php" class="text-light"><i class="fa-solid fa-table"></i>&nbsp;&nbsp; Category</a>
              </li>
            </ul>
          </div>
          <div class="side-bar-heading py-3 px-2">
            <span class="text-white fs-5 ">Admin Links</span>
          </div>

          <div class="side-bar-links">
            <ul>
              <li class="py-3 px-2">
                <a href="../logout.php" class="text-light"><i class="fa-solid fa-right-from-bracket"></i>&nbsp;&nbsp; Log out</a>
              </li>
              <li class="py-3 px-2">
                <a href="add_customer.php" class="text-light"><i class="fa-solid fa-user-plus"></i>&nbsp;&nbsp; Add Customer</a>
              </li>
              <li class="py-3 px-2">
                <a href="delete_customer.php" class="text-light"><i class="fa-solid fa-user"></i>&nbsp;&nbsp; Delete Customer</a>
              </li>
              <li class="py-3 px-2">
                <a href="add_product.php" class="text-light"><i class="fa-solid fa-square-plus"></i>&nbsp;&nbsp; Add Product</a>
              </li>
              <li class="py-3 px-2">
                <a href="delete_product.php" class="text-light"><i class="fa-solid fa-square-minus"></i>&nbsp;&nbsp; Delete Product</a>
              </li>
              <li class="py-3 px-2">
                <a href="update_product.php" class="text-light"><i class="fa-solid fa-square-pen"></i></i>&nbsp;&nbsp;  Update Product</a>
              </li>
              <li class="py-3 px-2">
                <a href="add_blog.php" class="text-light"><i class="fa-solid fa-square-plus"></i>&nbsp;&nbsp; Add Blog</a>
              </li>
              <li class="py-3 px-2">
                <a href="delete_blog.php" class="text-light"><i class="fa-solid fa-square-minus"></i>&nbsp;&nbsp; Delete Blog</a>
              </li>
              <li class="py-3 px-2">
                <a href="update_blog.php" class="text-light"><i class="fa-solid fa-square-pen"></i></i>&nbsp;&nbsp;  Update Blog</a>
              </li>
              <li class="py-3 px-2">
                <a href="add_post.php" class="text-light"><i class="fa-solid fa-square-plus"></i>&nbsp;&nbsp; Add Post</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-sm-6 col-lg-10 ps-4">

      