<?php
require_once 'header.php';

require_once 'config.php';
if (isset($_COOKIE['customer'])) {
    $user_name = $_COOKIE['customer'];
} else {
    $user_name = '';
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_img = $_POST['product_img'];
    $product_quatity = 1;

    $sql = "SELECT * FROM cart WHERE id = '$product_id' AND customer = '$user_name'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo "
        <script>
            let ans =alert('Product already added to cart');
            window.location = 'http://localhost/hussain/index.php';
        </script>";
        // header("location : index.php");
    } else {
        $sql1 = "INSERT INTO cart (id,name,price,img,quantity,customer) VALUES ('$product_id','$product_name','$product_price','$product_img','$product_quatity','$user_name')";

        if ($conn->query($sql1) === TRUE) {
            echo "
            <script>
                 let ans =alert('Product added to cart');
                 window.location = 'http://localhost/hussain/index.php';

                
            </script>";
        }
    }
}
?>


<div class="hero-sec">
    <div id="carouselExample" class="carousel slide" data-bs-ride="true">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/images/slideshowV1-bg1.jpg" alt="img" class="img-fluid">
                <div class="hero-content position-absolute">
                    <span class="text-white">FASDIN STORE</span>
                    <h1 class="text-white">Burger & Drink Collection</h1>
                    <a href="shop.php" class="btn btn-main">SHOP NOW</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="assets/images/slideshowV1-bg2.jpg" alt="img" class="img-fluid">
                <div class="hero-content position-absolute">
                    <span class="text-white">SPACIAL DAY</span>
                    <h1 class="text-white">Delicious Burger Product</h1>
                    <a href="shop.php" class="btn btn-main">SHOP NOW</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="assets/images/slideshowV1-bg1.jpg" alt="img" class="img-fluid">
                <div class="hero-content position-absolute">
                    <span class="text-white">FASDIN STORE</span>
                    <h1 class="text-white">Burger & Drink Collection</h1>
                    <a href="shop.php" class="btn btn-main">SHOP NOW</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev carousel-btn-prev" type="button" data-bs-target="#carouselExample"
            data-bs-slide="prev">
            <div class="prev-inner">
                <i class="fa-solid fa-chevron-left "></i>
                <span class="ms-3">prev</span>
            </div>
        </button>
        <button class="carousel-control-next carousel-btn-next" type="button" data-bs-target="#carouselExample"
            data-bs-slide="next">
            <div class="next-inner">
                <span class="me-3">next</span>
                <i class="fa-solid fa-chevron-right"></i>

            </div>

        </button>
    </div>
</div>
<div class="categories sec-margin">
    <div class="container">
        <div class="row justify-center">
            <div class="col-12 mb-5">
                <h5 class="text-center first-line position-relative text-uppercase">Shop By Category</h5>
            </div>
            <?php
            $sql = 'SELECT id , category_name , img FROM category';
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // print_r($row);
                    ?>
                    <div class="col-2 text-center">
                        <a href="single.php?id=<?php echo $row['id'] ?>" target="_blank" class="text-decoration-none">
                            <div class="category-item">
                                <img src="admin/img/<?php echo $row['img'] ?>" alt="img" class="img-fluid">
                                <h6 class="mt-3 text-black"><?php echo $row['category_name'] ?></h6>
                            </div>
                        </a>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</div>
<div class="categories sec-margin">
    <div class="container-main">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h5 class=" second-line position-relative text-uppercase">best seller</h5>
                <span class="text-center text-gray fw-medium">Best Seller Product This Week!</span>
            </div>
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

