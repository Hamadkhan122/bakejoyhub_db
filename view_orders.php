<?php
include 'db.php';

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Orders - Bake Joy Hub</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table {
      border-collapse: collapse;
      width: 95%;
      margin: auto;
      background-color: #fff8f0;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px 12px;
      text-align: center;
    }
    th {
      background-color: #cc6600;
      color: white;
    }
    td {
      font-size: 15px;
    }
    .btn {
      padding: 5px 10px;
      border: none;
      background-color: #cc6600;
      color: white;
      border-radius: 5px;
      text-decoration: none;
    }
    .btn:hover {
      background-color: #994d00;
    }
    .center {
      text-align: center;
      margin: 20px;
    }
  </style>
</head>
<body>
  <h2 class="center">📦 Order List</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Product</th>
      <th>Price (Rs)</th>
      <th>Customer</th>
      <th>Address</th>
      <th>Contact</th>
      <th>Actions</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['product']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td><?php echo $row['customer']; ?></td>
        <td><?php echo $row['address']; ?></td>
        <td><?php echo $row['contact']; ?></td>
        <td>
          <a href="update_order.php?id=<?php echo $row['id']; ?>" class="btn">✏️ Edit</a>
          <a href="delete_order.php?id=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>

  <div class="center">
    <a href="index.html" class="admin-btn">← Back to Homepage</a>
  </div>
</body>
</html>
