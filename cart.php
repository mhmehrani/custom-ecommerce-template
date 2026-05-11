<?php
if (!isset($_COOKIE['is_login'])) {
    header('location: index.php');
}

if (!isset($_COOKIE['customer'])) {
    header('location : index.php');
}

$user_name = $_COOKIE['customer'];

require 'header.php';

?>

<div class="categories sec-margin">
    <div class="container-main">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h5 class=" second-line position-relative text-uppercase">your cart</h5>
                <span class="text-center text-gray fw-medium">Products that you like to buy!</span>
            </div>
            <?php
            $sql = "SELECT id , name , img ,price, quantity , customer FROM cart WHERE customer = '$user_name'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // print_r($row);
                    ?>
                    <div class="col-3">
                        <div class="seller-item-main position-relative">
                            <a href="single.php?product_id=<?php echo $row['id']; ?>" target="_blank"
                                class="text-decoration-none ">

                                <div class="seller-item text-center mb-4">
                                    <div class="">
                                        <img src="admin/img/<?php echo $row['img'] ?>" alt="img"
                                            class="img-fluid seller-item-img">
                                    </div>
                                    <h6 class="mt-3 text-black fw-medium"><?php echo $row['name'] ?></h6>
                                    <span><span class="text-decoration-line-through text-secondary">$25.00</span> <span
                                            class="text-red"><?php echo $row['price'] ?></span></span>

                                </div>
                                <div class="seller-icon">
                                    <ul class="list-unstyled d-flex">
                                        <li>
                                            <form method="POST">

                                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                                <input type="hidden" name="product_img" value="<?php echo $row['img']; ?>">
                                                <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
                                                <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                                                <button type="submit" class="text-decoration-none" name="add_to_cart"
                                                    style="border: 0px; background-color: transparent;">
                                                    <i class="fa-regular fa-clipboard"></i>
                                                </button>
                                            </form>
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
                            </a>
                        </div>
                    </div>
                    <?php
                }
            }else {
                echo'<h4 class ="text-center">No Data In Your Cart!</h4>';
            } ?>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>