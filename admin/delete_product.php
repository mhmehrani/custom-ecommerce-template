<?php
require 'admin_nav.php';

$product_id = $_GET['id'];

$sql = "DELETE FROM products WHERE p_id = '$product_id'";
$result = $conn->query($sql);

if ($conn->query($sql) === TRUE) {
    header("location: index.php");
}else {
    echo "Any error in your deleting!";
}

?>



<?php require 'admin_footer.php'; ?>