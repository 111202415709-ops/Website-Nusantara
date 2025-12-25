<?php 
// login_register.php
include 'koneksi.php'; 
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === TRUE) {
    header("location: UTS_PBW-A112415709_MuhammadHikmalAbror.php");
    exit();
}


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* (CSS sama seperti sebelumnya) */
        body { font-family: 'Poppins', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        .tab-btn-group { display: flex; margin-bottom: 25px; border-bottom: 2px solid #eee; }
        .tab-btn { flex: 1; padding: 12px 0; border: none; background: none; cursor: pointer; font-size: 16px; font-weight: 600; color: #aaa; transition: 0.3s; }
        .tab-btn.active { color: #00796b; border-bottom: 3px solid #00796b; margin-bottom: -2px; }
        h2 { color: #00796b; margin-bottom: 20px; font-size: 24px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button[type="submit"] { background-color: #00796b; color: white; padding: 12px; border: none; border-radius: 8px; cursor: pointer; width: 100%; font-size: 16px; font-weight: 600; transition: background-color 0.3s; }
        button[type="submit"]:hover { background-color: #004d40; }
        .form-group { display: none; }
        .form-group.active { display: block; }
    </style>
</head>
<body>
    <div class="container">
        <div class="tab-btn-group">
            <button class="tab-btn active" data-tab="login">LOGIN</button>
            <button class="tab-btn" data-tab="register">REGISTER</button>
        </div>

        <div id="login" class="form-group active">
            <h2>LOGIN</h2>
            <form action="proses_login.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">LOGIN</button>
            </form>
        </div>

        <div id="register" class="form-group">
            <h2>REGISTER</h2>
            <form action="proses_register.php" method="POST">
                <input type="text" name="username" placeholder="Username Baru" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">REGISTER</button>
            </form>
        </div>
    </div>

    <script>
        const tabs = document.querySelectorAll('.tab-btn');
        const forms = document.querySelectorAll('.form-group');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.tab;
                
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                
                forms.forEach(form => {
                    form.classList.remove('active');
                    if (form.id === target) {
                        form.classList.add('active');
                    }
                });
            });
        });
    </script>
</body>
</html>