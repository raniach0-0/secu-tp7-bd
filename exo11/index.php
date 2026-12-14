<?php
// Début du bloc PHP

// 1. Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'db_persons', 3306);
if ($conn->connect_error) {
    die("La connexion a échoué : " . $conn->connect_error);
}

// 2. Récupération de toutes les personnes depuis la base
$sql = "SELECT * FROM person";
$result = $conn->query($sql);

// On prépare un tableau pour stocker les résultats (comme dans le TP6)
$persons = array();
if ($result->num_rows > 0) {
    // On parcourt les lignes de la base
    while($row = $result->fetch_assoc()) {
        // On ajoute chaque ligne dans notre tableau (pour garder la structure de votre TP6)
        $persons[] = array(
            "nom" => $row["nom"],
            "prenom" => $row["prenom"],
            "points" => $row["points"]
        );
    }
}
$conn->close();

// Le reste de votre code TP6 (calcul du nombre de lignes, boucle d'affichage, etc.) reste EXACTEMENT pareil !
$lignes = count($persons);
$points = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<!-- ... le reste de votre HTML ne change pas ... -->