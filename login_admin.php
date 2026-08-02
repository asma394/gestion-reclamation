<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link rel="stylesheet" href="style_login.css">
</head>

<body>

<div class="login-container">

    <h2>Admin Login</h2>

    <form action="login_admin_process.php" method="POST">

        <div class="input-box">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter admin email" required>
        </div>

        <div class="input-box">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

    <a href="index.html" class="back">⬅ Back to Home</a>

</div>

</body>
</html>