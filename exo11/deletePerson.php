<?php
// Début d'un bloc PHP avec la balise ouvrante (vu dans le slide 58)

// Reprendre la session pour modifier $_SESSION['persons'] depuis cette page (vu dans le slide 76 ; TP6 partie 2, slide 9)
session_start();

// Vérifier que l'id a bien été envoyé par le formulaire : isset sur $_POST (vu dans le slide 76)
if (isset($_POST['id'])) {

    // Le N° affiché commence à 1 alors que l'index du tableau commence à 0 : on soustrait 1
    // (int) convertit la valeur reçue en entier (opérateurs, vu dans le slide 66)
    $index = (int)$_POST['id'] - 1;

    // Supprimer seulement si la ligne existe (condition if, vu dans le slide 67)
    if (isset($_SESSION['persons'][$index])) {
        // array_splice supprime 1 élément à la position $index et ré-indexe le tableau (vu dans le slide 65)
        // Ainsi les N° restent consécutifs après la suppression
        array_splice($_SESSION['persons'], $index, 1);
    }
}

// Redirection vers index.php (TP6 partie 2, slide 9) ; exit arrête le script juste après
header('Location: index.php');
exit;
// Pas de balise fermante : évite les espaces parasites qui bloquent header()