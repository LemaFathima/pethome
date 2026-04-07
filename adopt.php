 <?php
session_start();
require_once 'db_connect.php'; 

$pet_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 1. Verify pet availability
$stmt = $conn->prepare("SELECT name, status FROM pet WHERE id = ?");
$stmt->bind_param("i", $pet_id);
$stmt->execute();
$pet = $stmt->get_result()->fetch_assoc();

if (!$pet || $pet['status'] !== 'Available') {
    die("<div style='text-align:center; margin-top:100px; font-family: sans-serif; background-color: #121212; color: #fff; height: 100vh; padding-top: 50px;'>
            <h1 style='color: #ef4444;'>Oops!</h1>
            <p>This pet is no longer available for adoption.</p>
            <a href='index.php' style='color: #6366f1; text-decoration: none; font-weight: bold;'>← Back to Home</a>
         </div>");
}

// 2. Handle adoption form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn->begin_transaction();
    try {
        // Insert into 'adoptions' table (This data fuels your VIEW and JOIN)
        $stmt = $conn->prepare("INSERT INTO adoptions (pet_id, adopter_name, adopter_contact) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $pet_id, $_POST['adopter_name'], $_POST['adopter_contact']);
        $stmt->execute();

        // Update pet status - THIS FIRES YOUR UPDATE TRIGGER!
        $upd = $conn->prepare("UPDATE pet SET status='Adopted' WHERE id=?");
        $upd->bind_param("i", $pet_id);
        $upd->execute();

        $conn->commit();
        echo "<div style='text-align:center; display: flex; flex-direction: column; justify-content: center; align-items: center; font-family: sans-serif; background-color: #121212; color: #fff; height: 100vh;'>
                <h1 style='color: #6366f1; font-size: 3rem;'>🎉 Success!</h1>
                <p style='font-size: 1.2rem;'>Thank you for giving " . htmlspecialchars($pet['name']) . " a new home.</p>
                <a href='index.php' style='margin-top:20px; color: #a78bfa; text-decoration: none; font-weight: bold; border: 1px solid #a78bfa; padding: 10px 20px; border-radius: 8px;'>← Return to Gallery</a>
              </div>";
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "<div style='color: white; background: #121212; height: 100vh; padding: 50px;'>Error processing adoption: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Adopt <?php echo htmlspecialchars($pet['name']); ?> - PetHome</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Poppins', sans-serif; background-color: #121212; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .adopt-card { background: #1e1e1e; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); width: 400px; border: 1px solid #333; }
        h1 { color: #a78bfa; font-size: 1.8rem; text-align: center; margin-bottom: 10px; }
        p { color: #94a3b8; text-align: center; margin-bottom: 25px; }
        label { display: block; margin-bottom: 8px; font-size: 0.9rem; color: #cbd5e1; }
        input { width: 100%; padding: 14px; margin-bottom: 20px; background: #2d2d2d; border: 2px solid #444; border-radius: 12px; box-sizing: border-box; color: #fff; transition: 0.3s; }
        input:focus { border-color: #6366f1; outline: none; background: #333; }
        button { width: 100%; padding: 16px; background: linear-gradient(135deg, #6366f1, #4f46e5); border: none; border-radius: 12px; color: white; font-weight: bold; cursor: pointer; transition: 0.3s; font-size: 1rem; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4); }
        .back-btn { display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 0.9rem; }
        .back-btn:hover { color: #94a3b8; }
    </style>
</head>
<body>
    <div class="adopt-card">
        <h1>Adopt <?php echo htmlspecialchars($pet['name']); ?> 🐾</h1>
        <p>Enter your details to finalize the adoption.</p>
        <form method="post">
            <label>Your Full Name</label>
            <input type="text" name="adopter_name" placeholder="e.g. John Doe" required>
            <label>Contact Number</label>
            <input type="text" name="adopter_contact" placeholder="e.g. 0912345678" required>
            <button type="submit">Complete Adoption</button>
        </form>
        <a href="index.php" class="back-btn">← Cancel and return</a>
    </div>
</body>
</html>