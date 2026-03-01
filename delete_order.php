<?php
include 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "❌ Invalid order ID!";
    exit;
}

$stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<p class='center'>✅ Order deleted successfully!</p>";
} else {
    echo "<p class='center'>❌ Failed to delete order.</p>";
}

echo "<p class='center'><a href='view_orders.php'>Back to Orders</a></p>";
?>
