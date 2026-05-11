<?php

require 'admin_nav.php';

if (isset($_POST['submit'])) {
    $blog_name = $_POST['post_name'];
    $blog_img = $_FILES['post_img']['name'];
    $tempname = $_FILES["post_img"]["tmp_name"];
    $folder = "img/" . $blog_img;
    move_uploaded_file($tempname, $folder);
    
    $blog_date = $_POST['post_date'];
    
    $sql = "INSERT INTO insta_post (name, img, date) VALUES ('$blog_name', '$blog_img', '$blog_date')";
    $result = mysqli_query($conn , $sql);

    if ($result) {
        echo "<script>alert('Post added successfully');</script>";
    } else {
        echo "<script>alert('Error adding post');</script>";
    }

    

}
?>

<section class="add_blog">
    <div class="container">
        <div class="row">
            <div class="col-6 text-center my-5">
                <h5 class=" fourth-line position-relative text-uppercase mb-4 fs-4">add post</h5>
            </div>
            <div class="col-7">
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-12 my-3">
                            <label for="blog_name" class="form-label">Post Name</label>
                            <input type="text" class="form-control" id="post_name" name="post_name">
                        </div>
                        <div class="col-12 my-3">
                            <label for="blog_img" class="form-label">Post Image</label>
                            <input type="file" class="form-control" id="post_img" name="post_img">
                        </div>
                        <div class="col-12 my-3">
                            <label for="blog_date" class="form-label">Post Date</label>
                            <input type="date" class="form-control" id="post_date" name="post_date" min="<?php echo date('Y-m-d'); ?>">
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
<?php
require 'admin_footer.php';
?>