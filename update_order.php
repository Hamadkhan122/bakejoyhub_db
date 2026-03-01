<?php
include 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "❌ Invalid request!";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ Order not found!";
    exit;
}

$order = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $product = $_POST['product'];
    $price = $_POST['price'];
    $customer = $_POST['customer'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("UPDATE orders SET product=?, price=?, customer=?, address=?, contact=? WHERE id=?");
    $stmt->bind_param("sisssi", $product, $price, $customer, $address, $contact, $id);

    if ($stmt->execute()) {
        echo "<p class='center'>✅ Order updated successfully!</p>";
        echo "<p class='center'><a href='view_orders.php'>Back to Orders</a></p>";
        exit;
    } else {
        echo "<p class='center'>❌ Update failed.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Order</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2 class="center">Update Order</h2>

  <form method="POST" style="max-width:400px;margin:auto;background:#ffe6cc;padding:20px;border-radius:10px;">
    <label>Product:</label><br>
    <select name="product" id="product" required onchange="updatePrice()">
      <?php
        $products = [
          'Chocolate Cake' => 1200,
          'Vanilla Cake' => 1000,
          'Red Velvet Cake' => 1400,
          'Black Forest Cake' => 1300,
          'Pineapple Cake' => 950,
          'Butterscotch Cake' => 1150,
          'Coffee Cake' => 1250,
          'Fruit Cake' => 1100,
          'Strawberry Cake' => 1050,
          'Oreo Cake' => 1350,
          'Nutella Cake' => 1450,
          'Mango Cake' => 990
        ];

        foreach ($products as $name => $cost) {
          $selected = ($order['product'] == $name) ? "selected" : "";
          echo "<option value='$name' data-price='$cost' $selected>$name</option>";
        }
      ?>
    </select><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" id="price" value="<?php echo $order['price']; ?>" readonly><br><br>

    <label>Customer:</label><br>
    <input type="text" name="customer" value="<?php echo htmlspecialchars($order['customer']); ?>" required><br><br>

    <label>Address:</label><br>
    <textarea name="address" rows="3" required><?php echo htmlspecialchars($order['address']); ?></textarea><br><br>

    <label>Contact:</label><br>
    <input type="text" name="contact" value="<?php echo htmlspecialchars($order['contact']); ?>" required><br><br>

    <button type="submit" name="update">Update Order</button>
  </form>

  <script>
    function updatePrice() {
      const select = document.getElementById('product');
      const selected = select.options[select.selectedIndex];
      const price = selected.getAttribute('data-price');
      document.getElementById('price').value = price;
    }
  </script>
</body>
</html>
