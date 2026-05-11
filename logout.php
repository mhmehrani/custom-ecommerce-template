<?php
if (!isset($_COOKIE['is_login'])) {
    header('location: log_in.php');
}
require_once 'config.php';

if (isset($_COOKIE['is_login'])) {
    unset($_COOKIE['is_login']);
    unset($_COOKIE['is_admin']);
    setcookie('is_login', '', -1);
    setcookie('is_admin', '', -1);
    setcookie('customer', '', -1);

    
    header('location: log_in.php');
}


?>