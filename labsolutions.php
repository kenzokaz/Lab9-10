<?php
$title = "Lab Solutions";
include('includes/header.php');

if (!isset($_SESSION['user_email'])) {

    header("Location: loginform.php");
    exit();
    
}
?>

<div class="container text-center">
    <h1>Lab Solutions</h1>

    <h3 class="text-success">
        Welcome <?php echo $_SESSION['username']; ?>
    </h3>

    <p>You are successfully logged in</p>
</div>

<?php include('includes/footer.php'); ?>