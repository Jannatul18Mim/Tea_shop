<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include '../con_databse.php';

$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="dashboard">
    <h2>All Users</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td>
                    <a href="delete_users.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')">🗑️ Delete</a>
            
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
<footer>
    <a href="dashboard.php" class="back-link" >Back to Dashboard</a>
</footer>
</body>
</html>
