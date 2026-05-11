<?php 
require 'admin_nav.php';

if (isset($_POST['add_customer'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $sql = 'INSERT INTO customers (name , email , number, address) VALUES ("' . $name . '","' . $email . '","' . $phone . '","' . $address . '")';
    $result = $conn->query($sql);
    if ($result) {
        echo "<div class='alert alert-success mt-3 mx-auto w-50' role='alert'>User Added Successfully</div>";
    } else {
        echo "<div class='alert alert-danger' role='alert'>User Not Added</div>";
    }
}
?>

<div class="add_user_form w-50">
    <h3 class="py-3">Add User</h3>
    <form action="" method="POST">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label ">Name</label>
            <input type="text" class="form-control" aria-describedby="emailHelp" name="name">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Email</label>
            <input type="email" class="form-control" name="email">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Phone</label>
            <input type="text" class="form-control" name="phone">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Address</label>
            <input type="text" class="form-control" name="address">
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary w-100 mt-3" name="add_customer">Submit</button>
        </div>
    </form>
</div>


<? require 'admin_footer.php'; ?>