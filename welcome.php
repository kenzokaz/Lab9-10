<?php
$title = "Welcome";
include('includes/header.php');

//Optional protection
if (!isset($_SESSION['user_email'])) {
    header("Location: loginform.php");
    exit();
}
?>

<div class="container text-center">
    <h2 class="text-danger">
        Welcome <?php echo $_SESSION['username']; ?>!
    </h2>
</div>

<?php include('includes/footer.php'); ?>