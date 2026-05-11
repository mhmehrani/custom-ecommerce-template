<?php
require 'admin_nav.php';
$product_id = $_GET['id'];
if (isset($_POST['add_product'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_description = $_POST['product_description'];
    $product_category = $_POST['category'];
    $product_image = $_FILES['product_image']['name'];
    $product_image_tmp = $_FILES['product_image']['tmp_name'];

    move_uploaded_file($product_image_tmp, 'img/'. $product_name);

    $sql = "UPDATE products SET name = '$product_name', price = '$product_price', description = '$product_description', category = '$product_category' WHERE p_id = $product_id";
    $result = $conn->query($sql);

    if ($result){
        header("location: index.php");
    }
    
}
?>

<div class="add_product_inner w-50 mt-5">
    <h3 class=" py-3">Edit Product</h3>
    <?php
    $sql = "SELECT * FROM products WHERE p_id = $product_id";
    $result1 = $conn->query($sql);
    if ($result1->num_rows > 0) {
        while ($row = $result1->fetch_assoc()) {
            ?>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="product_name" value="<?php echo $row['name']; ?>">
                    <div id="emailHelp" class="form-text"></div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Product Price</label>
                    <input type="text" class="form-control" name="product_price" value="<?php echo $row['price'] ?>">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Product Description</label>
                    <input type="text" class="form-control" name="product_description"
                        value="<?php echo $row['description'] ?>">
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
                        while ($row1 = $result->fetch_assoc()) {
                            ?>
                            <option value="<?php echo $row1['id'] ?>" <?php if ($row1['id'] == $row['category']) {
                                   echo 'selected';
                               } ?>><?php echo $row1['category_name'] ?></option>
                        <?php }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Product Image</label>
                    <input type="file" class="form-control" name="product_image" id="exampleInputPassword1">
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-3" name="add_product">UPDATE</button>
            </form>
            <?php
        }
    } ?>
</div>



<?php require 'admin_footer.php'; ?>