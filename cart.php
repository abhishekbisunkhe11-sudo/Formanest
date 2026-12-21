<?php
session_start();
include("config/database.php");
include("includes/header.php");
include("includes/navbar.php");
?>

<div class="container py-5">

    <h2 class="text-center mb-4">Your Shopping Cart</h2>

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
            <th>Action</th>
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

            <td>
                <a href="remove_cart.php?id=<?php echo $id; ?>"
                   class="btn btn-danger btn-sm">
                    Remove
                </a>
            </td>

        </tr>

        <?php } ?>

        <tr>
            <td colspan="3"><b>Total</b></td>
            <td colspan="2"><b>Rs. <?php echo $total; ?></b></td>
        </tr>

    </table>

    <!-- CHECKOUT BUTTON -->
    <div class="text-center mt-4">

        <a href="checkout.php" class="btn btn-success btn-lg">
            Proceed to Checkout
        </a>

        <a href="shop.php" class="btn btn-dark btn-lg">
            Continue Shopping
        </a>

    </div>

</div>

<?php include("includes/footer.php"); ?>