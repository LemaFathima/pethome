 <?php
include 'db_connect.php';
session_start();

// 1. Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// 2. Get the ID safely from the URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 3. Handle update form submission FIRST
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $age = intval($_POST['age']);
    $status = $_POST['status'];
    
    $update_sql = "UPDATE pet SET name='$name', breed='$breed', age='$age', status='$status' WHERE id=$id";
    mysqli_query($conn, $update_sql);
    
    // After updating, go back to the management list
    header("Location: manage_pets.php?msg=updated");
    exit();
}

// 4. Fetch current pet data ONLY if we have a valid ID
if ($id > 0) {
    $res = mysqli_query($conn, "SELECT * FROM pet WHERE id=$id");
    $pet = mysqli_fetch_assoc($res);
    
    // If the pet doesn't exist in the DB, stop the error here
    if (!$pet) {
        die("<div style='color:white; background:#121212; height:100vh; padding:50px;'>Pet not found in database. <a href='manage_pets.php' style='color:#ff9f43;'>Go back</a></div>");
    }
} else {
    header("Location: manage_pets.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Pet - PetHome</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #121212; color: white; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: #1e1e1e; padding: 40px; border-radius: 20px; width: 400px; border: 1px solid #ff9f43; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h3 { color: #ff9f43; text-align: center; margin-bottom: 20px; font-size: 1.5rem; }
        label { display: block; margin-top: 15px; font-size: 0.8rem; color: #888; }
        input, select { width: 100%; padding: 12px; margin: 8px 0; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        input:focus { border-color: #ff9f43; outline: none; }
        .btn { background: #ff9f43; color: #121212; border: none; padding: 14px; cursor: pointer; font-weight: bold; width: 100%; border-radius: 8px; margin-top: 20px; transition: 0.3s; font-size: 1rem; }
        .btn:hover { background: #e68a2e; transform: translateY(-2px); }
        .cancel-btn { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="form-container">
        <h3>Edit Pet: <?php echo htmlspecialchars($pet['name']); ?> 🐾</h3>
        
        <form method="POST">
            <label>Pet Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($pet['name']); ?>" required>
            
            <label>Breed</label>
            <input type="text" name="breed" value="<?php echo htmlspecialchars($pet['breed']); ?>" required>
            
            <label>Age (Years)</label>
            <input type="number" name="age" value="<?php echo htmlspecialchars($pet['age']); ?>" required>
            
            <label>Adoption Status</label>
            <select name="status">
                <option value="Available" <?php if($pet['status']=='Available') echo 'selected'; ?>>Available</option>
                <option value="Adopted" <?php if($pet['status']=='Adopted') echo 'selected'; ?>>Adopted</option>
                <option value="Pending" <?php if($pet['status']=='Pending') echo 'selected'; ?>>Pending</option>
            </select>
            
            <button type="submit" name="update" class="btn">Update Pet Details</button>
            <a href="manage_pets.php" class="cancel-btn">← Cancel and Go Back</a>
        </form>
    </div>
</body>
</html>