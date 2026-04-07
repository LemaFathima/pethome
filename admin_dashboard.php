<?php 
session_start();
include 'db_connect.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | PetHome</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; display: flex; }
        /* Orange Theme Sidebar */
        .sidebar { width: 260px; background: #e67e22; color: white; height: 100vh; padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar h2 { text-align: center; font-size: 1.5rem; margin-bottom: 30px; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 15px; border-bottom: 1px solid #d35400; transition: 0.3s; }
        .sidebar a:hover { background: #d35400; padding-left: 25px; }
        
        .main-content { flex: 1; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; border-bottom: 2px solid #e67e22; padding-bottom: 10px; }
        
        /* Orange Theme Cards */
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.08); text-align: center; border-top: 5px solid #e67e22; transition: 0.3s; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
        .card i { font-size: 3rem; color: #e67e22; margin-bottom: 15px; }
        .card a { text-decoration: none; color: #333; font-weight: bold; font-size: 1.2rem; display: block; }
        .logout { color: #d35400; font-weight: bold; text-decoration: none; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2><i class="fas fa-paw"></i> PetHome Admin</h2>
        <a href="manage_pets.php"><i class="fas fa-dog"></i> Manage Pets</a>
        <a href="view_adoptions.php"><i class="fas fa-file-contract"></i> View Adoptions</a>
        <a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a>
        <a href="reports.php"><i class="fas fa-chart-bar"></i> System Reports</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Dashboard</h1>
            <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        
        <div class="dashboard-grid">
            <div class="card"><i class="fas fa-dog"></i><a href="manage_pets.php">Manage Pets</a></div>
            <div class="card"><i class="fas fa-file-contract"></i><a href="view_adoptions.php">View Adoptions</a></div>
            <div class="card"><i class="fas fa-users"></i><a href="manage_users.php">Manage Users</a></div>
            <div class="card"><i class="fas fa-chart-bar"></i><a href="reports.php">System Reports</a></div>
        </div>
    </div>
</body>
</html>