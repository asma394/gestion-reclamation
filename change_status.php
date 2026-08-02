<?php
session_start();

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: login_admin.php");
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

if(isset($_GET['id'])){
    $id_rec = $_GET['id'];

    $sql = "SELECT statut FROM reclamations WHERE id_rec='$id_rec'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        $current_statut = $row['statut'];

        if($current_statut == 'En attente') $new_statut = 'En cours';
        elseif($current_statut == 'En cours') $new_statut = 'Résolue';
        else $new_statut = 'En attente'; // العودة للحلقة

        // تحديث الحالة
        $update = "UPDATE reclamations SET statut='$new_statut' WHERE id_rec='$id_rec'";
        if($conn->query($update) === TRUE){
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Erreur: " . $conn->error;
        }
    } else {
        echo "Réclamation introuvable !";
    }
} else {
    echo "ID non fourni !";
}

$conn->close();
?>