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


$nom       = $_POST['nom'];
$email     = $_POST['email'];
$telephone = $_POST['telephone'];
$password  = $_POST['password'];

$nom       = $conn->real_escape_string($nom);
$email     = $conn->real_escape_string($email);
$telephone = $conn->real_escape_string($telephone);
$password  = $conn->real_escape_string($password);

$check = "SELECT * FROM clients WHERE email='$email'";
$result = $conn->query($check);

if($result->num_rows > 0){
    echo "<script>
            alert('Email déjà utilisé !');
            window.location.href='inscription_client.php';
          </script>";
    exit();
}

$sql = "INSERT INTO clients (nom, email, telephone, password) 
        VALUES ('$nom', '$email', '$telephone', '$password')";

if($conn->query($sql) === TRUE){
    echo "<script>
            alert('Compte créé avec succès !');
            window.location.href='login_client.php';
          </script>";
} else {
    echo "Erreur: " . $conn->error;
}

$conn->close();
?>