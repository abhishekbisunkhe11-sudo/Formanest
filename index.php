<?php
session_start();
include("config/database.php");
include("includes/header.php");
include("includes/navbar.php");
?>

<!-- HERO -->
<section class="hero">
    <div class="overlay"></div>

    <div class="container hero-content">
        <h1>Premium Furniture <br> for Modern Living</h1>

        <p>Discover elegant furniture designed for comfort and style.</p>

        <a href="shop.php" class="btn btn-main">Shop Now</a>
    </div>
</section>

<!-- CATEGORIES -->
<section class="container py-5">
    <h2 class="text-center mb-5">Shop by Category</h2>

    <div class="row">

        <div class="col-lg-3 col-md-6 mb-4">
            <a href="shop.php?category=Living Room">
                <div class="category-card">
                    <img src="assets/images/categories/living-room.jpg">
                    <h4>Living Room</h4>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <a href="shop.php?category=Bedroom">
                <div class="category-card">
                    <img src="assets/images/categories/bedroom.jpg">
                    <h4>Bedroom</h4>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <a href="shop.php?category=Dining">
                <div class="category-card">
                    <img src="assets/images/categories/dining.jpg">
                    <h4>Dining</h4>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <a href="shop.php?category=Office">
                <div class="category-card">
                    <img src="assets/images/categories/office.jpg">
                    <h4>Office</h4>
                </div>
            </a>
        </div>

    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="container py-5">

    <h2 class="text-center mb-5">Featured Products</h2>

    <div class="row">

        <?php
        $sql = "SELECT * FROM products LIMIT 4";
        $result = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_assoc($result)){
        ?>

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card h-100 shadow">

                <img src="assets/images/products/<?php echo $row['image']; ?>"
                     class="card-img-top"
                     style="height:250px; object-fit:cover;">

                <div class="card-body">

                    <h5><?php echo $row['product_name']; ?></h5>

                    <p class="text-muted"><?php echo $row['description']; ?></p>

                    <h4>Rs. <?php echo $row['price']; ?></h4>

                    <a href="add_to_cart.php?id=<?php echo $row['id']; ?>"
                       class="btn btn-dark w-100">
                        Add to Cart
                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</section>

<?php include("includes/footer.php"); ?>