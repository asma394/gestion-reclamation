<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "gestion-reclamation";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$email = $conn->real_escape_string($email);
$password = $conn->real_escape_string($password);

$sql = "SELECT * FROM clients WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();

    $_SESSION['client_logged_in'] = true;
    $_SESSION['client_id'] = $row['id_client'];
    $_SESSION['client_nom'] = $row['nom'];

    header("Location: reclamation.php");
    exit();
} else {
    echo "<script>
            alert('Email ou mot de passe incorrect !');
            window.location.href='login_client.php';
          </script>";
}

$conn->close();
?>