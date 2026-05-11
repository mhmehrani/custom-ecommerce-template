<?php require 'admin_nav.php'; ?>
<div class="row py-3">
    <div class="col-12">
        <h3 class=" py-3">Categories</h3>
        <a href="add_category.php" class="btn btn-primary">Add Category</a>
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

<?php require_once 'admin_footer.php'; ?>