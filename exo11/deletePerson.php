<?php
// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'db_persons', 3306);
if ($conn->connect_error) { die("Erreur de connexion : " . $conn->connect_error); }

// Vérification de l'ID
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Préparation de la requête de suppression
    $stmt = $conn->prepare("DELETE FROM person WHERE id = ?");
    $stmt->bind_param("i", $id);

    // Exécution
    $stmt->execute();
    $stmt->close();
}

$conn->close();

// Redirection
header('Location: index.php');
exit;