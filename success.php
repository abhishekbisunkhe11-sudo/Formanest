<?php
session_start();
include("config/database.php");

$order_id = 0;

if (isset($_POST['amount'])) {

    $amount = $_POST['amount'];

    // Logged in user
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

    // Save Order
    mysqli_query($conn, "
        INSERT INTO orders (user_id, total_amount, status)
        VALUES ('$user_id', '$amount', 'Paid')
    ");

    $order_id = mysqli_insert_id($conn);

    // Save Order Items
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {

        foreach ($_SESSION['cart'] as $product_id => $qty) {

            $product = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id'");
            $row = mysqli_fetch_assoc($product);

            if ($row) {

                $price = $row['price'];

                mysqli_query($conn, "
                    INSERT INTO order_items(order_id, product_id, quantity, price)
                    VALUES('$order_id','$product_id','$qty','$price')
                ");

                // Reduce Stock
                mysqli_query($conn, "
                    UPDATE products
                    SET stock = stock - $qty
                    WHERE id='$product_id'
                ");
            }
        }
    }

    // Clear Cart
    unset($_SESSION['cart']);
}

include("includes/header.php");
include("includes/navbar.php");
?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header bg-success text-white text-center">

                    <h2>Payment Successful</h2>

                </div>

                <div class="card-body text-center">

                    <h4 class="text-success">
                        Thank you for your purchase!
                    </h4>

                    <hr>

                    <h5>Order ID</h5>

                    <h3 class="text-primary">
                        #<?php echo $order_id; ?>
                    </h3>

                    <p>

                        Your payment has been received successfully.

                    </p>

                    <a href="shop.php" class="btn btn-primary">

                        Continue Shopping

                    </a>

                    <a href="index.php" class="btn btn-success">

                        Home

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("includes/footer.php"); ?>