<div class="featured sec-margin">
    <div class="container-main">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h5 class=" third-line position-relative text-uppercase mb-4 fs-4 ">Featured Collections</h5>
                <span class="text-center text-gray fw-medium fs-6">Don’t miss the exciting sales up to 20% on all
                    seasonal collections.</span>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="owl-carousel owl-carousel-stacked">
                    <div class="item">
                        <img src="assets/images/bannerV1-img1.jpg" alt="img" class="img-fluid">
                    </div>
                    <div class="item">
                        <img src="assets/images/bannerV1-img2.jpg" alt="img" class="img-fluid">
                    </div>
                    <div class="item">
                        <img src="assets/images/bannerV1-img3.jpg" alt="img" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid p-0">
        <div class="owl-carousel">
            <div class="item">
                <img src="assets/images/bannerV1-img1.jpg" alt="img" class="img-fluid">
            </div>
            <div class="item">
                <img src="assets/images/bannerV1-img2.jpg" alt="img" class="img-fluid">
            </div>
            <div class="item">
                <img src="assets/images/bannerV1-img3.jpg" alt="img" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<div class="sec-margin">
    <div class="container-main">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h5 class=" fourth-line position-relative text-uppercase mb-4 fs-4">Hot Deal</h5>
                <span class="text-center text-gray fw-medium fs-6">Don't Miss Today's Featured Deals.</span>
            </div>
        </div>
        <div class="row slider-two">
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
</div>

<div class="email-section sec-margin" style="background-color: #e6e6e6;">
    <div class="container-main">
        <div class="row align-items-center">
            <div class="col-6 text-center m-auto">
                <h5 class="fifth-line position-relative text-uppercase mb-4 fs-2 fw-semibold">GET UPDATE</h5>
                <span class="text-center text-gray fw-medium fs-6">Subscribe our newsletter and get <br>
                    discount 30% off</span>
            </div>
            <div class="col-6">
                <div class="input-group email-input-group mx-auto">
                    <input type="text" class="form-control email-input" placeholder="Your email address">
                    <span class="input-group-text bg-red email-btn" id="basic-addon2">
                        <i class="fa-solid fa-paper-plane" style="color: #ffffff;"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="blog-section sec-margin">
    <div class="container-main">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h5 class=" fourth-line position-relative text-uppercase mb-4 fs-4">our blogs</h5>
            </div>
            <?php
            $sql = "SELECT * FROM blogs";
            $result = $conn->query($sql);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $date_int = strtotime($row['date']);
                    $date = explode("-", date("Y-M-d", $date_int));
                    $date_year = $date[0];
                    $date_month = $date[1];
                    $date_day = $date[2];
                    ?>
                    <div class="col-4">
                        <div class="blog-inner">
                            <div class="blog-img position-relative">
                                <img src="admin/img/<?php echo $row['img']; ?>" alt="img" class="img-fluid">
                                <div class="date">

                                    <span class="fw-semibold"><?php echo $date_day; ?></span>
                                    <span class="fw-semibold"><?php echo strtoupper($date_month); ?></span>
                                </div>
                            </div>
                            <div class="blog-content fw-semibold p-3">
                                <a href="#" class="text-decoration-none text-secondary">NEWS</a>
                                <h4 class="py-2 ">
                                    <a href="#" class="text-decoration-none text-black">
                                        <?php echo $row['name']; ?>
                                    </a>
                                </h4>

                                <p class="text-secondary fw-normal">
                                    <?php
                                    $blog_text = $row['description'];
                                    if (strlen($blog_text) > 100) {
                                        $blog_text = substr($blog_text, 0, 100) . '...';
                                    }
                                    echo $blog_text;
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php }
            } ?>
        </div>
    </div>
</div>

<div class="post-section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h5 class=" sixth-line position-relative text-uppercase mb-4 fs-4 fw-semibold">Fasdin On Instagram
                </h5>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row slider-three">
           <?php 
             $sql = "SELECT * FROM insta_post";
             $result = $conn->query($sql);
             if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
            <div class="slick-img p-0">
                <img src="admin/img/<?php echo $row['img']; ?>" alt="img" class="img-fluid">
            </div>
           <?php 
           }
        }?>
        </div>
    </div>
</div>
<?php
require_once 'footer.php';
?>