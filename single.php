<?php
require_once 'header.php';

$product_id = $_GET['product_id'];

if (isset($_POST['add_to_cart'])) {
    
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_img = $_POST['product_img'];
    $product_quatity = 1;
    
    $sql = "SELECT * FROM cart WHERE id = '$product_id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo "
        <script>
            alert('Product already added to cart');
        </script>";
    }else {
        $sql = "INSERT INTO cart (id,name,price,img,quantity) VALUES ('$product_id','$product_name','$product_price','$product_img','$product_quatity')";
    
        if($conn->query($sql) === TRUE) {
            echo "
            <script>
                alert('Product added to cart');
            </script>";
        }
    }
}

?>
<section>
    <div class="container-main">
        <form action="" method="post">
            <div class="row">
                <?php
                $sql = "SELECT * FROM products WHERE p_id = '$product_id'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $product_category = $row["category"];
                        ?>
                        <div class="col-12 mb-3 mt-1">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php"
                                            class="text-decoration-none text-black ">Home</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="single.php?product_id=<?php echo $row['p_id']; ?>"
                                            class="text-decoration-none text-red fw-medium">The
                                            Deli Taco Soft</a>
                                        <input type="hidden" name="product_name" value="<?php echo $row['p_id']; ?>">
                                    </li>

                                </ol>
                            </nav>
                        </div>

                        <div class="col-7">
                            <div class="product-img">
                                <div class="p-img">
                                    <img src="admin/img/<?php echo $row['images']; ?>" alt="img" class="img-fluid">
                                    <input type="hidden" name="product_img" value="<?php echo $row['images']; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-5">
                            <div class="product-info ps-6">
                                <div class="product-info-head d-flex justify-content-between align-items-baseline">
                                    <div class="product-info-heading">
                                        <h4 class="fw-medium"><?php echo $row['name']; ?></h4>
                                        <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
                                        <div class="product-price single-product-price">
                                            <span class="text-decoration-line-through text-secondary fw-medium">$3.00 USD</span>
                                            <span class="text-red o-price"><?php echo $row['price']; ?></span>
                                            <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                                        </div>
                                    </div>
                                    <div class="product-info-icon">
                                        <a href="#" class="text-decoration-none">
                                            <i class="fa-regular fa-heart"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="product-desc">
                                    <p class="fw-normal text-secondary">
                                        <?php echo $row['description']; ?>
                                    </p>
                                    <input type="hidden" name="product_desc" value="<?php echo $row['description']; ?>">
                                </div>
                                <div class="product-quality">
                                    <div class="pq-box">
                                        <h5 class="pq-heading fw-medium text-success">Special Offer</h5>
                                        <ul class="list-unstyled pq-list">
                                            <li>
                                                <span class="text-success fw-medium ">In Stock</span>
                                            </li>
                                            <li>
                                                <span class="text-success fw-medium ">Free delivery available*</span>
                                            </li>
                                            <li>
                                                <span class="text-success fw-medium ">Sale 30% Off Use Code: Deal30</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="pq-quantity">
                                    <h6> <span>22</span> sold in last <span>24</span> Hour</h6>
                                    <div class="pq-progress">
                                        <h6>🔥 HURRY! ONLY LEFT IN STOCK</h6>
                                        <div class="progress" role="progressbar" aria-label="danger striped example"
                                            aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger"
                                                style="width: 75%"></div>
                                        </div>
                                        <div class="product-info-links d-flex py-4">
                                            <a href="#" class="text-decoration-none text-black fs-6 fw-bold me-4">
                                                <span>Size guide</span>
                                            </a>
                                            <a href="#" class="text-decoration-none text-black fs-6 fw-bold me-4">
                                                <span>Delivery & Return</span>
                                            </a>
                                            <a href="#" class="text-decoration-none text-black fs-6 fw-bold me-4">
                                                <span>Ask a Question</span>
                                            </a>
                                        </div>

                                        <div class="product-carting d-flex align-items-center">
                                            <div class="">
                                                <input type="number" value="1" min="1" class="form-control" name="quantity">
                                            </div>
                                            <button class="btn-cart" name="add_to_cart">Add to cart</button>
                                        </div>

                                        <div class="product-buying my-4">
                                            <button class="btn-buy">Buy it now</button>
                                        </div>

                                        <div class="product-info-footer d-flex flex-column ">
                                            <span class="fw-semibold my-3">Real time <span class="text-red">24</span> Visitor
                                                right now</span>
                                            <span>Category:
                                                <a href="shop.php" class="text-decoration-none text-secondary">Best Seller</a>,
                                                <a href="index.php" class="text-decoration-none text-secondary">Home page</a>,
                                                <a href="shop.php" class="text-decoration-none text-secondary">Top rate</a>
                                            </span>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php
                    }
                } else {
                    echo "No data found";
                }
                ?>
            </div>
        </form>
    </div>
