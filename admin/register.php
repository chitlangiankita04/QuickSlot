<?php include "../dp.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QuickSlot | Admin Register</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f4f7ed; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        
        .admin-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            width: 380px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-top: 8px solid #a5b37c;
        }
        
        .logo-text { font-size: 24px; font-weight: 600; color: #5b6344; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; }
        .admin-btn { width: 100%; padding: 12px; background: #5b6344; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .admin-btn:hover { background: #3d422e; }
    </style>
</head>
<body>
    <div class="admin-card">
        <div class="logo-text">QuickSlot Admin</div>
        <form action="" method="POST">
            <input type="text" name="username" placeholder="Admin Username" required>
            <input type="email" name="email" placeholder="Admin Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="reg_admin" class="admin-btn">Create Admin Account</button>
        </form>
    </div>
</body>
</html>