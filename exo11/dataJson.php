<?php
// Connexion
$conn = new mysqli('localhost', 'root', '', 'db_persons', 3306);

// Requête
$sql = "SELECT * FROM person";
$result = $conn->query($sql);

$persons = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $persons[] = $row;
    }
}

// On dit au navigateur qu'on renvoie du JSON
header('Content-Type: application/json');
// On affiche le tableau transformé en JSON
echo json_encode($persons);

$conn->close();
?>