<?php
// Debut d'un bloc PHP

// Connexion a la base de donnees (Parametres imposes par le PDF page 2)
$conn = new mysqli('localhost', 'root', '', 'db_persons', 3306);

// Verification de la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Requete pour recuperer toutes les personnes de la table person
$sql = "SELECT * FROM person";
$result = $conn->query($sql);

// Initialisation du tableau $persons
$persons = array();

// Si des lignes existent, on les ajoute au tableau
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // On ajoute chaque ligne (avec son ID) dans le tableau
        $persons[] = array(
            "id"     => $row["id"],
            "nom"    => $row["nom"],
            "prenom" => $row["prenom"],
            "points" => $row["points"]
        );
    }
}
$conn->close();

// Nombre de lignes
$lignes = count($persons);

// Total des points
$points = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP7 - Persistance des données</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <table id="table_persons">
            <tr>
                <th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Actions</th>
            </tr>
            <?php
            // Boucle foreach sur le tableau $persons
            foreach ($persons as $index => $person) {
                // Cumul des points
                $points += $person["points"];

                // Affichage d'une ligne
                echo '<tr class="row">';
                echo '<td class="col_number">' . ($index + 1) . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($person["nom"]) . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($person["prenom"]) . '</td>';
                echo '<td class="col_number">' . $person["points"] . '</td>';
                
                // NOUVEAU : Boutons d'action avec l'ID de la personne
                echo '<td class="col_text">';
                echo '<a href="formUpdate.php?id=' . $person['id'] . '" class="btn-edit">Modifier</a> ';
                echo '<a href="formDelete.php?id=' . $person['id'] . '" class="btn-del">Supprimer</a>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>

        <div id="container_summary">
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <div id="container_btn">
            <a class="btn-consol" href="dataJson.php">Console Tableau</a>
            <!-- On n'a plus besoin du bouton "Supprimer" global, car on supprime par ligne -->
            <a class="btn-add" href="formAdd.php">Ajouter</a>
        </div>
    </div>
</body>
</html>