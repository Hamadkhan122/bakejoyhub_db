<?php
include 'db.php';

$product = $_GET['product'] ?? '';
$price = $_GET['price'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product = $_POST['product'];
    $price = $_POST['price'];
    $customer = $_POST['customer'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("INSERT INTO orders (product, price, customer, address, contact) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisss", $product, $price, $customer, $address, $contact);

    if ($stmt->execute()) {
        echo "<h2 class='center'>✅ Order Placed Successfully!</h2>";
        echo "<p class='center'>Product: <strong>$product</strong></p>";
        echo "<p class='center'>Total: Rs. <strong>$price</strong></p>";
        echo "<p class='center'><a href='index.html'>Back to Home</a></p>";
        exit;
    } else {
        echo "<p class='center'>❌ Failed to place order.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Place Order - Bake Joy Hub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2 class="center">Order for: <?php echo htmlspecialchars($product); ?> (Rs. <?php echo $price; ?>)</h2>

  <form method="POST" action="" style="max-width:400px;margin:auto;background:#ffe6cc;padding:20px;border-radius:10px;">
    <input type="hidden" name="product" value="<?php echo htmlspecialchars($product); ?>">
    <input type="hidden" name="price" value="<?php echo htmlspecialchars($price); ?>">

    <label>Customer Name:</label><br>
    <input type="text" name="customer" required><br><br>

    <label>Address:</label><br>
    <textarea name="address" rows="3" required></textarea><br><br>

    <label>Contact Number:</label><br>
    <input type="text" name="contact" required><br><br>

    <button type="submit">Place Order</button>
  </form>
</body>
</html>
