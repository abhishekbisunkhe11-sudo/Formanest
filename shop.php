<?php
session_start();
include("config/database.php");
include("includes/header.php");
include("includes/navbar.php");
?>

<!-- TITLE -->
<section class="container py-4 text-center">
    <h2>Our Furniture Shop</h2>
    <p class="text-muted">Find premium furniture for your home</p>
</section>

<!-- FILTER -->
<section class="container text-center mb-4">

    <a href="shop.php" class="btn btn-outline-dark m-1">All</a>
    <a href="shop.php?category=Living Room" class="btn btn-outline-dark m-1">Living Room</a>
    <a href="shop.php?category=Bedroom" class="btn btn-outline-dark m-1">Bedroom</a>
    <a href="shop.php?category=Dining" class="btn btn-outline-dark m-1">Dining</a>
    <a href="shop.php?category=Office" class="btn btn-outline-dark m-1">Office</a>

</section>

<!-- PRODUCTS -->
<section class="container pb-5">

    <div class="row">

        <?php

        $category = isset($_GET['category']) ? $_GET['category'] : '';

        if($category != ''){
            $sql = "SELECT p.* FROM products p
                    JOIN categories c ON p.category_id = c.id
                    WHERE c.category_name = '$category'";
        } else {
            $sql = "SELECT * FROM products";
        }

        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0){

            while($row = mysqli_fetch_assoc($result)){
        ?>

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card h-100 shadow">

                <img src="assets/images/products/<?php echo $row['image']; ?>"
                     class="card-img-top"
                     style="height:250px; object-fit:cover;">

                <div class="card-body">

                    <h5><?php echo $row['product_name']; ?></h5>

                    <p class="text-muted">
                        <?php echo $row['description']; ?>
                    </p>

                    <h4>Rs. <?php echo $row['price']; ?></h4>

                    <a href="add_to_cart.php?id=<?php echo $row['id']; ?>"
                       class="btn btn-dark w-100">
                        Add to Cart
                    </a>

                </div>

            </div>

        </div>

        <?php
            }
        } else {
            echo "<h4 class='text-center text-danger'>No Products Found</h4>";
        }
        ?>

    </div>

</section>

<?php include("includes/footer.php"); ?>