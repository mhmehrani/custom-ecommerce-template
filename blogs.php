<?php 

require 'header.php';

$sql = "SELECT * FROM blogs";
$result = $conn->query($sql);
if (mysqli_num_rows($result) > 0) {
    
?>

<div class="blog-section sec-margin">
    <div class="container-main">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h5 class=" fourth-line position-relative text-uppercase mb-4 fs-4">our blogs</h5>
            </div>
            <?php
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
                        <img src="admin/img/<?php echo $row['img']; ?>" alt="img" class="img-fluid" >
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
            <?php } ?>
        </div>
    </div>
</div>

<?php
}
require 'footer.php'; ?>