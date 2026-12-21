<?php
session_start();
include("config/database.php");

$message = "";

if(isset($_POST['send'])){

    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $user_message = mysqli_real_escape_string($conn, trim($_POST['message']));

    if(empty($full_name) || empty($email) || empty($subject) || empty($user_message)){

        $message = "<div class='alert alert-danger'>Please fill in all fields.</div>";

    }else{

        mysqli_query($conn,"
            INSERT INTO contact_messages(full_name,email,subject,message)
            VALUES('$full_name','$email','$subject','$user_message')
        ");

        $message = "<div class='alert alert-success'>
        Thank you! Your message has been sent successfully.
        </div>";

    }

}

include("includes/header.php");
include("includes/navbar.php");
?>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow">

<div class="card-header bg-dark text-white">
<h3 class="text-center">Contact Us</h3>
</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">
<label>Full Name</label>
<input type="text" name="full_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Subject</label>
<input type="text" name="subject" class="form-control" required>
</div>

<div class="mb-3">
<label>Message</label>
<textarea name="message" class="form-control" rows="5" required></textarea>
</div>

<button type="submit" name="send" class="btn btn-success w-100">
Send Message
</button>

</form>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>