<?php
session_start();
$total = 0; 
?>

<!DOCTYPE html>
<html>
<style>
    table, th, td {
        border: 1px solid black;
    }
</style>
<body>

    <h1>Your Cart</h1>

    <br>

    <!-- check if cart is empty -->
    <?php if (empty($_SESSION['cart'])): ?>
        <p>Your cart is empty.</p>
    
    <!-- if cart is not empty -->
    <?php else: ?>
        <!-- display items in cart in a table -->
        <table>
            <tr>
                <th>Item Name</th> 
                <th>Price</th>
            </tr>
            <!-- loop through items in cart and add the price to the total -->
            <?php foreach ($_SESSION['cart'] as $item): 
                $total += $item['price']; 
            ?>
                <!-- display item name and price -->
                <tr>
                    <td><?php echo $item['name']; ?></td>
                    <td>$<?php echo $item['price']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        
        <!-- display total price -->
        <h3>Total: $<?php echo $total; ?></h3>
    <?php endif; ?>

    <br>

    <a href="products.php">Continue Shopping</a>

</body>
</html>