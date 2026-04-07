<?php 
include 'db_connect.php'; 
session_start(); 

// 1. Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Logic to Add a Pet (Processes on this same page)
if (isset($_POST['add_pet_btn'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $age = intval($_POST['age']);
    $status = 'Available'; 

    $sql = "INSERT INTO pet (name, breed, age, status) VALUES ('$name', '$breed', '$age', '$status')";

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_pets.php?msg=added");
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pet Management - PetHome</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #121212; color: white; }
        .nav-header { padding: 20px 40px; background: #1e1e1e; border-bottom: 2px solid #ff9f43; display: flex; justify-content: space-between; align-items: center; }
        
        /* FIX: This now points to your MAIN dashboard, not the reports page */
        .back-btn { color: #ff9f43; text-decoration: none; font-weight: bold; border: 1px solid #ff9f43; padding: 8px 15px; border-radius: 5px; transition: 0.3s; }
        .back-btn:hover { background: #ff9f43; color: #121212; }

        .content { padding: 40px; }
        .add-form { background: #1e1e1e; padding: 20px; border-radius: 10px; margin-bottom: 30px; display: flex; gap: 10px; align-items: center; border: 1px solid #333; }
        input { padding: 12px; background: #2d2d2d; border: 1px solid #444; color: white; border-radius: 5px; flex: 1; }
        .btn { background: #ff9f43; color: #121212; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #1e1e1e; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #333; text-align: left; }
        th { background: #ff9f43; color: #121212; text-transform: uppercase; font-size: 0.85rem; }
        
        .edit-link { color: #60a5fa; text-decoration: none; font-weight: bold; margin-right: 15px; }
        .delete-link { color: #ef4444; text-decoration: none; font-weight: bold; }
        .alert { color: #4ade80; background: rgba(74, 222, 128, 0.1); padding: 10px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #4ade80; display: inline-block; }
    </style>
</head>
<body>
    <div class="nav-header">
        <h2 style="margin: 0;">Pet Management 🐾</h2>
        <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <div class="content">
        <?php if(isset($_GET['msg'])) echo "<p class='alert'>✅ Action completed successfully!</p>"; ?>
        
        <h3 style="color: #ff9f43;">Add New Pet</h3>
        <form method="POST" action="" class="add-form"> 
            <input type="text" name="name" placeholder="Pet Name" required>
            <input type="text" name="breed" placeholder="Breed" required>
            <input type="number" name="age" placeholder="Age" required>
            <button type="submit" name="add_pet_btn" class="btn">Add Pet</button>
        </form>

        <h3 style="color: #ff9f43;">Existing Pets</h3>
        <table>
            <thead>
                <tr><th>ID</th><th>Name</th><th>Breed</th><th>Age</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php 
                $res = mysqli_query($conn, "SELECT * FROM pet ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td><b>{$row['name']}</b></td>
                            <td>{$row['breed']}</td>
                            <td>{$row['age']}</td>
                            <td>{$row['status']}</td>
                            <td>
                                <a href='edit_pet.php?id={$row['id']}' class='edit-link'>Edit</a>
                                <a href='delete_pet.php?id={$row['id']}' class='delete-link' onclick='return confirm(\"Are you sure you want to delete this pet?\")'>Delete</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>