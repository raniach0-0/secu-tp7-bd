<?php
// Connexion a la base de donnees
$conn = new mysqli('localhost', 'root', '', 'db_persons', 3306);
if ($conn->connect_error) { die("Erreur de connexion : " . $conn->connect_error); }

// Controle de saisie : les 3 champs doivent exister et ne pas etre vides
if (isset($_POST['valNom']) && isset($_POST['valPrenom']) && isset($_POST['valPoints'])
    && trim($_POST['valNom']) !== "" && trim($_POST['valPrenom']) !== "" && is_numeric($_POST['valPoints'])) {

    // Recuperation des donnees
    $nom    = $_POST['valNom'];
    $prenom = $_POST['valPrenom'];
    $points = (int)$_POST['valPoints'];

    // Preparation de la requete d'insertion
    $stmt = $conn->prepare("INSERT INTO person (nom, prenom, points) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nom, $prenom, $points);

    // Execution
    $stmt->execute();
    $stmt->close();
}

$conn->close();

// Redirection vers index.php
header('Location: index.php');
exit;
// Pas de balise fermante : evite les espaces parasites qui bloquent header()