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

$sujet = $_POST['sujet'];
$description = $_POST['description'];

$id_client = $_SESSION['client_id'];

$sujet = $conn->real_escape_string($sujet);
$description = $conn->real_escape_string($description);

$date_rec = date("Y-m-d");

$sql = "INSERT INTO reclamations (id_client, sujet, description, date_rec, statut)
        VALUES ('$id_client', '$sujet', '$description', '$date_rec', 'En attente')";

if($conn->query($sql) === TRUE){
    echo "<script>
            alert('Votre réclamation a été envoyée avec succès !');
            window.location.href='reclamation.php';
          </script>";
} else {
    echo "Erreur: " . $conn->error;
}

$conn->close();
?>