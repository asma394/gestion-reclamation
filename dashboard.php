<?php
session_start();

// حماية الصفحة
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: login_admin.php");
    exit();
}

// إعدادات قاعدة البيانات
$host = "localhost";
$user = "root";       // عدلي حسب جهازك
$pass = "";           // عدلي حسب جهازك
$db   = "gestion-reclamation";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// جلب كل الشكاوى
$sql = "SELECT r.id_rec, c.nom AS client, r.sujet, r.description, r.date_rec, r.statut 
        FROM reclamations r
        JOIN clients c ON r.id_client = c.id_client
        ORDER BY r.date_rec DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="style_dashboard.css">
</head>
<body>

<div class="container">

    <h1>Dashboard Admin</h1>
    <p>Bienvenue, <?php echo $_SESSION['admin_email']; ?></p>
    <a href="index.html" class="logout-btn">Logout</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Sujet</th>
                <th>Description</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                            <td>".$row['id_rec']."</td>
                            <td>".$row['client']."</td>
                            <td>".$row['sujet']."</td>
                            <td>".$row['description']."</td>
                            <td>".$row['date_rec']."</td>
                            <td>".$row['statut']."</td>
                            <td>
                                <a href='change_status.php?id=".$row['id_rec']."' class='btn status'>Changer Statut</a>
                                <a href='delete_reclamation.php?id=".$row['id_rec']."' class='btn delete' onclick=\"return confirm('Êtes-vous sûr de supprimer cette réclamation ?')\">Supprimer</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>Aucune réclamation trouvée.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</div>

</body>
</html>

<?php
$conn->close();
?>