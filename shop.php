<?php require_once 'header.php'; ?>
<div class="top-heading">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-center"
                style="background-image: url(assets/images/bg_page.webp); background-position: center; background-size: cover; padding: 30px 0;">
                <h1 class="text-white h-product">Products</h1>
                <span class="text-white h-span fw-normal">Home
                    <i class="fa-solid fa-chevron-right px-2"></i>
                    Shop
                </span>
            </div>
        </div>
    </div>
</div>

<div class="header-btn my-5">
    <div class="container-main">
        <div class="row">
            <div class="col-12">
                <ul class="d-flex justify-content-between">
                    <li>
                        <a href="#" class="btn btn-filter">
                            <i class="fa-solid fa-filter pe-2"></i>
                            Filter
                        </a>
                    </li>
                    <li class="d-flex align-items-center ">
                        <span class="d-flex align-items-baseline overflow-hidden pagi-span">
                            <ul class="d-flex pagi-list">
                                <li><a href="#" class="btn-pagination pagi-padding">1</a></li>
                                <li><a href="#" class="btn-pagination pagi-padding">2</a></li>
                                <li><a href="#" class="btn-pagination pagi-padding">3</a></li>
                                <li><a href="#" class="btn-pagination pagi-padding">4</a></li>
                            </ul>
                            <a href="#" class="btn-pagination">
                                <i class="fa-brands fa-windows"></i>
                            </a>

                        </span>

                        <a href="#">
                            <div class="dropdown fs-7">
                                <a class="border-bottom text-secondary dropdown-toggle pb-1" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Deafault Sorting
                                </a>

                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Action</a></li>
                                    <li><a class="dropdown-item" href="#">Another action</a></li>
                                    <li><a class="dropdown-item" href="#">Something else here</a></li>
                                </ul>
                            </div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<section class="mb-5">
    <div class="container-main">
        <div class="row">
            <div class="col-12">
                <div class="section-head d-flex align-items-center">
                    <img src="assets/images/icon-bestseller.svg" alt="img" class="img-fluid">
                    <h6 class="text-uppercase m-0">best seller</h6>
                </div>
            </div>
        </div>
        <div class="row best-seller-slider">
            <?php
            $sql = 'SELECT p_id, name , images ,price FROM products';
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

                    ?>

                    <div class="col-4">
                        <div class="seller-item-main position-relative">
                            <a href="single.php?product_id=<?php echo $row['p_id']; ?>" target="_blank"
                                class="text-decoration-none ">
                                <div class="seller-item text-center mb-4">
                                    <img src="admin/img/<?php echo $row['images'] ?>" alt="img" class="img-fluid">
                                    <h6 class="mt-3 text-black fw-medium"><?php echo $row['name'] ?></h6>
                                    <span><span class="text-red"><?php echo $row['price'] ?></span></span>
                                </div>
                                <div class="seller-icon seller-icon-two">
                                    <ul class="list-unstyled d-flex">
                                        <li>
                                            <form method="POST">
                                                <input type="hidden" name="product_id" value="<?php echo $row['p_id']; ?>">
                                                <input type="hidden" name="product_img" value="<?php echo $row['images']; ?>">
                                                <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
                                                <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                                                <button type="submit" class="text-decoration-none" name="add_to_cart"
                                                    style="border: 0px; background-color: transparent;">
                                                    <i class="fa-regular fa-clipboard"></i>
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <a class="text-decoration-none">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="text-decoration-none">
                                                <i class="fa-regular fa-heart"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                            </a>
                        </div>
                    </div>

                    <?php
                }
            } ?>
        </div>
    </div>
</section>
<div class="categories">
    <div class="container-main">
        <div class="row">
            <div class="col-12">
                <div class="section-head d-flex align-items-center">
                    <img src="assets/images/product_icon.png" alt="img" class="img-fluid">
                    <h6 class="text-uppercase m-0">Products</h6>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- <div class="col-12 head-border">
                <div class="categories-title text-center">
                </div>
            </div> -->
            <?php
            $sql = 'SELECT p_id , name , images ,price FROM products';
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-3">
                        <div class="seller-item-main position-relative">
                            <a href="single.php?product_id=<?php echo $row['p_id']; ?>" target="_blank"
                                class="text-decoration-none ">
                                <div class="seller-item text-center mb-4">
                                    <img src="admin/img/<?php echo $row['images'] ?>" alt="img" class="img-fluid">
                                    <h6 class="mt-3 text-black fw-medium"><?php echo $row['name'] ?></h6>
                                    <span><span class="text-red"><?php echo $row['price'] ?></span></span>

                                </div>
                                <div class="seller-icon seller-icon-two">
                                    <ul class="list-unstyled d-flex">
                                        <li>
                                            <form method="POST">
                                                <input type="hidden" name="product_id" value="<?php echo $row['p_id']; ?>">
                                                <input type="hidden" name="product_img" value="<?php echo $row['images']; ?>">
                                                <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
                                                <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                                                <button type="submit" class="text-decoration-none" name="add_to_cart"
                                                    style="border: 0px; background-color: transparent;">
                                                    <i class="fa-regular fa-clipboard"></i>
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <a class="text-decoration-none">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="text-decoration-none">
                                                <i class="fa-regular fa-heart"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </a>
                        </div>
                    </div>

                    <?php
                }
            } ?>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>