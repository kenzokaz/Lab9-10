<?php
session_start();
include('db/connection.php');

//to Prevent re-login
if (isset($_SESSION['user_email'])) {
    header("Location: labsolutions.php");
    exit();
}

$email = htmlspecialchars($_POST['email']);
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {

    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user['password'])) {

        $_SESSION['user_email'] = $user['email'];
        $_SESSION['username'] = $user['username'];

        header("Location: labsolutions.php");
        exit();

    } else {
        $_SESSION['error'] = "Incorrect password";
        header("Location: loginform.php");
        exit();
    }

} else {
    $_SESSION['error'] = "User not found";
    header("Location: loginform.php");
    exit();
}