</section>
<section class="service-section my-5">
    <div class="container-main">
        <div class="row">
            <div class="col-3">
                <div class="service-box text-center d-flex flex-column">
                    <i class="bi bi-airplane" style="transform: rotate(45deg);"></i>
                    <span class="text-uppercase">WORLDWIDE SHIPPING</span>
                </div>
            </div>
            <div class="col-3">
                <div class="service-box text-center d-flex flex-column">
                    <i class="bi bi-clipboard-check"></i>
                    <span class="text-uppercase">FREE 60-DAY RETURNS</span>
                </div>
            </div>
            <div class="col-3">
                <div class="service-box text-center d-flex flex-column">
                    <i class="bi bi-patch-check"></i>
                    <span class="text-uppercase">24 MONTH WARRANTY</span>
                </div>
            </div>
            <div class="col-3">
                <div class="service-box text-center d-flex flex-column">
                    <i class="bi bi-shield-check"></i>
                    <span class="text-uppercase">100% SECURE PAYMENT</span>
                </div>
            </div>

        </div>
    </div>
</section>
<section class="product-info-main">
    <div class="product-info-nav-main">
        <div class="container-main">
            <div class="row">
                <div class="col-12">
                    <div class="product-info-nav d-flex justify-content-center">
                        <ul class="d-flex">
                            <li class="nav-item" role="presentation">
                                <a href="#" class="text-secondary active">DISCRIPTION</a>
                            </li>
                            <li class="nav-item " role="presentation">
                                <a href="#" class="text-secondary">
                                    ADDITIONAL INFORMATION
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="#" class="text-secondary">REVIEW</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="product-info-desc-main">
        <div class="container container-main-new">
            <div class="row align-items-center">
                <div class="col-6 p-0">
                    <div class="product-decs-img">
                        <img src="assets/images/img_des1.jpg" alt="img" class="img-fluid">
                    </div>
                </div>
                <div class="col-6">
                    <div class="product-decs-info">
                        <h1 class="fw-light">The Best Dishes</h1>
                        <p class="text-second">Experimentation in the kitchen and focus on excellence are among our
                            main <br> driving forces in cooking.</p>
                        <p class="text-second">We have a proper passion for cooking. Love is the secret ingredient
                            that makes <br> all our
                            meals taste better and magical.</p>
                        <a href="#" class="text-decoration-none">Buy now</a>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">

                <div class="col-6">
                    <div class="product-decs-info product-decs-info-sec">
                        <h2 class="fw-light">We Have Excellent Pizza</h2>
                        <p class="text-second lh-base">Pizzhen an unknown printer took a galley of type and
                            scrambled it <br> to make a type specimen bookIt hasey survived not only five <br>
                            centuries, but also the leap into electronic typesetting,</p>
                        <p class="text-second mb-0 lh-base">If you’re having a meeting, working late at night and
                            need an <br> extra push.Let us know and we will be there</p>
                        <a href="#" class="text-decoration-none">Buy now</a>
                    </div>
                </div>
                <div class="col-6 p-0">
                    <div class="product-decs-img">
                        <img src="assets/images/img_des2.jpg" alt="img" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="product-info-nav-main product-info-nav-main-links">
        <div class="container-main">
            <div class="row">
                <div class="col-12">
                    <div class="product-info-nav-links d-flex justify-content-center align-items-center">
                        <ul class="d-flex gap-3 align-items-center">
                            <li class="nav-item " role="presentation">
                                <a href="#" class="text-secondary">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            </li>
                            <li class="nav-item " role="presentation">
                                <a href="#" class="text-secondary">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="#" class="text-secondary">
                                    <i class="fa-brands fa-pinterest-p"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="mt-5 related-product-main">
    <div class="container-main">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h5 class=" sixth-line position-relative text-uppercase mb-4 fs-4 fw-semibold">Related Products</h5>
            </div>
        </div>
        <div class="row related-product">
            <?php
            $sql = "SELECT p_id , name , images ,price FROM products WHERE category = '$product_category'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // print_r($row);
                    ?>
                    <div class="col-3">
                        <div class="seller-item-main position-relative">
                            <a href="#" target="_blank" class="text-decoration-none">
                                <div class="seller-item text-center position-relative mb-4">
                                    <img src="admin/img/<?php echo $row['images']; ?>" alt="img" class="img-fluid">
                                    <h6 class="mt-3 text-black fw-medium"><?php echo $row['name']; ?></h6>
                                    <span><span class="text-red"><?php echo $row['price']; ?></span></span>
                                    <div class="seller-icon">
                                        <ul class="list-unstyled d-flex">
                                            <li>
                                                <a href="#" class="text-decoration-none">
                                                    <i class="fa-regular fa-clipboard"></i>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="text-decoration-none">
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
                                </div>
                            </a>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</section>

