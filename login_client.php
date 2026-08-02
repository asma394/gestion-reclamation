<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Client Login</title>
<link rel="stylesheet" href="style_login.css">
</head>

<body>

<div class="login-container">

    <h2>Client Login</h2>

    <form action="login_client_process.php" method="POST">

        <div class="input-box">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-box">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

    <a href="inscription_client.php" class="back">⬅ create an account</a>

</div>

</body>
</html>