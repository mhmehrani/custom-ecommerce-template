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


//login
if (isset($_POST['login'])) {
  $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
  if ($email) {
    $email = $conn->escape_string($email);
  } else {
    echo "<div class='alert alert-danger w-50 mx-auto' role='alert'>Invalid email address</div>";
  }
  $password = $conn->escape_string($_POST['password']);
  if (!empty($email) && !empty($password)) {
    $sql = "SELECT email , password , role FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      $role = $row['role'];
      if ($role == "admin") {
        if ($password == $row['password']) {
          setcookie("is_login", $email, 0);
          setcookie("is_admin", $role, 0);

          header("Location: index.php");
        } else {
          echo "<div class='alert alert-danger' role='alert'>Wrong Password</div>";
        }
      }else{
        echo "<script>alert('You are not admin')</script>";
        header("Location: ../index.php");
      }
    }
  }

}
