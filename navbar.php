<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

    <a class="navbar-brand fw-bold" href="index.php">
        🛋️ FormaNest
    </a>

    <button class="navbar-toggler" type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">

        <span class="navbar-toggler-icon"></span>

    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

        <ul class="navbar-nav me-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="shop.php">Shop</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="about.php">About</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="contact.php">Contact</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="cart.php">
                    Cart
                    <?php
                    if(isset($_SESSION['cart'])){
                        echo "(" . count($_SESSION['cart']) . ")";
                    }else{
                        echo "(0)";
                    }
                    ?>
                </a>
            </li>

        </ul>

        <ul class="navbar-nav">

        <?php if(isset($_SESSION['user_id'])){ ?>

            <li class="nav-item">
                <span class="navbar-text me-3">
                    👋 Welcome,
                    <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                </span>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="logout.php">Logout</a>
            </li>

        <?php }else{ ?>

            <li class="nav-item">
                <a class="nav-link" href="login.php">Login</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="register.php">Register</a>
            </li>

        <?php } ?>

        </ul>

    </div>

</div>

</nav>