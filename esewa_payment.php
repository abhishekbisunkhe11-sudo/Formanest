<?php
session_start();
include("config/database.php");

if(!isset($_POST['amount'])){
    die("Invalid request");
}

$total = $_POST['amount'];

/* SAVE ORDER */
mysqli_query($conn,"INSERT INTO orders(total_amount,status) VALUES('$total','Pending')");

$pid = "DUMMY-" . time();
?>

<!DOCTYPE html>
<html>
<head>
    <title>eSewa Dummy Payment</title>
</head>
<body style="text-align:center; font-family:Arial; padding-top:50px;">

<h2>Redirecting to eSewa Sandbox...</h2>
<p>Use test account to login</p>

<form id="esewaForm" action="https://uat.esewa.com.np/epay/main" method="POST">

    <input type="hidden" name="tAmt" value="<?php echo $total; ?>">
    <input type="hidden" name="amt" value="<?php echo $total; ?>">
    <input type="hidden" name="txAmt" value="0">
    <input type="hidden" name="psc" value="0">
    <input type="hidden" name="pdc" value="0">

    <input type="hidden" name="scd" value="EPAYTEST">
    <input type="hidden" name="pid" value="<?php echo $pid; ?>">

    <input type="hidden" name="su" value="http://localhost/FormaNest/success.php">
    <input type="hidden" name="fu" value="http://localhost/FormaNest/fail.php">

</form>

<script>
document.getElementById("esewaForm").submit();
</script>

</body>
</html>