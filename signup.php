<?php
include('db/connection.php');

$firstname = htmlspecialchars($_POST['firstname']);
$lastname  = htmlspecialchars($_POST['lastname']);
$username  = htmlspecialchars($_POST['username']);
$email     = htmlspecialchars($_POST['email']);
$password  = $_POST['password'];
$address   = htmlspecialchars($_POST['address']);
$city      = htmlspecialchars($_POST['city']);
$province  = htmlspecialchars($_POST['province']);
$postal    = htmlspecialchars($_POST['postal']);

// HASH PASSWORD
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

//INSERT QUERY
$sql = "INSERT INTO users 
(firstname, lastname, username, email, password, address, city, province, postal)
VALUES 
('$firstname', '$lastname', '$username', '$email', '$hashedPassword', '$address', '$city', '$province', '$postal')";

if (mysqli_query($conn, $sql)) {
    header("Location: welcome.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}