<?php
session_start();
include 'config.php';

if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $user_type = $_POST['userType'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' AND user_type='$user_type'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['user_type'] = $user_type;
        
        if ($user_type == 'tenant') {
            header("Location: tenant.php");
        } elseif ($user_type == 'admin') {
            header("Location: admin.php");
        } elseif ($user_type == 'staff') {
            header("Location: staff.php");
        }
        exit();
    } else {
        echo "Login failed! <a href='../index.html'>Try again</a>";
    }
}
?>