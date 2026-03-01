<?php
$name = $_GET['name'];
$product = $_GET['product'];
$qty = $_GET['qty'];
$total = $_GET['total'];
?>

<h2>🎉 Order Placed Successfully!</h2>
<p><strong>Name:</strong> <?php echo $name; ?></p>
<p><strong>Product:</strong> <?php echo $product; ?></p>
<p><strong>Quantity:</strong> <?php echo $qty; ?></p>
<p><strong>Total Price:</strong> Rs. <?php echo $total; ?></p>
<a href="index.html">Back to Home</a>
