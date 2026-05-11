<?php
require 'admin_nav.php';

if (isset($_POST['add_product'])) {
    $category_name = $_POST['category_name'];

    $get_img = explode(".", $_FILES['category_image']['name']);
    $img_type = $get_img[1];
    $img_name = rand(1000, 9999) . "." . $img_type;
    $tmp_name = $_FILES['category_image']['tmp_name'];
    move_uploaded_file($tmp_name, "img/$img_name");

    $sql = 'INSERT INTO category (category_name ,  img) VALUES ("' . $category_name . '","' . $img_name . '")';
    $result = $conn->query($sql);
    if ($result) {
        echo "<div class='alert alert-success mt-3 w-50 mx-auto' role='alert'>Category Added Successfully</div>";
    } else {
        echo "<div class='alert alert-danger mt-3 w-50 mx-auto' role='alert'>Category Not Added</div>";
    }
}

?>

<div class="add_product_inner w-50 mt-5">
    <h3 class=" py-3">Add Category</h3>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" class="form-control" name="category_name">
            <div id="emailHelp" class="form-text"></div>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Category Image</label>
            <input type="file" class="form-control" name="category_image" id="exampleInputPassword1">
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-3" name="add_product">Submit</button>
    </form>
</div>



<?php require 'admin_footer.php'; ?>