<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | PetHome</title>
    <style>
        body { 
            margin: 0; font-family: 'Segoe UI', sans-serif; height: 100vh;
            background: #0f171a; /* Clean dark background */
            display: flex; justify-content: center; align-items: center;
        }
        .login-card { 
            background: rgba(255, 255, 255, 0.05); 
            backdrop-filter: blur(15px);
            padding: 50px; border-radius: 30px;
            text-align: center; border: 1px solid rgba(255, 255, 255, 0.1);
            width: 380px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        h1 { color: #ffffff; font-size: 2rem; margin-bottom: 10px; }
        .paw-icon { font-size: 1.5rem; display: block; margin-bottom: 15px; }
        .tagline { color: #a1a1aa; font-size: 1.1rem; margin-bottom: 30px; line-height: 1.4; font-style: italic; }
        
        input { 
            width: 100%; padding: 15px; margin-bottom: 20px;
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px; color: white; box-sizing: border-box; transition: 0.3s;
        }
        input:focus { background: rgba(255, 255, 255, 0.08); outline: none; border-color: #8b5cf6; }
        
        button { 
            width: 100%; padding: 15px; background: #8b5cf6;
            border: none; border-radius: 12px; color: white;
            font-weight: 700; cursor: pointer; transition: 0.4s;
        }
        button:hover { background: #7c3aed; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Welcome to PetHome</h1>
        <span class="paw-icon">🐾</span>
        <p class="tagline">Join our community and help every wagging tail find a forever home.</p>
        
        <form action="login_process.php" method="POST" autocomplete="off">
            <input type="text" name="username" placeholder="Username" autocomplete="off" required>
            <input type="password" name="password" placeholder="Password" autocomplete="new-password" required>
            <button type="submit">Login to Dashboard</button>
        </form>
    </div>
</body>
</html>