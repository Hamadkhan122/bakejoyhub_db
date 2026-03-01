<?php
include 'db.php';
$result = $conn->query("SELECT * FROM orders ORDER BY order_time DESC");
?>

<h1>All Orders</h1>
<table border="1">
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Phone</th>
  <th>Address</th>
  <th>Product</th>
  <th>Quantity</th>
  <th>Time</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo $row['customer_name']; ?></td>
  <td><?php echo $row['phone']; ?></td>
  <td><?php echo $row['address']; ?></td>
  <td><?php echo $row['product_name']; ?></td>
  <td><?php echo $row['quantity']; ?></td>
  <td><?php echo $row['order_time']; ?></td>
</tr>
<?php } ?>
</table>
