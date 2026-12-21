<?php
session_start();
include("config/database.php");
include("includes/header.php");
include("includes/navbar.php");
?>

<div class="container py-5">

    <h2 class="text-center mb-4">Checkout</h2>

    <?php

    if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
        echo "<h4 class='text-center text-danger'>Your cart is empty</h4>";
        include("includes/footer.php");
        exit;
    }

    $total = 0;

    ?>

    <table class="table table-bordered text-center">

        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>

        <?php

        foreach($_SESSION['cart'] as $id => $qty){

            $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
            $row = mysqli_fetch_assoc($result);

            $subtotal = $row['price'] * $qty;
            $total += $subtotal;

        ?>

        <tr>

            <td><?php echo $row['product_name']; ?></td>

            <td>Rs. <?php echo $row['price']; ?></td>

            <td><?php echo $qty; ?></td>

            <td>Rs. <?php echo $subtotal; ?></td>

        </tr>

        <?php } ?>

        <tr>
            <td colspan="3"><b>Total Amount</b></td>
            <td><b>Rs. <?php echo $total; ?></b></td>
        </tr>

    </table>

    <!-- CHECKOUT BUTTON -->
    <div class="text-center mt-4">

        <form action="dummy_esewa.php" method="POST">

            <input type="hidden" name="amount" value="<?php echo $total; ?>">

            <button type="submit" class="btn btn-success btn-lg">
                Pay with eSewa
            <button class="btn btn-success btn-lg w-100">
    Pay with eSewa Secure Payment
</button>

        </form>

        <br>

        <a href="cart.php" class="btn btn-dark">
            Back to Cart
        </a>

    </div>

</div>

<?php include("includes/footer.php"); ?>