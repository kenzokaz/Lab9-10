<?php
$title = "Sign Up";
include('includes/header.php');
?>

<div class="container">
    <h2 class="mb-4">Sign Up</h2>

    <form action="signup.php" method="POST">

       
        <div class="row mb-3">
            <div class="col-md-6">
                <label>First Name</label>
                <input type="text" name="firstname" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Last Name</label>
                <input type="text" name="lastname" class="form-control" required>
            </div>
        </div>

      
        <div class="row mb-3">
            <div class="col-md-6">
                <label>User Name</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>

        
        <div class="row mb-3">
            <div class="col-md-6">
                <label>Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
            </div>
        </div>

      
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control">
        </div>

       
        <div class="row mb-3">
            <div class="col-md-4">
                <label>City</label>
                <input type="text" name="city" class="form-control">
            </div>

            <div class="col-md-4">
                <label>Province</label>
                <select name="province" class="form-select">
                    <option selected>Choose...</option>
                    <option>ON</option>
                    <option>QC</option>
                    <option>BC</option>
                    <option>AB</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>Postal Code</label>
                <input type="text" name="postal" class="form-control">
            </div>
        </div>

       
        <button type="submit" class="btn btn-purple">Submit</button>

    </form>
</div>

<script src="/Lab9/js/passwordcheck.js"></script>

<?php include('includes/footer.php'); ?>