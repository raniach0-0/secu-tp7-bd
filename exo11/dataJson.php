<?php
// Connexion à la base de données
$conn = new mysqli('localhost', 'root', '', 'db_persons', 3306);
if ($conn->connect_error) { die("Erreur de connexion : " . $conn->connect_error); }

// Requête pour récupérer toutes les personnes
$sql = "SELECT * FROM person";
$result = $conn->query($sql);

$persons = array();
$points = 0;
$lignes = $result->num_rows;

// Remplissage du tableau
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $persons[] = array(
            "id"     => $row["id"],
            "nom"    => $row["nom"],
            "prenom" => $row["prenom"],
            "points" => $row["points"]
        );
        $points += $row["points"];
    }
}
$conn->close();

// Tableau associatif regroupant les données
$data = array(
    "data"   => $persons,
    "lignes" => $lignes,
    "points" => $points
);

// Encoder le tableau en JSON
$json = json_encode($data, JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="json_page">
        <h2>Contenu du tableau (JSON)</h2>
        <pre id="json_content"><?php echo $json; ?></pre>
        <a class="btn-edit" href="index.php">Retour</a>
    </div>
</body>
</html>