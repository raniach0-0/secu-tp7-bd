<?php
// 1. Connexion à la base de données (Paramètres imposés par le PDF page 2)
$host = 'localhost';
$port = 3306;
$user = 'root';
$password = ''; // Vide selon le PDF
$dbname = 'db_persons';

// On se connecte avec mysqli
$conn = new mysqli($host, $user, $password, $dbname, $port);

// Vérification de la connexion
if ($conn->connect_error) {
    die("La connexion a échoué : " . $conn->connect_error);
}

// 2. Récupération des données du formulaire (méthode POST)
if (isset($_POST['valNom']) && isset($_POST['valPrenom']) && isset($_POST['valPoints'])) {
    $nom = $_POST['valNom'];
    $prenom = $_POST['valPrenom'];
    $points = $_POST['valPoints'];

    // 3. Préparation de la requête SQL d'insertion
    // On utilise des requêtes préparées pour éviter les injections SQL (sécurité)
    $stmt = $conn->prepare("INSERT INTO person (nom, prenom, points) VALUES (?, ?, ?)");
    
    // "ssi" signifie : string, string, integer (types de données)
    $stmt->bind_param("ssi", $nom, $prenom, $points);

    // 4. Exécution de la requête
    if ($stmt->execute()) {
        echo "La personne a été ajoutée avec succès dans la base de données !";
        // Optionnel : rediriger vers l'index après 2 secondes
        // header("refresh:2;url=index.php"); 
    } else {
        echo "Erreur lors de l'ajout : " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Veuillez remplir tous les champs.";
}

$conn->close();
?>