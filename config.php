<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "hussain";

// Create connection
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}



if (isset($_POST['register'])) {
  $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
  $customer_name = "customer". rand(1000,9999);
  if ($email) {
    $email = $conn->escape_string($email);
  } else {
    echo "<div class='alert alert-danger' role='alert'>Invalid email address</div>";
  }
  $password = $conn->escape_string($_POST['password']);
  if (!empty($email) && !empty($password)) {
    $sql = "SELECT id FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      echo "Email already exists";
    } else {
      $hash_password = password_hash($password, PASSWORD_DEFAULT);
      $sql = "INSERT INTO users (name, email, password , role) VALUES ('".$customer_name." ','" . $email . "', '" . $hash_password . "', 'customer')";
      if ($conn->query($sql) === TRUE) {
        setcookie("is_login", $email, 0);
        setcookie("customer", $customer_name, 0);
        header("Location: index.php"); 
      }
    }
  } else {
    echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'><strong>Holy guacamole!</strong> You should check in on some of those fields below.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
  }
}
//login
if (isset($_POST['login'])) {
  $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
  if ($email) {
    $email = $conn->escape_string($email);
  } else {
    echo "Invalid email address";
  }
  $password = $conn->escape_string($_POST['password']);
  if (!empty($email) && !empty($password)) {
    $sql = "SELECT id , name , email , password , role FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      $customer_name = $row["name"];
      if ($password == $row['password']) {
        setcookie("is_login", $email, 0);
        setcookie("is_admin", $row['role'], 0);
        setcookie("customer", $customer_name, 0);
        header("Location: index.php");
      } else {
        echo "<div class='alert alert-danger w-50 mx-auto' role='alert'>Wrong Password</div>";
      }
    }
  }
}
