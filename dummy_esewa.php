<?php
session_start();

if (!isset($_POST['amount'])) {
    die("Invalid Request");
}

$amount = $_POST['amount'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dummy eSewa Payment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card mx-auto" style="max-width:500px;">

<div class="card-header bg-success text-white text-center">
<h3>eSewa Sandbox</h3>
</div>

<div class="card-body">

<h4>Total Amount</h4>

<h2 class="text-success">
Rs. <?php echo number_format($amount,2); ?>
</h2>

<hr>

<form action="success.php" method="POST">

<input type="hidden" name="amount" value="<?php echo $amount; ?>">

<button class="btn btn-success w-100 mb-2">
Pay Successfully
</button>

</form>

<form action="fail.php" method="POST">

<button class="btn btn-danger w-100">
Fail Payment
</button>

</form>

</div>

</div>

</div>

</body>
</html>