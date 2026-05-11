<?php
require 'admin_nav.php';

$category_id = $_GET['id'];

$sql = "DELETE FROM category WHERE id = '$category_id'";
$result = $conn->query($sql);

if ($conn->query($sql) === TRUE) {
    header("location: index.php");
}else {
    echo "Any error in your deleting!";
}

?>



<?php require 'admin_footer.php'; ?>