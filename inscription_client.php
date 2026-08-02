<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Créer un compte Client</title>
<link rel="stylesheet" href="style_login.css">
</head>
<body>

<div class="login-container">

    <h2>Créer un compte Client</h2>

    <form action="inscription_client_process.php" method="POST">

        <div class="input-box">
            <label>Nom</label>
            <input type="text" name="nom" placeholder="Entrez votre nom" required>
        </div>

        <div class="input-box">
            <label>Email</label>
            <input type="email" name="email" placeholder="Entrez votre email" required>
        </div>

        <div class="input-box">
            <label>Téléphone</label>
            <input type="text" name="telephone" placeholder="Entrez votre téléphone" required>
        </div>

        <div class="input-box">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="Créez un mot de passe" required>
        </div>

        <button type="submit" class="login-btn">Créer le compte</button>

    </form>

    <a href="login_client.php" class="back">⬅ Déjà un compte ? Connectez-vous</a>

</div>

</body>
</html>