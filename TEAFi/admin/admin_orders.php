<?php
session_start();
require '../con_databse.php';

// Query to get all orders
$sql = "SELECT id, name, item, quantity, price, status, last_updated 
        FROM orders 
        ORDER BY id DESC";
$result = mysqli_query($conn, $sql) or die("Query failed: " . mysqli_error($conn));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
   
</head>
<body>
<h2>Customer Orders</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Items</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Status</th>
        <th>Change Status</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)): 
        // Initialize variables
        $item_display = 'N/A';
        $total_quantity = $row['quantity'] ?? 0;
        $total_price = $row['price'] ?? 0;
        
        // Try to decode the JSON items
        if (!empty($row['item'])) {
            $items = json_decode($row['item'], true);
            
            if (json_last_error() === JSON_ERROR_NONE && is_array($items)) {
                $item_list = [];
                $calculated_total = 0;
                $calculated_quantity = 0;
                
                foreach ($items as $item) {
                    if (isset($item['name'])) {
                        $item_name = htmlspecialchars($item['name']);
                        $item_qty = $item['quantity'] ?? 0;
                        $item_price = $item['price'] ?? 0;
                        
                        $item_list[] = "$item_name (Qty: $item_qty, Price: $".number_format($item_price, 2).")";
                        $calculated_total += $item_price * $item_qty;
                        $calculated_quantity += $item_qty;
                    }
                }
                
                if (!empty($item_list)) {
                    $item_display = implode('<br>', $item_list);
                    // Use calculated values if available
                    $total_quantity = $calculated_quantity;
                    $total_price = $calculated_total;
                }
            }
        }
    ?>
    <tr>
        <td><?= $row['id'] ?? 'N/A' ?></td>
        <td><?= htmlspecialchars($row['name'] ?? 'N/A') ?></td>
        <td class="items-cell"><?= $item_display ?></td>
        <td><?= $total_quantity ?></td>
        <td>$<?= number_format($total_price, 2) ?></td>
        <td><?= htmlspecialchars($row['status'] ?? 'Pending') ?></td>
        <td>
            <form method="POST" action="update_order_status.php">
                <input type="hidden" name="order_id" value="<?= $row['id'] ?? '' ?>">
                <select name="status">
                    <option value="Pending" <?= ($row['status'] ?? '') == 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Ready to Deliver" <?= ($row['status'] ?? '') == 'Ready to Deliver' ? 'selected' : '' ?>>Ready to Deliver</option>
                    <option value="Out for Delivery" <?= ($row['status'] ?? '') == 'Out for Delivery' ? 'selected' : '' ?>>Out for Delivery</option>
                    <option value="Delivered" <?= ($row['status'] ?? '') == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                </select>
                <input type="submit" value="Update">
            </form>
        </td>
        <td>
            <a href="delete_orders.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this order?')">🗑️ Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<footer>
    <a href="dashboard.php" class="back-link">Back to Dashboard</a>
</footer>
</body>
</html>