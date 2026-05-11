<?php
require 'admin_nav.php';

$customer_id = $_GET['id'];

$sql = "DELETE FROM customers WHERE id = '$customer_id'";
$result = $conn->query($sql);

if ($conn->query($sql) === TRUE) {
    header("location: index.php");
}else {
    echo "Any error in your deleting!";
}

?>



<?php require 'admin_footer.php'; ?>