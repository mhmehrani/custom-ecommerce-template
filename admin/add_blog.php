<?php

require 'admin_nav.php';

if (isset($_POST['submit'])) {
    $blog_name = $_POST['blog_name'];
    $blog_desc = $_POST['blog_desc'];


    $blog_img = $_FILES['blog_img']['name'];
    $tempname = $_FILES["blog_img"]["tmp_name"];
    $folder = "img/" . $blog_img;
    move_uploaded_file($tempname, $folder);
    
    $blog_date = $_POST['blog_date'];
    
    $sql = "INSERT INTO blogs (name, description, img, date) VALUES ('$blog_name', '$blog_desc', '$blog_img', '$blog_date')";
    $result = mysqli_query($conn , $sql);

    if ($result) {
        echo "<script>alert('Blog added successfully');</script>";
        header("Location: index.php");
    } else {
        echo "<script>alert('Error adding blog');</script>";
    }

    

}
?>

<section class="add_blog">
    <div class="container">
        <div class="row">
            <div class="col-6 text-center my-5">
                <h5 class=" fourth-line position-relative text-uppercase mb-4 fs-4">add blog</h5>
            </div>
            <div class="col-7">
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-12 my-3">
                            <label for="blog_name" class="form-label">Blog Name</label>
                            <input type="text" class="form-control" id="blog_name" name="blog_name">
                        </div>
                        <div class="col-12 my-3">
                            <label for="blog_desc" class="form-label">Blog Description</label>
                            <textarea class="form-control" id="blog_desc" name="blog_desc" rows="3"></textarea>
                        </div>
                        <div class="col-12 my-3">
                            <label for="blog_img" class="form-label">Blog Image</label>
                            <input type="file" class="form-control" id="blog_img" name="blog_img">
                        </div>
                        <div class="col-12 my-3">
                            <label for="blog_date" class="form-label">Blog Date</label>
                            <input type="date" class="form-control" id="blog_date" name="blog_date" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-12 my-3 mb-5">
                            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>