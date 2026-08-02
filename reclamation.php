<?php
session_start();

if(!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true){
    header("Location: login_client.php");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "gestion-reclamation";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$client_id = $_SESSION['client_id'];
$client_nom = $_SESSION['client_nom'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Déposer une Réclamation</title>
<link rel="stylesheet" href="style_reclamation.css">
</head>
<body>

<div class="reclamation-container">
    <h2>Déposer une Réclamation</h2>
    <p>Bienvenue, <?php echo $client_nom; ?></p>

    <form action="reclamation_process.php" method="POST">

        <div class="input-box">
            <label>Sujet de la réclamation</label>
            <input type="text" name="sujet" placeholder="Entrez le sujet" required>
        </div>

        <div class="input-box">
            <label>Description</label>
            <textarea name="description" placeholder="Décrivez votre réclamation" required></textarea>
        </div>

        <button type="submit" class="submit-btn">Envoyer la réclamation</button>
    </form>

    <a href="logout_client.php" class="logout-btn">Logout</a>
</div>

</body>
</html>