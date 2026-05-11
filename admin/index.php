<?php
require 'admin_nav.php';
?>

  <h3 class=" py-3">Dashboard</h3>
  <div class="row py-3">
    <div class="col-8">
      <h4 class="">Products</h4>
      <table class="table">
            <thead class="">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Category</th>
                    <th scope="col">Description</th>
                    <th scope="col">Images</th>
                    <th scope="col">Opretion</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = 'SELECT * FROM products LEFT JOIN category ON products.category = category.id';
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <th><?php echo $row['p_id']; ?></th>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['price']; ?></td>
                            <td><?php echo $row['category_name']; ?></td>
                            <td><?php echo substr($row['description'], 0, 20) . "..."; ?></td>
                            <td><?php echo $row['images']; ?></td>
                            <td>
                              <a href="edit_product.php?id=<?php echo $row['p_id']; ?>" class="btn btn-primary">Edit</a>
                              <a href="delete_product.php?id=<?php echo $row['p_id']; ?>" class="btn btn-danger">Delete</a>
                            </td>
                            <?php ?>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="7" class="text-center">No Data Found</td>
                        </th>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
  </div>
  <div class="row py-3">
    <div class="col-8">
      <h4 class="">Customers</h4>
      <table class="table">
            <thead class="">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Address</th>
                    <th scope="col">Opretion</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = 'SELECT * FROM customers';
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <th><?php echo $row['id']; ?></th>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['number']; ?></td>
                            <td><?php echo $row['address']; ?></td>
                            <td>
                                <a href="edit_customer.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Edit</a>
                                <a href="delete_customer.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                            </td>
                            <?php ?>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="7" class="text-center">No Data Found</td>
                        </th>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
  </div>
  <div class="row py-3">
    <div class="col-6">
      <h4 class="">Categories</h4>
      <table class="table">
            <thead class="">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Image</th>
                    <th scope="col">Opretion</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = 'SELECT * FROM category';
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <th><?php echo $row['id']; ?></th>
                            <td><?php echo $row['category_name']; ?></td>
                            <td><img src="img/<?php echo $row['img']; ?>" alt="" width="100px"></td>
                            <td>
                                <a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Edit</a>
                                <a href="delete_category.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                            </td>
                            <?php ?>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="7" class="text-center">No Data Found</td>
                        </th>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
  </div>
  <div class="row py-3">
    <div class="col-8">
      <h4 class="">Blogs</h4>
      <table class="table">
            <thead class="">
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Description</th>
                    <th scope="col">Image</th>
                    <th scope="col">Date</th>
                    <th scope="col">Opration</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = 'SELECT * FROM blogs';
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo substr($row['description'],0,30); ?></td>
                            <td><img src="img/<?php echo $row['img']; ?>" alt="" width="100px"></td>
                            <td><?php echo $row['date']; ?></td>
                            <td>
                                <a href="edit_blog.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Edit</a>
                                <a href="delete_blog.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                            </td>
                            <?php ?>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="7" class="text-center">No Data Found</td>
                        </th>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
  </div>
  <div class="row py-3">
    <div class="col-8">
      <h4 class="">Instagram Post</h4>
      <table class="table">
            <thead class="">
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Image</th>
                    <th scope="col">Date</th>
                    <th scope="col">Opration</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = 'SELECT * FROM insta_post';
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><?php echo $row['name']; ?></td>
                            <td><img src="img/<?php echo $row['img']; ?>" alt="" width="100px"></td>
                            <td><?php echo $row['date']; ?></td>
                            <td>
                                <a href="edit_blog.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Edit</a>
                                <a href="delete_blog.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                            </td>
                            <?php ?>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="7" class="text-center">No Data Found</td>
                        </th>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
  </div>
  <div class="row py-3">
    <div class="col-6">
      <h4 class="">Orders</h4>
      <div class="card text-center">
        <div class="card-header">
          Order!
        </div>
        <div class="card-body">
          <h5 class="card-title">One order from a Category</h5>
          <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
          <a href="../shop.php" class="btn btn-primary">Product</a>
        </div>
        <div class="card-footer text-body-secondary">
          2 days ago
        </div>
      </div>
    </div>
  </div>




<?php require 'admin_footer.php'; ?>