 <?php 
include 'db_connect.php'; 
session_start(); 

// Security: Ensure only admins can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Adoption Records - PetHome</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #121212; color: white; }
        .nav-header { padding: 20px 40px; background: #1e1e1e; border-bottom: 2px solid #ff9f43; display: flex; justify-content: space-between; align-items: center; }
        .back-btn { color: #ff9f43; text-decoration: none; font-weight: bold; border: 1px solid #ff9f43; padding: 8px 15px; border-radius: 5px; transition: 0.3s; }
        .back-btn:hover { background: #ff9f43; color: #121212; }
        .content { padding: 40px; }
        table { width: 100%; border-collapse: collapse; background: #1e1e1e; }
        th, td { padding: 15px; border: 1px solid #333; text-align: left; }
        th { background: #ff9f43; color: #121212; }
    </style>
</head>
<body>
    <div class="nav-header">
        <h2 style="margin: 0;">Adoption Records</h2>
        <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <div class="content">
        <table>
            <tr>
                <th>Adoption ID</th>
                <th>Pet ID</th>
                <th>Adopter Name</th>
                <th>Contact</th>
                <th>Date</th>
            </tr>
            <?php 
            $res = mysqli_query($conn, "SELECT * FROM Adoptions");
            
            if ($res) {
                while($row = mysqli_fetch_assoc($res)) {
                    // Using correct column names from your database schema
                    $id = $row['adoption_id'] ?? 'N/A';
                    $pet_id = $row['pet_id'] ?? 'N/A';
                    $name = $row['adopter_name'] ?? 'Unknown';
                    $contact = $row['adopter_contact'] ?? 'N/A';
                    $date = $row['adoption_date'] ?? 'N/A';

                    echo "<tr>
                            <td>{$id}</td>
                            <td>{$pet_id}</td>
                            <td>{$name}</td>
                            <td>{$contact}</td>
                            <td>{$date}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No records found or error in query.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>