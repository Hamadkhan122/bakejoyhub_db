<?php
include 'db.php';

$orders = [];
$submitted = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['customer'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("SELECT * FROM orders WHERE customer = ? AND contact = ?");
    $stmt->bind_param("ss", $name, $contact);
    $stmt->execute();
    $orders = $stmt->get_result();
    $submitted = true;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Orders - Bake Joy Hub</title>
  <link rel="stylesheet" href="style.css">
  <style>
    form {
      max-width: 400px;
      margin: 30px auto;
      background-color: #ffe6cc;
      padding: 20px;
      border-radius: 10px;
    }
    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
    }
    table {
      width: 95%;
      margin: 30px auto;
      border-collapse: collapse;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #cc6600;
      color: white;
    }
    .btn {
      background: #cc6600;
      color: white;
      padding: 5px 10px;
      text-decoration: none;
      border-radius: 5px;
    }
    .btn:hover {
      background-color: #994d00;
    }
    .center {
      text-align: center;
      margin-top: 20px;
    }
  </style>
</head>
<body>

<h2 class="center">📋 Check Your Orders</h2>

<form method="POST">
  <label>Enter Your Name:</label><br>
  <input type="text" name="customer" required>
  <label>Enter Your Contact Number:</label><br>
  <input type="text" name="contact" required>
  <button type="submit">Search Orders</button>
</form>

<?php if ($submitted): ?>
  <h3 class="center">📦 Your Orders</h3>
  <?php if ($orders->num_rows > 0): ?>
    <table>
      <tr>
        <th>ID</th>
        <th>Product</th>
        <th>Price</th>
        <th>Address</th>
        <th>Actions</th>
      </tr>
      <?php while ($row = $orders->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['product']; ?></td>
          <td>Rs. <?php echo $row['price']; ?></td>
          <td><?php echo $row['address']; ?></td>
          <td>
            <a class="btn" href="update_order.php?id=<?php echo $row['id']; ?>">✏️ Edit</a>
            <a class="btn" href="delete_order.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Cancel this order?')">🗑️ Cancel</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p class="center">❌ No orders found for your name/contact.</p>
  <?php endif; ?>
<?php endif; ?>

<div class="center">
  <a href="index.html" class="btn">← Back to Home</a>
</div>

</body>
</html>
