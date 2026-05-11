<?php
require 'admin_nav.php';

if (isset($_POST['add_product'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_description = $_POST['product_description'];
    $category = $_POST['category'];

    $get_img = explode(".", $_FILES['product_image']['name']);
    $img_type = $get_img[1];
    $img_name = rand(1000, 9999) . "." . $img_type;
    $tmp_name = $_FILES['product_image']['tmp_name'];
    move_uploaded_file($tmp_name, "img/$img_name");

    $sql = 'INSERT INTO products (name , price , description , images , category) VALUES ("' . $product_name . '","' . $product_price . '","' . $product_description . '","' . $img_name . '","' . $category . '")';
    $result = $conn->query($sql);
    if ($result) {
        echo "<div class='alert alert-success mt-3 w-50 mx-auto' role='alert'>Product Added Successfully</div>";
    } else {
        echo "<div class='alert alert-danger mt-3 w-50 mx-auto' role='alert'>Product Not Added</div>";
    }
}

?>

<div class="add_product_inner w-50 mt-5">
    <h3 class=" py-3">Add Product</h3>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" class="form-control" name="product_name">
            <div id="emailHelp" class="form-text"></div>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Product Price</label>
            <input type="text" class="form-control" name="product_price">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Product Description</label>
            <input type="text" class="form-control" name="product_description">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Product Category</label>
            <?php 
            $sql = 'SELECT * FROM category';
            $result = $conn->query($sql);
            ?>
            <select class="form-select" aria-label="Default select example" name="category">
                <option value="" disabled selected>Select a Category</option>
                <?php
                while ($row = $result->fetch_assoc()) {
                    echo '<option value="' . $row['id'] . '">' . $row['category_name'] . '</option>';
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Product Image</label>
            <input type="file" class="form-control" name="product_image" id="exampleInputPassword1">
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-3" name="add_product">Submit</button>
    </form>
</div>



<?php require 'admin_footer.php'; ?>