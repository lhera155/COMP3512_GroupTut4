<?php

session_start();

// if cart doesn't exist creates the cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// list of products as an associative array, key = name, value = price
$products = [
    "Apple" => 1,
    "Banana" => 2,
    "Orange" => 3
];

// add item to cart 
if (isset($_GET['item'])) {
    $itemName = $_GET['item'];
    
    // check if item exists
    if (array_key_exists($itemName, $products)) {
        $_SESSION['cart'][] = [
            "name" => $itemName,
            "price" => $products[$itemName]
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<body>

    <h1>Products</h1>

    <br>

        <!-- display list of products -->
        <?php foreach ($products as $name => $price): ?>
            <p>
                <!-- display item name and price -->
                <?php echo $name; ?> - $<?php echo $price; ?> 
                <a href="products.php?item=<?php echo $name; ?>">Add to Cart</a>
            </p>
        <?php endforeach; ?>

    <br>

    <!-- link to cart.php file -->
    <a href="cart.php">View Cart</a>

</body>
</html>