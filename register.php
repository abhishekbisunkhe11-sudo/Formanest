<?php
session_start();
include("config/database.php");

$message = "";

if(isset($_POST['register'])){

    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($full_name) || empty($email) || empty($password)){
        $message = "<div class='alert alert-danger'>Please fill all required fields.</div>";
    }
    elseif($password != $confirm_password){
        $message = "<div class='alert alert-danger'>Passwords do not match.</div>";
    }
    else{

        $check = mysqli_query($conn,"SELECT id FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0){

            $message = "<div class='alert alert-danger'>Email already registered.</div>";

        }else{

            $hash = password_hash($password, PASSWORD_DEFAULT);

            mysqli_query($conn,"
                INSERT INTO users(full_name,email,password,phone,address)
                VALUES(
                    '$full_name',
                    '$email',
                    '$hash',
                    '$phone',
                    '$address'
                )
            ");

            $message = "<div class='alert alert-success'>
            Registration Successful.
            <br><br>
            <a href='login.php' class='btn btn-success'>Login Now</a>
            </div>";

        }

    }

}

include("includes/header.php");
include("includes/navbar.php");
?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow">

<div class="card-header bg-dark text-white">

<h3 class="text-center">Create Account</h3>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label>Full Name *</label>

<input
type="text"
name="full_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email *</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control">

</div>

<div class="mb-3">

<label>Address</label>

<textarea
name="address"
class="form-control"
rows="3"></textarea>

</div>

<div class="mb-3">

<label>Password *</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Confirm Password *</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<button
type="submit"
name="register"
class="btn btn-success w-100">

Register

</button>

</form>

<br>

<div class="text-center">

Already have an account?

<a href="login.php">

Login

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>