<?php require 'admin_nav.php'; ?>
<div class="row py-3">
    <div class="col-12">
        <h3 class=" py-3">Orders</h3>
        <!-- <table class="table">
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
                $sql = 'SELECT * FROM order LEFT JOIN product ON order.product_id = product.id LEFT JOIN category ON product.category_id = category.id';
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <tr>
                            <th><?php echo $row['id']; ?></th>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['price']; ?></td>
                            <td><?php echo $row['category_name']; ?></td>
                            <td><?php echo substr($row['description'], 0, 20) . "..."; ?></td>
                            <td><?php echo $row['images']; ?></td>
                            <td><a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a></td>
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
        </table> -->
    </div>
</div>

<?php require_once 'admin_footer.php'; ?>