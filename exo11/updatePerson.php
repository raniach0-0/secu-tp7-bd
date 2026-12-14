<?php
// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'db_persons', 3306);
if ($conn->connect_error) { die("Erreur de connexion : " . $conn->connect_error); }

// Vérification des données
if (isset($_POST['id']) && isset($_POST['valNom']) && isset($_POST['valPrenom']) && isset($_POST['valPoints'])) {
    $id     = $_POST['id'];
    $nom    = $_POST['valNom'];
    $prenom = $_POST['valPrenom'];
    $points = (int)$_POST['valPoints'];

    // Préparation de la requête de mise à jour
    $stmt = $conn->prepare("UPDATE person SET nom=?, prenom=?, points=? WHERE id=?");
    $stmt->bind_param("ssii", $nom, $prenom, $points, $id);

    // Exécution
    $stmt->execute();
    $stmt->close();
}

$conn->close();

// Redirection
header('Location: index.php');
exit;