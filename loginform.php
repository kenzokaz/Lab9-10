<?php
$title = "Login";
include('includes/header.php');
?>

<div class="container">
    <h2>Login</h2>

    <!-- to show Already logged in message -->
    <?php if (isset($_SESSION['user_email'])): ?>
        <div class="alert alert-warning">
            You are already logged in as <strong><?php echo $_SESSION['username']; ?></strong>.  
            Please logout before logging in again.
        </div>


    <?php else: ?>

        <!-- to show Error message -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php 
                    echo $_SESSION['error']; 
                    unset($_SESSION['error']); 
                ?>
            </div>
        <?php endif; ?>

        <!-- Login form -->
        <form action="login.php" method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>

    <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>