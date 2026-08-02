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

$sql = "SELECT * FROM admins WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = $email;

    
    header("Location: dashboard.php");
    exit();
} else {

    echo "<script>
            alert('Email ou mot de passe incorrect !');
            window.location.href='login_admin.php';
          </script>";
}

$conn->close();
?>