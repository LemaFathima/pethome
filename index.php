 <?php 
include 'db_connect.php'; 
// Note: session_start() is only here to keep the "Admin" login working for you later
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Adopt a Friend - PetHome</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #121212; color: #fff; margin: 0; }
        
        /* Indigo Header */
        .header { background: #6366f1; padding: 40px; text-align: center; border-bottom: 5px solid #4f46e5; position: relative; }
        .header h1 { margin: 0; font-size: 2.5rem; letter-spacing: 1px; }
        .header p { opacity: 0.9; font-size: 1.1rem; }
        
        /* Admin Link (Hidden in plain sight) */
        .nav-links { position: absolute; top: 20px; right: 20px; display: flex; gap: 10px; }
        .nav-item { color: white; text-decoration: none; font-weight: bold; font-size: 0.85rem; background: rgba(0,0,0,0.2); padding: 8px 15px; border-radius: 5px; transition: 0.3s; }
        .nav-item:hover { background: rgba(0,0,0,0.4); }
        
        .container { padding: 40px; max-width: 1200px; margin: auto; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        
        /* Card Styling */
        .card { background: #1e1e1e; padding: 30px; border-radius: 20px; text-align: center; border: 1px solid #333; transition: 0.4s; position: relative; overflow: hidden; }
        .card:hover { border-color: #6366f1; transform: translateY(-8px); box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2); }
        
        .card-image { font-size: 4.5rem; margin-bottom: 15px; display: block; }
        .card-title { font-size: 1.6rem; margin-bottom: 8px; color: #a78bfa; }
        .card-info { color: #888; margin-bottom: 4px; font-size: 0.95rem; }
        
        /* Adoption Button */
        .adopt-btn { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; text-decoration: none; border-radius: 10px; font-weight: bold; margin-top: 20px; transition: 0.3s; border: none; cursor: pointer; }
        .adopt-btn:hover { background: linear-gradient(135deg, #4f46e5, #3730a3); box-shadow: 0 5px 15px rgba(79, 70, 229, 0.4); }

        .alert { padding: 15px; background: #059669; color: white; border-radius: 8px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="nav-links">
            <a href="login.php" class="nav-item">🔒 Admin Login</a>
        </div>
        <h1>Welcome to PetHome 🐾</h1>
        <p>Find your new best friend today</p>
    </div>

    <div class="container">
        <?php if(isset($_GET['success'])): ?>
            <div class="alert">🎉 Congratulations! Adoption request submitted successfully.</div>
        <?php endif; ?>

        <h2 style="margin-bottom: 30px; border-left: 5px solid #6366f1; padding-left: 15px;">Available for Adoption</h2>
        
        <div class="grid">
            <?php
            $sql = "SELECT * FROM pet WHERE status='Available'";
            $result = mysqli_query($conn, $sql);
            
            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $emoji = (strpos(strtolower($row['breed']), 'cat') !== false) ? '🐱' : '🐶';
                    
                    echo '
                    <div class="card">
                        <span class="card-image">'.$emoji.'</span>
                        <div class="card-title"><strong>'.$row['name'].'</strong></div>
                        <div class="card-info"><b>Breed:</b> '.$row['breed'].'</div>
                        <div class="card-info"><b>Age:</b> '.$row['age'].' Year(s) old</div>
                        <a href="adopt.php?id='.$row['id'].'" class="adopt-btn">Adopt '.$row['name'].'</a>
                    </div>';
                }
            } else {
                echo "
                <div style='grid-column: 1/-1; text-align: center; padding: 50px; background: #1e1e1e; border-radius: 15px;'>
                    <p style='color: #888; font-size: 1.2rem;'>All our pets have found homes! Check back later.</p>
                </div>";
            }
            ?>
        </div>
    </div>
</body>
</html>