<footer class="footer-section py-5 f-bg m-0">
    <div class="container-main">
        <div class="row">
            <div class="col-3">
                <div class="footer-logo ">
                    <a href="#" class="text-decoration-none">
                        <img src="assets/images/logo.png" alt="img" class="img-fluid mb-4" width="130">
                    </a>
                    <p>
                        Sophisticated simplicity for the <br>
                        independent mind.
                    </p>
                    <ul class="d-flex footer-links">
                        <li>
                            <a href="#" class="text-dark pe-4">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-dark pe-4">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-dark pe-4">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-dark pe-4">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-3">
                <div class="footer-info-links">
                    <h6 class="fw-bold footer-title">Help & Information</h6>
                    <ul>
                        <li>
                            <a href="#" class="text-dark">Help Center</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Delivery Information</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Privacy Policy</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Terms & Conditions</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Contact Us</a>
                        </li>
                </div>
            </div>
            <div class="col-3">
                <div class="footer-info-links">
                    <h6 class="fw-bold footer-title">Quik Shop</h6>
                    <ul>
                        <li>
                            <a href="#" class="text-dark">Pagination</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Terms to use</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Privacy Policy</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Terms & Conditions</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Contact Us</a>
                        </li>
                </div>
            </div>
            <div class="col-3">
                <div class="footer-info-links">
                    <h6 class="fw-bold footer-title">Category</h6>
                    <ul>
                        <li>
                            <a href="#" class="text-dark">Pizza</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Burger</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">French Fries</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Hot Dog</a>
                        </li>
                        <li>
                            <a href="#" class="text-dark">Cheese Burger</a>
                        </li>
                </div>
            </div>
        </div>
    </div>

</footer>
<div class="copyright-main border-top py-4 f-bg">
    <div class="copyright-inner">
        <div class="container-main">
            <div class="row">
                <div class="col-6">
                    <p class="mb-0">© Copyright 2024 | FasdinStore By <a href="#"
                            class="text-decoration-none text-secondary">ThemeOcean</a>. Powered by Shopify.</p>
                </div>
                <div class="col-6">
                    <div class="paycopyright text-end">
                        <img src="assets/images/pay_copyright.png" alt="img" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>