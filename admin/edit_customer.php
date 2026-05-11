<?php
require 'admin_nav.php';
$customer_id = $_GET['id'];
if (isset($_POST['add_customer'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "UPDATE customers SET name = '$name', email = '$email', number = '$phone', address = '$address' WHERE id = $customer_id";
    $result = $conn->query($sql);

    if ($result) {
        header("location: index.php");
    }

}
?>

<div class="add_user_form w-50">
    <h3 class="py-3">Edit User</h3>
    <?php
    $sql = "SELECT * FROM customers WHERE id = $customer_id";
    $result1 = $conn->query($sql);
    if ($result1->num_rows > 0) {
        while ($row = $result1->fetch_assoc()) {
            ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label ">Name</label>
                    <input type="text" class="form-control" aria-describedby="emailHelp" name="name" value="<?php echo $row['name']  ?>">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" value="<?php echo $row['email']  ?>">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Phone</label>
                    <input type="text" class="form-control" name="phone" value="<?php echo $row['number']  ?>">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Address</label>
                    <input type="text" class="form-control" name="address" value="<?php echo $row['address']  ?>">
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary w-100 mt-3" name="add_customer">Submit</button>
                </div>
            </form>
            <?php
        }
    } ?>
</div>


<? require 'admin_footer.php'; ?>