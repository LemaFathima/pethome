 <?php
include 'db_connect.php';
session_start();

// Security: Only Admin can add pets
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $breed = mysqli_real_escape_string($conn, $_POST['breed']);
    $age = intval($_POST['age']);
    $status = 'Available'; // Default status for new pets

    // THE ASSERTION: Database will check if age >= 0
    $sql = "INSERT INTO pet (name, breed, age, status) VALUES ('$name', '$breed', '$age', '$status')";

    if (mysqli_query($conn, $sql)) {
        // FIX: Redirect back to this SAME page with a success flag instead of reports.php
        header("Location: add_pet.php?success=1");
        exit();
    } else {
        $error_msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Pet - PetHome</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #121212; color: white; font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-card { background: #1e1e1e; padding: 40px; border-radius: 20px; border: 1px solid #6366f1; width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { color: #6366f1; text-align: center; margin-bottom: 20px; }
        label { display: block; margin: 10px 0 5px; color: #ccc; font-size: 0.9rem; }
        input { width: 100%; padding: 12px; background: #2d2d2d; border: 1px solid #444; border-radius: 8px; color: white; box-sizing: border-box; margin-bottom: 15px; }
        input:focus { border-color: #6366f1; outline: none; }
        .submit-btn { width: 100%; padding: 14px; background: #6366f1; border: none; border-radius: 8px; color: white; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .submit-btn:hover { background: #4f46e5; transform: translateY(-2px); }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none; font-size: 0.85rem; transition: 0.3s; }
        .back-link:hover { color: #6366f1; }
        
        /* New styles for the success/error messages */
        .alert-success { background: #059669; color: white; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-error { background: #ef4444; color: white; padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 20px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>Add New Pet 🐾</h2>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert-success">✅ Pet added successfully! You can add another.</div>
        <?php endif; ?>

        <?php if(isset($error_msg)): ?>
            <div class="alert-error">⚠️ <?php echo $error_msg; ?></div>
        <?php endif; ?>

        <form method="POST" action="add_pet.php">
            <label>Pet Name</label>
            <input type="text" name="name" placeholder="Enter name" required>
            
            <label>Breed</label>
            <input type="text" name="breed" placeholder="Enter breed" required>
            
            <label>Age (Years)</label>
            <input type="number" name="age" placeholder="Enter age" required>
            
            <button type="submit" class="submit-btn">Register Pet</button>
            
            <a href="reports.php" class="back-link">← Done adding? Back to Dashboard</a>
        </form>
    </div>
</body>
</html>