 <?php 
include 'db_connect.php'; 
session_start(); 

// Security check: Only admins allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - PetHome</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #121212; color: white; }
        .nav-header { padding: 20px 40px; background: #1e1e1e; border-bottom: 2px solid #ff9f43; display: flex; justify-content: space-between; align-items: center; }
        .back-btn { color: #ff9f43; text-decoration: none; font-weight: bold; border: 1px solid #ff9f43; padding: 8px 15px; border-radius: 5px; transition: 0.3s; }
        .back-btn:hover { background: #ff9f43; color: #121212; }
        .content { padding: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #1e1e1e; }
        th, td { padding: 15px; border: 1px solid #333; text-align: left; }
        th { background: #ff9f43; color: #121212; }
        tr:hover { background: #252525; }
    </style>
</head>
<body>
    <div class="nav-header">
        <h2 style="margin: 0;">User Management</h2>
        <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <div class="content">
        <h3>Registered Users</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
            </tr>
            <?php 
            $res = mysqli_query($conn, "SELECT id, username, role FROM users");
            while($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['username']}</td>
                        <td>" . ucfirst($row['role']) . "</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>